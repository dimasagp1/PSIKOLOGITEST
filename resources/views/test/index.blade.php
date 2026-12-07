@extends('layouts.app')

@section('title', 'Daftar Tes')
@section('brand_suffix', 'PSIKOLOGITEST')

@section('test_list_shell', '1')

@push('styles')
<style>
    .test-list-shell {
        background: var(--dash-surface);
        color: var(--dash-ink);
    }
    .test-list-shell,
    .test-list-shell button,
    .test-list-shell input { font-family: 'Source Sans 3', system-ui, -apple-system, 'Segoe UI', sans-serif; }

    .test-list-shell .main-header,
    .test-list-shell .main-sidebar { display: none !important; }
    .test-list-shell .wrapper { height: auto; overflow: visible; }
    .test-list-shell .content-wrapper { margin: 0 !important; height: auto; overflow: visible; }
    .test-list-shell .content { padding: 0; }
    body.test-list-shell .content > .container-fluid { padding: 0; }

    .test-list-shell a:focus-visible,
    .test-list-shell button:focus-visible { outline: 2px solid var(--dash-accent-strong); outline-offset: 3px; }

    .shell-topbar { border-bottom: 1px solid var(--dash-line); background: var(--dash-raised); }
    .shell-topbar-inner {
        max-width: var(--shell-max);
        margin: 0 auto;
        padding: 0 var(--shell-pad);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        min-height: 56px;
        flex-wrap: wrap;
    }
    .shell-brand {
        display: flex;
        flex-direction: column;
        justify-content: center;
        min-height: 44px;
        color: var(--dash-ink);
        text-decoration: none;
    }
    .shell-brand-name { font-size: 14px; font-weight: 600; letter-spacing: 0.14em; }
    .shell-brand-sub { color: var(--dash-muted); font-size: 11px; letter-spacing: 0.02em; }
    .shell-nav { display: flex; align-items: center; gap: 4px; flex-wrap: wrap; }
    .shell-nav-link {
        display: inline-flex;
        align-items: center;
        min-height: 44px;
        padding: 0 12px;
        border-radius: 6px;
        color: var(--dash-muted);
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
    }
    .shell-nav-link:hover { background: var(--dash-accent-soft); color: var(--dash-accent-strong); }
    .shell-nav-link.is-active { color: var(--dash-accent-strong); background: var(--dash-accent-soft); }

    .test-main { max-width: var(--shell-max); margin: 0 auto; padding: 20px var(--shell-pad) 36px; }
    .test-header {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 12px 24px;
        flex-wrap: wrap;
    }
    .test-kicker {
        margin: 0 0 4px;
        color: var(--dash-muted);
        font-size: 11px;
        font-weight: 600;
        letter-spacing: 0.08em;
        text-transform: uppercase;
    }
    .test-main h1 { margin: 0; font-size: 22px; font-weight: 600; letter-spacing: -0.01em; line-height: 1.15; }
    .test-subtitle { margin: 4px 0 0; color: var(--dash-muted); font-size: 13px; }
    .test-header-meta {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 6px 12px;
        border: 1px solid var(--dash-line);
        border-radius: 999px;
        background: var(--dash-raised);
        color: var(--dash-muted);
        font-size: 12px;
        font-weight: 600;
    }
    .test-header-meta strong { color: var(--dash-ink); font-weight: 600; }

    .test-notice {
        margin-top: 14px;
        padding: 10px 14px;
        border: 1px solid var(--dash-line);
        border-left: 3px solid var(--dash-accent);
        border-radius: 0 8px 8px 0;
        background: var(--dash-raised);
        font-size: 13px;
    }
    .test-notice + .test-notice { margin-top: 8px; }

    .test-section { margin-top: 20px; }
    .test-section-label {
        display: flex;
        align-items: baseline;
        gap: 8px;
        margin: 0 0 10px;
        color: var(--dash-muted);
        font-size: 11px;
        font-weight: 600;
        letter-spacing: 0.08em;
        text-transform: uppercase;
    }
    .test-count {
        padding: 1px 7px;
        border-radius: 999px;
        background: var(--dash-accent-soft);
        color: var(--dash-accent-strong);
        font-size: 11px;
        letter-spacing: 0;
    }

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
        border: 1px solid var(--dash-line);
        border-radius: 8px;
        background: var(--dash-raised);
    }
    .test-prep-num {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex: none;
        width: 22px;
        height: 22px;
        border-radius: 50%;
        background: var(--dash-accent-soft);
        color: var(--dash-accent-strong);
        font-size: 11px;
        font-weight: 600;
    }
    .test-prep-title { margin: 0; font-size: 13px; font-weight: 600; color: var(--dash-ink); line-height: 1.25; }
    .test-prep-desc { margin: 2px 0 0; font-size: 12px; color: var(--dash-muted); line-height: 1.4; }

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
        border: 1px solid var(--dash-line);
        border-top: 3px solid var(--dash-line);
        border-radius: 10px;
        background: var(--dash-raised);
    }
    .test-card--in_progress {
        border-color: var(--dash-accent-line);
        border-top-color: var(--dash-accent);
        background: linear-gradient(180deg, #F5FAF9 0%, var(--dash-raised) 72px);
    }
    .test-card--ready { border-top-color: var(--dash-accent-line); }
    .test-card--completed { background: #FCFCFA; border-top-color: var(--dash-line); }

    .test-card-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        flex-wrap: wrap;
    }
    .test-order-tag {
        color: var(--dash-muted);
        font-size: 11px;
        font-weight: 600;
        letter-spacing: 0.04em;
        text-transform: uppercase;
    }
    .test-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 3px 9px;
        border: 1px solid var(--dash-line);
        border-radius: 999px;
        background: var(--dash-surface);
        color: var(--dash-muted);
        font-size: 11px;
        font-weight: 600;
    }
    .test-badge--in_progress { background: var(--dash-accent); border-color: var(--dash-accent); color: #FFFFFF; }
    .test-badge--ready { background: var(--dash-accent-soft); border-color: var(--dash-accent-line); color: var(--dash-accent-strong); }
    .test-badge--completed { background: var(--dash-raised); border-color: var(--dash-accent-line); color: var(--dash-accent-strong); }
    .test-dot { width: 6px; height: 6px; border-radius: 50%; background: var(--dash-muted); flex: none; }
    .test-badge--in_progress .test-dot { background: #FFFFFF; }
    .test-badge--ready .test-dot { background: var(--dash-accent); }
    .test-badge--completed .test-dot { background: var(--dash-accent); }

    .test-card-body { margin-top: 12px; }
    .test-card-title { margin: 0; font-size: 17px; font-weight: 600; color: var(--dash-ink); line-height: 1.25; }
    .test-card-desc { margin: 6px 0 0; color: var(--dash-muted); font-size: 13px; line-height: 1.45; }

    .test-specs {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 8px;
        margin-top: 14px;
        padding: 10px 12px;
        border: 1px solid var(--dash-line);
        border-radius: 8px;
        background: var(--dash-surface);
    }
    .test-spec-item { min-width: 0; }
    .test-spec-label {
        display: block;
        color: var(--dash-muted);
        font-size: 11px;
        line-height: 1.2;
    }
    .test-spec-value {
        display: block;
        margin-top: 2px;
        color: var(--dash-ink);
        font-size: 13px;
        font-weight: 600;
    }

    .test-card-footer {
        margin-top: 14px;
        padding-top: 12px;
        border-top: 1px solid var(--dash-line);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
    }
    .test-card-footer form { width: 100%; margin: 0; }

    .test-action {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        min-height: 44px;
        padding: 0 14px;
        border: 1px solid var(--dash-accent-line);
        border-radius: 6px;
        background: var(--dash-raised);
        color: var(--dash-accent-strong);
        font: 600 13px 'Source Sans 3', system-ui, sans-serif;
        text-decoration: none;
        white-space: nowrap;
        cursor: pointer;
    }
    .test-action:hover { background: var(--dash-accent-soft); border-color: var(--dash-accent); }
    .test-action--solid { background: var(--dash-accent); border-color: var(--dash-accent); color: #FFFFFF; }
    .test-action--solid:hover { background: var(--dash-accent-hover); border-color: var(--dash-accent-hover); color: #FFFFFF; }
    .test-action--quiet {
        width: auto;
        border-color: var(--dash-line);
        color: var(--dash-muted);
        background: var(--dash-surface);
        font-size: 12px;
    }
    .test-action--quiet:hover { background: var(--dash-raised); color: var(--dash-ink); border-color: var(--dash-muted); }
    .test-action:disabled { background: var(--dash-surface); border-color: var(--dash-line); color: var(--dash-muted); cursor: default; }

    .test-done-note { color: var(--dash-muted); font-size: 12px; }
    .test-done-link {
        color: var(--dash-accent-strong);
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        white-space: nowrap;
    }
    .test-done-link:hover { text-decoration: underline; }

    .test-empty-card {
        padding: 24px 20px;
        border: 1px solid var(--dash-line);
        border-radius: 10px;
        background: var(--dash-raised);
    }
    .test-empty-title { margin: 0; font-size: 16px; font-weight: 600; color: var(--dash-ink); }
    .test-empty-copy { margin: 6px 0 0; color: var(--dash-muted); font-size: 13px; line-height: 1.5; max-width: 560px; }
    .test-empty-actions { margin-top: 14px; display: flex; gap: 8px; flex-wrap: wrap; }

    .test-footer {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        margin-top: 24px;
        padding-top: 14px;
        border-top: 1px solid var(--dash-line);
    }

    @media (max-width: 820px) {
        .test-prep-grid { grid-template-columns: 1fr; }
        .test-grid { grid-template-columns: 1fr; }
    }

    @media (max-width: 600px) {
        .shell-topbar-inner { gap: 8px; min-height: 0; }
        .shell-brand { display: inline-flex; align-items: center; }
        .shell-nav { width: 100%; gap: 0; }
        .shell-nav-link { padding: 0 10px; }
        .test-main { padding-top: 16px; }
        .test-card { padding: 14px; }
        .test-footer .test-action { width: 100%; }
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

<div class="test-list-shell">
    <header class="shell-topbar">
        <div class="shell-topbar-inner">
            <a href="{{ route('home') }}" class="shell-brand">
                <span class="shell-brand-name">PSIKOLOGITEST</span>
                <span class="shell-brand-sub">Penilaian Psikologi</span>
            </a>
            <nav class="shell-nav" aria-label="Navigasi peserta">
                <a href="{{ route('home') }}" class="shell-nav-link">Dashboard</a>
                <a href="{{ route('test.index') }}" class="shell-nav-link is-active">Daftar Tes</a>
                <a href="{{ route('test.status') }}" class="shell-nav-link">Status Tes</a>
                <a href="{{ route('logout') }}" class="shell-nav-link" onclick="event.preventDefault(); document.getElementById('logout-test-list-form').submit();">Keluar</a>
                <form id="logout-test-list-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
            </nav>
        </div>
    </header>

    <main class="test-main">
        <div class="test-header">
            <div>
                <p class="test-kicker">Katalog Penugasan</p>
                <h1>Daftar Tes</h1>
                <p class="test-subtitle">Kenali detail tiap tes sebelum memulai dan kerjakan sesuai urutan penugasan.</p>
            </div>
            @if($totalCount > 0)
                <div class="test-header-meta">
                    <span>Total <strong>{{ $totalCount }} tes</strong></span>
                    <span aria-hidden="true">&middot;</span>
                    <span><strong>{{ $pendingCount }}</strong> belum selesai</span>
                </div>
            @endif
        </div>

        @if (session('error'))
            <div class="test-notice" role="alert">Perhatian: {{ session('error') }}</div>
        @endif
        @if ($active)
            <div class="test-notice">Sesi <strong>{{ $active->label() }}</strong> masih berlangsung. Lanjutkan dan selesaikan tes ini terlebih dahulu sebelum membuka tes lainnya.</div>
        @endif

        @if($assignments->isEmpty())
            <section class="test-section" aria-labelledby="test-empty-title">
                <h2 class="test-section-label" id="test-empty-title">Penugasan</h2>
                <div class="test-empty-card">
                    <p class="test-empty-title">Belum ada tes yang ditugaskan</p>
                    <p class="test-empty-copy">Daftar tes akan muncul di sini setelah HR atau admin menugaskan tes untuk akun Anda. Silakan hubungi HR/admin apabila Anda memerlukan penugasan tes.</p>
                    <div class="test-empty-actions">
                        <a href="{{ route('home') }}" class="test-action test-action--quiet">Kembali ke Dashboard</a>
                    </div>
                </div>
            </section>
        @else
            <section class="test-section" aria-labelledby="test-prep-title">
                <h2 class="test-section-label" id="test-prep-title">Sebelum Memulai</h2>
                <div class="test-prep-grid">
                    <div class="test-prep-item">
                        <span class="test-prep-num" aria-hidden="true">1</span>
                        <div>
                            <p class="test-prep-title">Kerjakan satu per satu</p>
                            <p class="test-prep-desc">Satu sesi tes aktif harus diselesaikan sebelum memulai tes berikutnya.</p>
                        </div>
                    </div>
                    <div class="test-prep-item">
                        <span class="test-prep-num" aria-hidden="true">2</span>
                        <div>
                            <p class="test-prep-title">Perhatikan durasi tes</p>
                            <p class="test-prep-desc">Waktu berjalan otomatis setelah Anda menekan tombol mulai.</p>
                        </div>
                    </div>
                    <div class="test-prep-item">
                        <span class="test-prep-num" aria-hidden="true">3</span>
                        <div>
                            <p class="test-prep-title">Pastikan kondisi kondusif</p>
                            <p class="test-prep-desc">Siapkan koneksi internet yang stabil dan lingkungan yang tenang.</p>
                        </div>
                    </div>
                </div>
            </section>

            <section class="test-section" aria-labelledby="test-catalog-title">
                <h2 class="test-section-label" id="test-catalog-title">
                    Semua Tes Ditugaskan <span class="test-count">{{ $totalCount }}</span>
                </h2>
                <div class="test-grid">
                    @foreach($assignments as $assignment)
                        @php
                            $testConfig = config('tests.' . $assignment->test_type, []);
                            $category = $categoryLabels[$assignment->test_type] ?? 'Penilaian Psikologi';
                            $isActiveCard = ($active && $assignment->id === $active->id) || $assignment->status === 'in_progress';
                            $isCompleted = $assignment->status === 'completed';
                            $isBlockedByActive = !$isActiveCard && !$isCompleted && $active && $assignment->id !== $active->id;
                            $isUnavailable = !$isCompleted && empty($testConfig['available']);
                            $isReady = !$isActiveCard && !$isCompleted && !$isBlockedByActive && !$isUnavailable;

                            $cardModifier = $isActiveCard
                                ? 'in_progress'
                                : ($isCompleted ? 'completed' : ($isReady ? 'ready' : 'assigned'));

                            if ($isActiveCard) {
                                $badgeLabel = 'Berlangsung';
                                $badgeModifier = 'in_progress';
                            } elseif ($isCompleted) {
                                $badgeLabel = 'Selesai';
                                $badgeModifier = 'completed';
                            } elseif ($isUnavailable) {
                                $badgeLabel = 'Belum tersedia';
                                $badgeModifier = 'assigned';
                            } elseif ($isBlockedByActive) {
                                $badgeLabel = 'Menunggu giliran';
                                $badgeModifier = 'assigned';
                            } else {
                                $badgeLabel = 'Siap dimulai';
                                $badgeModifier = 'ready';
                            }
                        @endphp

                        <article class="test-card test-card--{{ $cardModifier }}">
                            <div>
                                <div class="test-card-top">
                                    <span class="test-order-tag">Urutan {{ $positions[$assignment->id] }} &middot; {{ $category }}</span>
                                    <span class="test-badge test-badge--{{ $badgeModifier }}">
                                        <span class="test-dot" aria-hidden="true"></span>{{ $badgeLabel }}
                                    </span>
                                </div>

                                <div class="test-card-body">
                                    <h3 class="test-card-title">{{ $assignment->label() }}</h3>
                                    <p class="test-card-desc">{{ $testConfig['description'] ?? '-' }}</p>
                                </div>

                                <div class="test-specs">
                                    <div class="test-spec-item">
                                        <span class="test-spec-label">Jumlah Soal</span>
                                        <span class="test-spec-value">
                                            {{ !empty($testConfig['question_count']) ? $testConfig['question_count'] . ' soal' : '-' }}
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
                                    <a href="{{ $cardContinueUrl }}" class="test-action test-action--solid">Lanjutkan {{ $assignment->label() }}</a>
                                @elseif($isCompleted)
                                    <span class="test-done-note">Tes telah diselesaikan</span>
                                    <a href="{{ route('test.' . $assignment->test_type . '.result', $assignment) }}" class="test-done-link">Lihat riwayat &rarr;</a>
                                @elseif($isUnavailable)
                                    <button type="button" class="test-action" disabled>Belum tersedia</button>
                                @elseif($isBlockedByActive)
                                    <button type="button" class="test-action" disabled>Menunggu tes aktif selesai</button>
                                @elseif($isPsychological($assignment))
                                    <a href="{{ route('test.' . $assignment->test_type . '.start', $assignment) }}" class="test-action">Mulai {{ $assignment->label() }}</a>
                                @else
                                    <form action="{{ route('test.start') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="assignment_id" value="{{ $assignment->id }}">
                                        <button type="submit" class="test-action">Mulai {{ $assignment->label() }}</button>
                                    </form>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>
        @endif

        <div class="test-footer">
            <a href="{{ route('home') }}" class="test-action test-action--quiet">Kembali ke Dashboard</a>
            <a href="{{ route('test.status') }}" class="test-action test-action--quiet">Buka Status Tes</a>
        </div>
    </main>
</div>
@endsection
