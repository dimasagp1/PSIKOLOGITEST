@extends('layouts.app')

@section('title', 'Dashboard')
@section('brand_suffix', 'PSIKOLOGITEST')

@section('dashboard_shell', '1')

@push('styles')
    @include('test.partials.participant-shell-styles')
    <style>
        .dash-kpi-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 12px;
            margin-top: 16px;
        }
        .dash-kpi {
            padding: 14px 16px;
            border: 1px solid var(--color-border);
            border-radius: var(--radius-card);
            background: var(--color-card);
        }
        .dash-kpi-label {
            display: block;
            color: var(--color-muted);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.06em;
            text-transform: uppercase;
        }
        .dash-kpi-val {
            display: block;
            margin-top: 4px;
            font-family: var(--font-mono);
            font-variant-numeric: tabular-nums;
            font-size: 20px;
            font-weight: 700;
            color: var(--color-ink);
        }
        .dash-kpi-sub {
            display: block;
            margin-top: 2px;
            font-size: 12px;
            color: var(--color-muted);
        }
        .dash-kpi-bar {
            height: 6px;
            margin-top: 8px;
            border-radius: var(--radius-pill);
            background: var(--color-border);
            overflow: hidden;
        }
        .dash-kpi-bar > span {
            display: block;
            height: 100%;
            border-radius: var(--radius-pill);
            background: var(--color-primary);
        }

        .dash-focus {
            padding: 18px 20px;
            border: 1px solid var(--color-primary-line);
            border-top: 3px solid var(--color-primary);
            border-radius: var(--radius-card);
            background: var(--color-card);
            box-shadow: 0 6px 20px rgba(36, 33, 30, 0.04);
        }
        .dash-focus--done {
            border-color: #A7F3D0;
            border-top-color: var(--color-success);
        }
        .dash-focus-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
        }
        .dash-focus h2 {
            margin: 0;
            font-family: var(--font-heading);
            font-size: 19px;
            font-weight: 700;
            color: var(--color-ink);
        }
        .dash-focus-meta {
            margin: 8px 0 0;
            color: var(--color-muted);
            font-size: 13.5px;
            line-height: 1.45;
        }
        .dash-focus-specs {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 12px;
        }
        .dash-spec-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 10px;
            border: 1px solid var(--color-border);
            border-radius: 6px;
            background: var(--color-surface);
            font-family: var(--font-mono);
            font-variant-numeric: tabular-nums;
            font-size: 11.5px;
            font-weight: 600;
            color: var(--color-ink);
        }
        .dash-focus-actions {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            margin-top: 16px;
            padding-top: 14px;
            border-top: 1px solid var(--color-border);
            flex-wrap: wrap;
        }
        .dash-focus-copy {
            margin: 0;
            color: var(--color-muted);
            font-size: 13.5px;
        }
        .dash-focus-actions form { margin: 0; }

        .dash-help {
            margin-top: 14px;
            padding: 12px 14px;
            border-radius: var(--radius-control);
            background: var(--color-surface);
            border: 1px solid var(--color-border);
        }
        .dash-help-label {
            margin: 0 0 8px;
            color: var(--color-primary-strong);
            font-family: var(--font-heading);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }
        .dash-help-list {
            list-style: none;
            counter-reset: dash-help;
            margin: 0;
            padding: 0;
            display: grid;
            gap: 6px;
        }
        .dash-help-list li {
            counter-increment: dash-help;
            display: flex;
            align-items: baseline;
            gap: 9px;
            color: var(--color-muted);
            font-size: 13px;
            line-height: 1.4;
        }
        .dash-help-list li::before {
            content: counter(dash-help);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex: none;
            width: 20px;
            height: 20px;
            border-radius: 6px;
            background: var(--color-primary-soft);
            border: 1px solid var(--color-primary-line);
            color: var(--color-primary-strong);
            font-family: var(--font-mono);
            font-size: 11px;
            font-weight: 700;
        }

        /* Rangkaian Urutan Tes */
        .dash-step-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
        }
        .dash-step-card {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 12px 14px;
            border: 1px solid var(--color-border);
            border-radius: var(--radius-control);
            background: var(--color-card);
        }
        .dash-step-card--active {
            border-color: var(--color-primary-line);
            background: #F5FAF9;
        }
        .dash-step-left {
            display: flex;
            align-items: center;
            gap: 11px;
            min-width: 0;
        }
        .dash-step-num {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex: none;
            width: 30px;
            height: 30px;
            border: 1px solid var(--color-border);
            border-radius: 7px;
            background: var(--color-surface);
            color: var(--color-muted);
            font-family: var(--font-mono);
            font-variant-numeric: tabular-nums;
            font-size: 12px;
            font-weight: 700;
        }
        .dash-step-card--active .dash-step-num {
            border-color: var(--color-primary);
            background: var(--color-primary);
            color: #FFFFFF;
        }
        .dash-step-card--done .dash-step-num {
            border-color: #A7F3D0;
            background: var(--color-success-soft);
            color: #065F46;
        }
        .dash-step-info { min-width: 0; }
        .dash-step-name {
            display: block;
            font-family: var(--font-heading);
            font-size: 14px;
            font-weight: 600;
            color: var(--color-ink);
            line-height: 1.25;
        }
        .dash-step-meta {
            display: block;
            margin-top: 2px;
            font-size: 12px;
            color: var(--color-muted);
        }
        .dash-step-right {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 4px;
            flex: none;
        }
        .dash-step-link {
            font-size: 12px;
            font-weight: 600;
            color: var(--color-primary-strong);
            text-decoration: none;
        }
        .dash-step-link:hover { text-decoration: underline; }

        .dash-note-card {
            margin-top: 20px;
            padding: 14px 16px;
            border: 1px solid var(--color-border);
            border-left: 4px solid var(--color-primary);
            border-radius: var(--radius-control);
            background: var(--color-card);
        }
        .dash-note-label {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: var(--color-primary-strong);
            font-family: var(--font-heading);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }
        .dash-note-card p {
            margin: 6px 0 0;
            font-size: 13.5px;
            color: var(--color-ink);
            line-height: 1.5;
        }

        .dash-empty-card {
            margin-top: 18px;
            padding: 24px 20px;
            border: 1px solid var(--color-border);
            border-radius: var(--radius-card);
            background: var(--color-card);
        }
        .dash-empty-card h2 {
            margin: 0;
            font-size: 16px;
            font-weight: 600;
            color: var(--color-ink);
        }
        .dash-empty-card p {
            margin: 6px 0 14px;
            color: var(--color-muted);
            font-size: 13.5px;
        }

        @media (max-width: 820px) {
            .dash-kpi-grid { grid-template-columns: 1fr; }
            .dash-step-grid { grid-template-columns: 1fr; }
        }
        @media (max-width: 600px) {
            .dash-focus { padding: 15px 14px; }
            .dash-focus-actions { flex-direction: column; align-items: stretch; }
            .dash-focus-actions .p-btn { width: 100%; }
            .dash-step-card { flex-wrap: wrap; }
            .dash-step-right { flex-direction: row; align-items: center; width: 100%; justify-content: space-between; padding-left: 41px; }
        }
    </style>
@endpush

@section('content')
@php
    $isPsychological = function ($assignment) {
        return in_array($assignment->test_type, ['msdt', 'papi', 'disc'], true);
    };
    $takeUrl = function ($assignment) use ($isPsychological) {
        return $isPsychological($assignment)
            ? route('test.' . $assignment->test_type . '.take', $assignment)
            : route('test.take');
    };
    $active = $assignments->first(fn ($assignment) => $assignment->status === 'in_progress');
    $upcoming = $assignments->where('status', 'assigned')->values();
    $finished = $assignments->where('status', 'completed')->values();
    $total = $assignments->count();
    $completed = $finished->count();
    $percent = $total > 0 ? (int) round(($completed / $total) * 100) : 0;
    $activeConfig = $active ? config('tests.' . $active->test_type, []) : [];
    $positions = $assignments->values()->mapWithKeys(fn ($assignment, $index) => [$assignment->id => $index + 1]);
    $next = $upcoming->first();
    $nextConfig = $next ? config('tests.' . $next->test_type, []) : [];
    $nextBlockedBy = ($next && method_exists($next, 'blockingPreviousAssignment'))
        ? $next->blockingPreviousAssignment()
        : null;

    $remainingMinutes = 0;
    foreach ($assignments as $assignment) {
        if ($assignment->status === 'completed') {
            continue;
        }
        $remainingMinutes += (int) config('tests.' . $assignment->test_type . '.duration_minutes', 0);
    }
@endphp

<div class="p-shell">
    @include('test.partials.participant-topbar', ['logoutFormId' => 'logout-dashboard-form'])

    <main class="p-main">
        <div class="p-head">
            <div>
                <p class="p-kicker">Dashboard Peserta</p>
                <h1>{{ Auth::user()->name }}</h1>
                <p class="p-subtitle">Pantau urutan penugasan tes, progres pengerjaan, dan ringkasan sesi Anda.</p>
            </div>
            @if($total > 0)
                <div class="p-head-pill">
                    <span>Progres</span>
                    <strong>{{ $completed }}/{{ $total }} selesai</strong>
                    <span aria-hidden="true">&middot;</span>
                    <strong>{{ $percent }}%</strong>
                </div>
            @endif
        </div>

        @if (session('status'))
            <div class="mt-3">
                <x-ui.alert-summary type="info">{{ session('status') }}</x-ui.alert-summary>
            </div>
        @endif
        @if (session('error'))
            <div class="mt-3">
                <x-ui.alert-summary type="danger" title="Perhatian">{{ session('error') }}</x-ui.alert-summary>
            </div>
        @endif

        @if($assignments->isEmpty())
            <div class="dash-empty-card">
                <h2>Belum ada tes yang ditugaskan</h2>
                <p>Daftar modul tes akan muncul setelah HR atau admin menetapkan penugasan untuk akun Anda.</p>
                <a href="{{ route('test.index') }}" class="p-btn">Lihat Daftar Tes</a>
            </div>
        @else
            <div class="dash-kpi-grid" aria-label="Ringkasan progres tes">
                <div class="dash-kpi">
                    <span class="dash-kpi-label">Tes Selesai</span>
                    <span class="dash-kpi-val">{{ $completed }} / {{ $total }}</span>
                    <div class="dash-kpi-bar" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="{{ $percent }}" aria-label="Persentase selesai">
                        <span style="width: {{ $percent }}%"></span>
                    </div>
                </div>
                <div class="dash-kpi">
                    <span class="dash-kpi-label">Status Saat Ini</span>
                    <span class="dash-kpi-val">{{ $active ? $active->label() : ($next ? $next->label() : 'Selesai') }}</span>
                    <span class="dash-kpi-sub">{{ $active ? 'Sedang berlangsung' : ($next ? 'Siap dikerjakan berikutnya' : 'Semua penugasan lengkap') }}</span>
                </div>
                <div class="dash-kpi">
                    <span class="dash-kpi-label">Estimasi Sisa Waktu</span>
                    <span class="dash-kpi-val">{{ $remainingMinutes > 0 ? $remainingMinutes . ' mnt' : '0 mnt' }}</span>
                    <span class="dash-kpi-sub">{{ $remainingMinutes > 0 ? 'Akumulasi tes belum selesai' : 'Seluruh durasi telah diselesaikan' }}</span>
                </div>
            </div>

            @if($active)
                <section class="p-section" aria-labelledby="dash-focus-title">
                    <p class="p-section-label">Sedang Dikerjakan</p>
                    <div class="dash-focus">
                        <div class="dash-focus-head">
                            <h2 id="dash-focus-title">{{ $active->label() }}</h2>
                            <span class="p-badge p-badge--active"><span class="p-badge-dot" aria-hidden="true"></span>Berlangsung</span>
                        </div>
                        @if(!empty($activeConfig['description']))
                            <p class="dash-focus-meta">{{ $activeConfig['description'] }}</p>
                        @endif
                        <div class="dash-focus-specs">
                            <span class="dash-spec-pill">Urutan {{ $positions[$active->id] }}</span>
                            @if(!empty($activeConfig['column_count']))
                                <span class="dash-spec-pill">{{ $activeConfig['column_count'] }} kolom</span>
                            @elseif(!empty($activeConfig['question_count']))
                                <span class="dash-spec-pill">{{ $activeConfig['question_count'] }} item</span>
                            @endif
                            @if(!empty($activeConfig['duration_minutes']))
                                <span class="dash-spec-pill">{{ $activeConfig['duration_minutes'] }} menit</span>
                            @endif
                        </div>
                        <div class="dash-focus-actions">
                            <p class="dash-focus-copy">Sesi tes sedang aktif. Lanjutkan dan selesaikan sebelum waktu berakhir.</p>
                            <a href="{{ $takeUrl($active) }}" class="p-btn p-btn--primary">
                                <i class="fas fa-play" aria-hidden="true"></i>
                                <span>Lanjutkan {{ $active->label() }}</span>
                            </a>
                        </div>
                    </div>
                </section>
            @elseif($next)
                <section class="p-section" aria-labelledby="dash-focus-title">
                    <p class="p-section-label">Tes Berikutnya</p>
                    <div class="dash-focus">
                        <div class="dash-focus-head">
                            <h2 id="dash-focus-title">{{ $next->label() }}</h2>
                            @if($nextBlockedBy)
                                <span class="p-badge p-badge--locked"><i class="fas fa-lock" aria-hidden="true"></i>Terkunci (Urutan)</span>
                            @else
                                <span class="p-badge p-badge--ready"><span class="p-badge-dot" aria-hidden="true"></span>Siap Dimulai</span>
                            @endif
                        </div>
                        @if(!empty($nextConfig['description']))
                            <p class="dash-focus-meta">{{ $nextConfig['description'] }}</p>
                        @endif
                        <div class="dash-focus-specs">
                            <span class="dash-spec-pill">Urutan {{ $positions[$next->id] }}</span>
                            @if(!empty($nextConfig['column_count']))
                                <span class="dash-spec-pill">{{ $nextConfig['column_count'] }} kolom</span>
                            @elseif(!empty($nextConfig['question_count']))
                                <span class="dash-spec-pill">{{ $nextConfig['question_count'] }} item</span>
                            @endif
                            @if(!empty($nextConfig['duration_minutes']))
                                <span class="dash-spec-pill">{{ $nextConfig['duration_minutes'] }} menit</span>
                            @endif
                        </div>
                        <div class="dash-focus-actions">
                            <p class="dash-focus-copy">
                                @if($nextBlockedBy)
                                    Selesaikan {{ $nextBlockedBy->label() }} terlebih dahulu sebelum memulai modul ini.
                                @else
                                    Pastikan koneksi stabil sebelum menekan tombol mulai.
                                @endif
                            </p>
                            @if($nextBlockedBy)
                                <button type="button" class="p-btn" disabled>Selesaikan {{ $nextBlockedBy->label() }} dahulu</button>
                            @elseif($isPsychological($next))
                                <a href="{{ route('test.' . $next->test_type . '.start', $next) }}" class="p-btn p-btn--primary">
                                    <i class="fas fa-play" aria-hidden="true"></i>
                                    <span>Mulai {{ $next->label() }}</span>
                                </a>
                            @else
                                <a href="{{ route('test.kraeplin.tutorial', $next) }}" class="p-btn p-btn--primary">
                                    <i class="fas fa-play" aria-hidden="true"></i>
                                    <span>Mulai {{ $next->label() }}</span>
                                </a>
                            @endif
                        </div>
                        <div class="dash-help">
                            <p class="dash-help-label">Petunjuk Pengerjaan</p>
                            <ol class="dash-help-list">
                                <li>Kerjakan setiap modul sesuai urutan yang ditentukan HR.</li>
                                <li>Timer berjalan otomatis di server dan jawaban tersimpan berkala.</li>
                                <li>Kumpulkan jawaban sebelum batas waktu modul berakhir.</li>
                            </ol>
                        </div>
                    </div>
                </section>
            @else
                <section class="p-section" aria-labelledby="dash-focus-title">
                    <p class="p-section-label">Status Penugasan</p>
                    <div class="dash-focus dash-focus--done">
                        <div class="dash-focus-head">
                            <h2 id="dash-focus-title">Seluruh Tes Selesai</h2>
                            <span class="p-badge p-badge--done"><span class="p-badge-dot" aria-hidden="true"></span>{{ $completed }} / {{ $total }} Selesai</span>
                        </div>
                        <p class="dash-focus-meta">Semua rangkaian asesmen yang ditugaskan telah Anda selesaikan. Anda dapat meninjau riwayat tiap modul di halaman Status Tes.</p>
                        <div class="dash-focus-actions">
                            <p class="dash-focus-copy">Terima kasih telah menyelesaikan seluruh modul tes.</p>
                            <a href="{{ route('test.status') }}" class="p-btn">Lihat Status Tes</a>
                        </div>
                    </div>
                </section>
            @endif

            <section class="p-section" aria-labelledby="dash-step-title">
                <h2 class="p-section-label" id="dash-step-title">
                    Urutan Tes <span class="p-count">{{ $total }}</span>
                </h2>
                <div class="dash-step-grid">
                    @foreach($assignments as $assignment)
                        @php
                            $cfg = config('tests.' . $assignment->test_type, []);
                            $isDone = $assignment->status === 'completed';
                            $isActive = $assignment->status === 'in_progress';
                            $isLocked = !$isDone && !$isActive && $assignment->urutan !== null
                                && $assignments->contains(fn ($a) => $a->id !== $assignment->id && $a->urutan !== null && $a->urutan < $assignment->urutan && $a->status !== 'completed');
                            $cardClass = $isActive ? 'dash-step-card--active' : ($isDone ? 'dash-step-card--done' : '');
                            $badgeClass = $isActive ? 'p-badge--active' : ($isDone ? 'p-badge--done' : ($isLocked ? 'p-badge--locked' : 'p-badge--ready'));
                            $stateText = $isDone ? 'Selesai' : ($isActive ? 'Berlangsung' : ($isLocked ? 'Terkunci' : 'Siap'));
                        @endphp
                        <div class="dash-step-card {{ $cardClass }}">
                            <div class="dash-step-left">
                                <span class="dash-step-num" aria-hidden="true">{{ str_pad((string) $positions[$assignment->id], 2, '0', STR_PAD_LEFT) }}</span>
                                <div class="dash-step-info">
                                    <span class="dash-step-name">{{ $assignment->label() }}</span>
                                    <span class="dash-step-meta">
                                        @if(!empty($cfg['column_count']))
                                            {{ $cfg['column_count'] }} kolom
                                        @else
                                            {{ !empty($cfg['question_count']) ? $cfg['question_count'] . ' item' : '-' }}
                                        @endif
                                        @if(!empty($cfg['duration_minutes']))
                                            &middot; {{ $cfg['duration_minutes'] }} menit
                                        @endif
                                    </span>
                                </div>
                            </div>
                            <div class="dash-step-right">
                                <span class="p-badge {{ $badgeClass }}">
                                    @if($isLocked)
                                        <i class="fas fa-lock" aria-hidden="true"></i>
                                    @else
                                        <span class="p-badge-dot" aria-hidden="true"></span>
                                    @endif
                                    {{ $stateText }}
                                </span>
                                @if($isDone)
                                    <a href="{{ route('test.' . $assignment->test_type . '.result', $assignment) }}" class="dash-step-link">Riwayat &rarr;</a>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif

        @if(Auth::user()->admin_notes)
            <div class="dash-note-card">
                <span class="dash-note-label"><i class="fas fa-sticky-note" aria-hidden="true"></i> Catatan HR</span>
                <p>{{ Auth::user()->admin_notes }}</p>
            </div>
        @endif

        <div class="p-footer">
            <a href="{{ route('test.index') }}" class="p-btn p-btn--quiet">Buka Daftar Tes</a>
            <a href="{{ route('test.status') }}" class="p-btn p-btn--quiet">Buka Status Tes</a>
        </div>
    </main>
</div>
@endsection
