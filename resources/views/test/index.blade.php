@extends('layouts.app')

@section('title', 'Daftar Tes')
@section('brand_suffix', 'PSIKOLOGITEST')

@section('test_list_shell', '1')

@push('styles')
    @include('test.partials.participant-shell-styles')
    <style>
        /* Strip Persiapan Sebelum Memulai */
        .test-prep-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 10px;
        }
        .test-prep-item {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 12px 14px;
            border: 1px solid var(--color-border);
            border-radius: var(--radius-control);
            background: var(--color-card);
        }
        .test-prep-num {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex: none;
            width: 24px;
            height: 24px;
            border-radius: 6px;
            background: var(--color-primary-soft);
            border: 1px solid var(--color-primary-line);
            color: var(--color-primary-strong);
            font-family: var(--font-mono);
            font-variant-numeric: tabular-nums;
            font-size: 11px;
            font-weight: 700;
        }
        .test-prep-title { margin: 0; font-family: var(--font-heading); font-size: 13px; font-weight: 600; color: var(--color-ink); line-height: 1.25; }
        .test-prep-desc { margin: 2px 0 0; font-size: 12px; color: var(--color-muted); line-height: 1.4; }

        /* Grid Katalog Tes */
        .test-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
        }
        .test-card {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 16px 18px;
            border: 1px solid var(--color-border);
            border-top: 3px solid var(--color-border);
            border-radius: var(--radius-card);
            background: var(--color-card);
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }
        .test-card--in_progress {
            border-color: var(--color-primary-line);
            border-top-color: var(--color-primary);
            background: linear-gradient(180deg, #F5FAF9 0%, var(--color-card) 72px);
            box-shadow: 0 6px 20px rgba(31, 111, 107, 0.08);
        }
        .test-card--ready {
            border-top-color: var(--color-primary);
        }
        .test-card--ready:hover {
            border-color: var(--color-primary-line);
            box-shadow: 0 4px 16px rgba(36, 33, 30, 0.05);
        }
        .test-card--completed {
            background: #FCFCFA;
            border-top-color: var(--color-success);
        }

        .test-card-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            flex-wrap: wrap;
        }
        .test-order-tag {
            color: var(--color-muted);
            font-family: var(--font-mono);
            font-variant-numeric: tabular-nums;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 0.04em;
            text-transform: uppercase;
        }

        .test-card-body { margin-top: 12px; }
        .test-card-title { margin: 0; font-family: var(--font-heading); font-size: 17px; font-weight: 700; color: var(--color-ink); line-height: 1.25; }
        .test-card-desc { margin: 6px 0 0; color: var(--color-muted); font-size: 13.5px; line-height: 1.45; }

        .test-specs {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 8px;
            margin-top: 14px;
            padding: 10px 12px;
            border: 1px solid var(--color-border);
            border-radius: var(--radius-control);
            background: var(--color-surface);
        }
        .test-spec-item { min-width: 0; }
        .test-spec-label {
            display: block;
            color: var(--color-muted);
            font-size: 11px;
            line-height: 1.2;
        }
        .test-spec-value {
            display: block;
            margin-top: 2px;
            color: var(--color-ink);
            font-family: var(--font-mono);
            font-variant-numeric: tabular-nums;
            font-size: 13px;
            font-weight: 600;
        }

        .test-card-footer {
            margin-top: 14px;
            padding-top: 12px;
            border-top: 1px solid var(--color-border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }
        .test-card-footer form { width: 100%; margin: 0; }
        .test-card-footer .p-btn { width: 100%; }

        .test-done-note { color: var(--color-muted); font-size: 12.5px; }
        .test-done-link {
            color: var(--color-primary-strong);
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            white-space: nowrap;
        }
        .test-done-link:hover { text-decoration: underline; }

        .test-empty-card {
            padding: 24px 20px;
            border: 1px solid var(--color-border);
            border-radius: var(--radius-card);
            background: var(--color-card);
        }
        .test-empty-title { margin: 0; font-family: var(--font-heading); font-size: 16px; font-weight: 600; color: var(--color-ink); }
        .test-empty-copy { margin: 6px 0 0; color: var(--color-muted); font-size: 13.5px; line-height: 1.5; max-width: 560px; }
        .test-empty-actions { margin-top: 14px; display: flex; gap: 8px; flex-wrap: wrap; }

        @media (max-width: 820px) {
            .test-prep-grid { grid-template-columns: 1fr; }
            .test-grid { grid-template-columns: 1fr; }
        }
        @media (max-width: 600px) {
            .test-card { padding: 15px 14px; }
        }
    </style>
@endpush

@section('content')
@php
    $isPsychological = function ($assignment) {
        return in_array($assignment->test_type, ['msdt', 'papi', 'disc'], true);
    };

    $categoryLabels = [
        'kraeplin' => 'Kecepatan & Ketelitian',
        'msdt' => 'Gaya Kepemimpinan',
        'papi' => 'Kepribadian Kerja',
        'disc' => 'Profil Perilaku',
    ];

    $active = $activeAssignment && $assignments->contains('id', $activeAssignment->id)
        ? $activeAssignment
        : $assignments->first(fn ($assignment) => $assignment->status === 'in_progress');

    $totalCount = $assignments->count();
    $pendingCount = $assignments->whereIn('status', ['assigned', 'in_progress'])->count();
    $positions = $assignments->values()->mapWithKeys(fn ($assignment, $index) => [$assignment->id => $index + 1]);
@endphp

<div class="p-shell">
    @include('test.partials.participant-topbar', ['logoutFormId' => 'logout-test-list-form'])

    <main class="p-main">
        <div class="p-head">
            <div>
                <p class="p-kicker">Katalog Penugasan</p>
                <h1>Daftar Tes</h1>
                <p class="p-subtitle">Kenali detail tiap modul sebelum memulai dan kerjakan sesuai urutan penugasan.</p>
            </div>
            @if($totalCount > 0)
                <div class="p-head-pill">
                    <span>Total</span>
                    <strong>{{ $totalCount }} tes</strong>
                    <span aria-hidden="true">&middot;</span>
                    <strong>{{ $pendingCount }} belum selesai</strong>
                </div>
            @endif
        </div>

        @if (session('error'))
            <div class="mt-3">
                <x-ui.alert-summary type="danger" title="Perhatian">{{ session('error') }}</x-ui.alert-summary>
            </div>
        @endif
        @if ($active)
            <div class="mt-3">
                <x-ui.alert-summary type="info">
                    Sesi <strong>{{ $active->label() }}</strong> masih berlangsung. Lanjutkan dan selesaikan tes ini terlebih dahulu sebelum membuka modul lainnya.
                </x-ui.alert-summary>
            </div>
        @endif

        @if($assignments->isEmpty())
            <section class="p-section" aria-labelledby="test-empty-title">
                <h2 class="p-section-label" id="test-empty-title">Penugasan</h2>
                <div class="test-empty-card">
                    <p class="test-empty-title">Belum ada tes yang ditugaskan</p>
                    <p class="test-empty-copy">Daftar tes akan muncul di sini setelah HR atau admin menugaskan tes untuk akun Anda.</p>
                    <div class="test-empty-actions">
                        <a href="{{ route('home') }}" class="p-btn p-btn--quiet">Kembali ke Dashboard</a>
                    </div>
                </div>
            </section>
        @else
            <section class="p-section" aria-labelledby="test-prep-title">
                <h2 class="p-section-label" id="test-prep-title">Sebelum Memulai</h2>
                <div class="test-prep-grid">
                    <div class="test-prep-item">
                        <span class="test-prep-num" aria-hidden="true">01</span>
                        <div>
                            <p class="test-prep-title">Kerjakan berurutan</p>
                            <p class="test-prep-desc">Ikuti urutan penugasan; satu sesi aktif harus diselesaikan terlebih dahulu.</p>
                        </div>
                    </div>
                    <div class="test-prep-item">
                        <span class="test-prep-num" aria-hidden="true">02</span>
                        <div>
                            <p class="test-prep-title">Perhatikan durasi tes</p>
                            <p class="test-prep-desc">Timer berjalan otomatis di server setelah Anda menekan tombol mulai.</p>
                        </div>
                    </div>
                    <div class="test-prep-item">
                        <span class="test-prep-num" aria-hidden="true">03</span>
                        <div>
                            <p class="test-prep-title">Pastikan kondisi kondusif</p>
                            <p class="test-prep-desc">Siapkan koneksi internet yang stabil dan lingkungan yang tenang.</p>
                        </div>
                    </div>
                </div>
            </section>

            <section class="p-section" aria-labelledby="test-catalog-title">
                <h2 class="p-section-label" id="test-catalog-title">
                    Semua Tes Ditugaskan <span class="p-count">{{ $totalCount }}</span>
                </h2>
                <div class="test-grid">
                    @foreach($assignments as $assignment)
                        @php
                            $testConfig = config('tests.' . $assignment->test_type, []);
                            $category = $categoryLabels[$assignment->test_type] ?? 'Penilaian Psikologi';
                            $isActiveCard = ($active && $assignment->id === $active->id) || $assignment->status === 'in_progress';
                            $isCompleted = $assignment->status === 'completed';
                            $blockingPrev = (!$isActiveCard && !$isCompleted && $assignment->urutan !== null)
                                ? $assignments->first(fn ($a) => $a->id !== $assignment->id
                                    && $a->urutan !== null
                                    && $a->urutan < $assignment->urutan
                                    && $a->status !== 'completed')
                                : null;
                            $isBlockedByActive = !$isActiveCard && !$isCompleted && $active && $assignment->id !== $active->id;
                            $isBlockedByOrder = !$isActiveCard && !$isCompleted && !$isBlockedByActive && $blockingPrev !== null;
                            $isUnavailable = !$isCompleted && empty($testConfig['available']);
                            $isReady = !$isActiveCard && !$isCompleted && !$isBlockedByActive && !$isBlockedByOrder && !$isUnavailable;

                            $cardModifier = $isActiveCard
                                ? 'in_progress'
                                : ($isCompleted ? 'completed' : ($isReady ? 'ready' : 'assigned'));

                            if ($isActiveCard) {
                                $badgeLabel = 'Berlangsung';
                                $badgeClass = 'p-badge--active';
                            } elseif ($isCompleted) {
                                $badgeLabel = 'Selesai';
                                $badgeClass = 'p-badge--done';
                            } elseif ($isUnavailable) {
                                $badgeLabel = 'Belum tersedia';
                                $badgeClass = 'p-badge--locked';
                            } elseif ($isBlockedByActive) {
                                $badgeLabel = 'Menunggu giliran';
                                $badgeClass = 'p-badge--locked';
                            } elseif ($isBlockedByOrder) {
                                $badgeLabel = 'Terkunci (Urutan)';
                                $badgeClass = 'p-badge--locked';
                            } else {
                                $badgeLabel = 'Siap dimulai';
                                $badgeClass = 'p-badge--ready';
                            }
                        @endphp

                        <article class="test-card test-card--{{ $cardModifier }}">
                            <div>
                                <div class="test-card-top">
                                    <span class="test-order-tag">Urutan {{ str_pad((string) $positions[$assignment->id], 2, '0', STR_PAD_LEFT) }} &middot; {{ $category }}</span>
                                    <span class="p-badge {{ $badgeClass }}">
                                        @if($isBlockedByOrder || $isBlockedByActive || $isUnavailable)
                                            <i class="fas fa-lock" aria-hidden="true"></i>
                                        @else
                                            <span class="p-badge-dot" aria-hidden="true"></span>
                                        @endif
                                        {{ $badgeLabel }}
                                    </span>
                                </div>

                                <div class="test-card-body">
                                    <h3 class="test-card-title">{{ $assignment->label() }}</h3>
                                    <p class="test-card-desc">{{ $testConfig['description'] ?? '-' }}</p>
                                </div>

                                <div class="test-specs">
                                    <div class="test-spec-item">
                                        <span class="test-spec-label">{{ !empty($testConfig['column_count']) ? 'Format Lajur' : 'Jumlah Soal' }}</span>
                                        <span class="test-spec-value">
                                            @if(!empty($testConfig['column_count']))
                                                {{ $testConfig['column_count'] }} kolom
                                            @else
                                                {{ !empty($testConfig['question_count']) ? $testConfig['question_count'] . ' soal' : '-' }}
                                            @endif
                                        </span>
                                    </div>
                                    <div class="test-spec-item">
                                        <span class="test-spec-label">Batas Waktu</span>
                                        <span class="test-spec-value">
                                            {{ !empty($testConfig['duration_minutes']) ? $testConfig['duration_minutes'] . ' menit' : '-' }}
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <div class="test-card-footer">
                                @if($isActiveCard)
                                    @php
                                        $cardContinueUrl = $isPsychological($assignment)
                                            ? route('test.' . $assignment->test_type . '.take', $assignment)
                                            : route('test.take');
                                    @endphp
                                    <a href="{{ $cardContinueUrl }}" class="p-btn p-btn--primary">
                                        <i class="fas fa-play" aria-hidden="true"></i>
                                        <span>Lanjutkan {{ $assignment->label() }}</span>
                                    </a>
                                @elseif($isCompleted)
                                    <span class="test-done-note">Tes telah diselesaikan</span>
                                    <a href="{{ route('test.' . $assignment->test_type . '.result', $assignment) }}" class="test-done-link">Lihat riwayat &rarr;</a>
                                @elseif($isUnavailable)
                                    <button type="button" class="p-btn" disabled>Belum tersedia</button>
                                @elseif($isBlockedByActive)
                                    <button type="button" class="p-btn" disabled>Menunggu tes aktif selesai</button>
                                @elseif($isBlockedByOrder)
                                    <button type="button" class="p-btn" disabled>Selesaikan {{ $blockingPrev->label() }} dahulu</button>
                                @elseif($isPsychological($assignment))
                                    <a href="{{ route('test.' . $assignment->test_type . '.start', $assignment) }}" class="p-btn">
                                        <i class="fas fa-play" aria-hidden="true"></i>
                                        <span>Mulai {{ $assignment->label() }}</span>
                                    </a>
                                @else
                                    <a href="{{ route('test.kraeplin.tutorial', $assignment) }}" class="p-btn">
                                        <i class="fas fa-play" aria-hidden="true"></i>
                                        <span>Mulai {{ $assignment->label() }}</span>
                                    </a>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>
        @endif

        <div class="p-footer">
            <a href="{{ route('home') }}" class="p-btn p-btn--quiet">Kembali ke Dashboard</a>
            <a href="{{ route('test.status') }}" class="p-btn p-btn--quiet">Buka Status Tes</a>
        </div>
    </main>
</div>
@endsection
