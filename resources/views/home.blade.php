@extends('layouts.app')

@section('title', 'Dashboard')
@section('brand_suffix', 'PSIKOLOGITEST')

@section('dashboard_shell', '1')

@push('styles')
<style>
    .dashboard-shell {
        background: var(--dash-surface);
        color: var(--dash-ink);
    }
    .dashboard-shell,
    .dashboard-shell button,
    .dashboard-shell input { font-family: 'Source Sans 3', system-ui, -apple-system, 'Segoe UI', sans-serif; }

    .dashboard-shell .main-header,
    .dashboard-shell .main-sidebar { display: none !important; }
    .dashboard-shell .wrapper { height: auto; overflow: visible; }
    .dashboard-shell .content-wrapper { margin: 0 !important; height: auto; overflow: visible; }
    .dashboard-shell .content { padding: 0; }

    .dash a:focus-visible,
    .dash button:focus-visible { outline: 2px solid var(--dash-accent-strong); outline-offset: 3px; }

    .dash-topbar {
        border-bottom: 1px solid var(--dash-line);
        background: var(--dash-raised);
    }
    .dash-topbar-inner {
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
    .dash-brand {
        display: flex;
        flex-direction: column;
        justify-content: center;
        min-height: 44px;
        color: var(--dash-ink);
        text-decoration: none;
    }
    .dash-brand-name { font-size: 14px; font-weight: 600; letter-spacing: 0.14em; }
    .dash-brand-sub { color: var(--dash-muted); font-size: 11px; letter-spacing: 0.02em; }
    .dash-nav {
        display: flex;
        align-items: center;
        gap: 4px;
        flex-wrap: wrap;
    }
    .dash-nav-link {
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
    .dash-nav-link:hover { background: var(--dash-accent-soft); color: var(--dash-accent-strong); }
    .dash-nav-link.is-active { color: var(--dash-accent-strong); background: var(--dash-accent-soft); }

    .dash-main { max-width: var(--shell-max); margin: 0 auto; padding: 20px var(--shell-pad) 32px; }
    .dash-kicker {
        margin: 0 0 4px;
        color: var(--dash-muted);
        font-size: 11px;
        font-weight: 600;
        letter-spacing: 0.08em;
        text-transform: uppercase;
    }
    .dash-heading h1 { margin: 0; font-size: 22px; font-weight: 600; letter-spacing: -0.01em; line-height: 1.15; }
    .dash-stepper {
        display: flex;
        flex-wrap: wrap;
        gap: 8px 16px;
        margin: 12px 0 0;
        padding: 0;
        list-style: none;
    }
    .dash-step { display: inline-flex; align-items: center; gap: 8px; min-height: 28px; font-size: 12px; }
    .dash-step-num {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex: none;
        width: 22px;
        height: 22px;
        border: 1px solid var(--dash-line);
        border-radius: 50%;
        color: var(--dash-muted);
        font-size: 11px;
        font-weight: 600;
    }
    .dash-step--next .dash-step-num { border-color: var(--dash-accent-line); color: var(--dash-accent-strong); background: var(--dash-accent-soft); }
    .dash-step--active .dash-step-num { border-color: var(--dash-accent); color: #FFFFFF; background: var(--dash-accent); }
    .dash-step--done .dash-step-num { border-color: var(--dash-accent-line); color: var(--dash-accent-strong); background: var(--dash-raised); }
    .dash-step-name { color: var(--dash-ink); font-weight: 600; }
    .dash-step .dash-state { font-size: 11px; }
    .dash-eta { margin: 10px 0 0; color: var(--dash-muted); font-size: 12px; }

    .dash-notice {
        margin-top: 12px;
        padding: 10px 14px;
        border-left: 3px solid var(--dash-accent);
        background: var(--dash-raised);
        color: var(--dash-ink);
        font-size: 13px;
    }
    .dash-notice + .dash-notice { margin-top: 8px; }

    .dash-section { margin-top: 16px; }
    .dash-section-label {
        margin: 0 0 8px;
        color: var(--dash-muted);
        font-size: 11px;
        font-weight: 600;
        letter-spacing: 0.08em;
        text-transform: uppercase;
    }
    .dash-count { margin-left: 6px; color: var(--dash-accent-strong); font-size: 11px; }

    .dash-focus {
        padding: 16px;
        border: 1px solid var(--dash-accent-line);
        border-radius: 8px;
        background: var(--dash-accent-soft);
    }
    .dash-focus-head { display: flex; align-items: baseline; justify-content: space-between; gap: 12px; flex-wrap: wrap; }
    .dash-focus h2 { margin: 0; font-size: 18px; font-weight: 600; letter-spacing: -0.01em; }
    .dash-state { display: inline-flex; align-items: center; gap: 7px; color: var(--dash-muted); font-size: 12px; }
    .dash-dot { width: 7px; height: 7px; border-radius: 50%; background: var(--dash-accent); flex: none; }
    .dash-state--done .dash-dot { background: var(--dash-muted); }
    .dash-state--next .dash-dot { background: transparent; border: 1.5px solid var(--dash-accent); }
    .dash-focus-meta {
        margin: 6px 0 0;
        color: var(--dash-muted);
        font-size: 12px;
        line-height: 1.35;
        white-space: normal;
        overflow: visible;
    }
    .dash-focus-actions {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        margin-top: 10px;
    }
    .dash-focus-copy { margin: 0; color: var(--dash-muted); font-size: 13px; }

    .dash-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 44px;
        padding: 0 20px;
        border: 1px solid var(--dash-accent);
        border-radius: 6px;
        background: var(--dash-accent);
        color: #FFFFFF;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
    }
    .dash-button:hover { background: var(--dash-accent-hover); border-color: var(--dash-accent-hover); }

    .dash-link {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex: none;
        min-height: 44px;
        padding: 0 12px;
        border: 1px solid var(--dash-accent-line);
        border-radius: 6px;
        background: var(--dash-raised);
        color: var(--dash-accent-strong);
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        white-space: nowrap;
    }
    .dash-link:hover { background: var(--dash-accent-soft); border-color: var(--dash-accent); }

    .dash-note {
        margin-top: 16px;
        padding-top: 12px;
        border-top: 1px solid var(--dash-line);
    }
    .dash-note span { color: var(--dash-muted); font-size: 11px; font-weight: 600; letter-spacing: 0.08em; text-transform: uppercase; }
    .dash-note p { margin: 6px 0 0; font-size: 13px; }

    .dash-help { margin-top: 14px; padding-top: 12px; border-top: 1px solid var(--dash-line); }
    .dash-help-label {
        margin: 0 0 8px;
        color: var(--dash-muted);
        font-size: 11px;
        font-weight: 600;
        letter-spacing: 0.08em;
        text-transform: uppercase;
    }
    .dash-help-list { list-style: none; counter-reset: dash-help; margin: 0; padding: 0; }
    .dash-help-list li {
        counter-increment: dash-help;
        display: flex;
        align-items: baseline;
        gap: 10px;
        padding: 6px 0;
        color: var(--dash-muted);
        font-size: 12px;
        line-height: 1.35;
    }
    .dash-help-list li + li { border-top: 1px solid var(--dash-line); }
    .dash-help-list li::before {
        content: counter(dash-help);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex: none;
        width: 18px;
        height: 18px;
        border-radius: 50%;
        background: var(--dash-accent-soft);
        color: var(--dash-accent-strong);
        font-size: 11px;
        font-weight: 600;
    }

    .dash-empty { margin: 32px 0 0; font-size: 14px; }
    .dash-empty p { color: var(--dash-muted); }

    @media (max-width: 899px) {
        .dash-focus-actions { align-items: flex-start; flex-direction: column; gap: 10px; }
    }

    @media (max-width: 600px) {
        .dash-topbar-inner { gap: 8px; min-height: 0; }
        .dash-brand { min-height: 44px; display: inline-flex; align-items: center; }
        .dash-nav { width: 100%; gap: 0; }
        .dash-nav-link { padding: 0 10px; }
        .dash-main { padding-top: 16px; }
        .dash-heading h1 { font-size: 22px; }
        .dash-focus { padding: 14px; }
        .dash-stepper { gap: 6px 10px; }
        .dash-link { padding: 0 10px; font-size: 11px; }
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
    $activeConfig = $active ? config('tests.' . $active->test_type, []) : [];
    $positions = $assignments->values()->mapWithKeys(fn ($assignment, $index) => [$assignment->id => $index + 1]);
    $next = $upcoming->first();
    $nextConfig = $next ? config('tests.' . $next->test_type, []) : [];

    $remainingMinutes = 0;
    foreach ($assignments as $assignment) {
        if ($assignment->status === 'completed') {
            continue;
        }
        $remainingMinutes += (int) config('tests.' . $assignment->test_type . '.duration_minutes', 0);
    }
@endphp

<div class="dash">
    <header class="dash-topbar">
        <div class="dash-topbar-inner">
            <a href="{{ route('home') }}" class="dash-brand">
                <span class="dash-brand-name">PSIKOLOGITEST</span>
                <span class="dash-brand-sub">Penilaian Psikologi</span>
            </a>
            <nav class="dash-nav" aria-label="Navigasi peserta">
                <a href="{{ route('home') }}" class="dash-nav-link {{ request()->routeIs('home') ? 'is-active' : '' }}">Dashboard</a>
                <a href="{{ route('test.index') }}" class="dash-nav-link {{ request()->routeIs('test.index') ? 'is-active' : '' }}">Daftar Tes</a>
                <a href="{{ route('test.status') }}" class="dash-nav-link {{ request()->routeIs('test.status') ? 'is-active' : '' }}">Status Tes</a>
                <a href="{{ route('logout') }}" class="dash-nav-link" onclick="event.preventDefault(); document.getElementById('logout-dashboard-form').submit();">Keluar</a>
                <form id="logout-dashboard-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
            </nav>
        </div>
    </header>

    <main class="dash-main">
        <div class="dash-heading">
            <p class="dash-kicker">Portal peserta</p>
            <h1>{{ Auth::user()->name }}</h1>
        </div>
        @if (session('status'))
            <div class="dash-notice" role="status">{{ session('status') }}</div>
        @endif
        @if (session('error'))
            <div class="dash-notice" role="alert">Perhatian: {{ session('error') }}</div>
        @endif

        @if($assignments->isEmpty())
            <div class="dash-empty">
                <p>Belum ada tes yang ditugaskan. Silakan hubungi HR/admin.</p>
                <a href="{{ route('test.index') }}" class="dash-link">Lihat daftar tes</a>
            </div>
        @else
            @if($active)
                <section class="dash-section" aria-labelledby="dash-focus-title">
                    <p class="dash-section-label">Sedang dikerjakan</p>
                    <div class="dash-focus">
                        <div class="dash-focus-head">
                            <h2 id="dash-focus-title">{{ $active->label() }}</h2>
                            <span class="dash-state"><span class="dash-dot" aria-hidden="true"></span>Berlangsung</span>
                        </div>
                        @if(!empty($activeConfig['description']) || !empty($activeConfig['duration_minutes']))
                            <p class="dash-focus-meta">
                                {{ $activeConfig['description'] ?? '' }}{{ !empty($activeConfig['description']) && !empty($activeConfig['duration_minutes']) ? ' · ' : '' }}{{ !empty($activeConfig['duration_minutes']) ? $activeConfig['duration_minutes'] . ' menit' : '' }}
                            </p>
                        @endif
                        <div class="dash-focus-actions">
                            <p class="dash-focus-copy">Sesi masih berjalan. Selesaikan sebelum waktu habis.</p>
                            <a href="{{ $takeUrl($active) }}" class="dash-button">Lanjutkan {{ $active->label() }}</a>
                        </div>
                    </div>
                </section>
            @elseif($next)
                <section class="dash-section" aria-labelledby="dash-focus-title">
                    <p class="dash-section-label">Tes berikutnya</p>
                    <div class="dash-focus">
                        <div class="dash-focus-head">
                            <h2 id="dash-focus-title">{{ $next->label() }}</h2>
                            <span class="dash-state dash-state--next"><span class="dash-dot" aria-hidden="true"></span>Ditugaskan</span>
                        </div>
                        <p class="dash-focus-meta">
                            Urutan {{ $positions[$next->id] }}
                            @if(!empty($nextConfig['description'])) &middot; {{ $nextConfig['description'] }} @endif
                            @if(!empty($nextConfig['duration_minutes'])) &middot; {{ $nextConfig['duration_minutes'] }} menit @endif
                        </p>
                        <div class="dash-focus-actions">
                            @if($isPsychological($next))
                                <a href="{{ route('test.' . $next->test_type . '.start', $next) }}" class="dash-button">Mulai {{ $next->label() }}</a>
                            @else
                                <form action="{{ route('test.start') }}" method="POST" class="d-inline">
                                    @csrf
                                    <input type="hidden" name="assignment_id" value="{{ $next->id }}">
                                    <button type="submit" class="dash-button">Mulai {{ $next->label() }}</button>
                                </form>
                            @endif
                        </div>
                        <div class="dash-help">
                            <p class="dash-help-label">Petunjuk pengerjaan</p>
                            <ol class="dash-help-list">
                                <li>Kerjakan tes sesuai urutan yang ditentukan HR.</li>
                                <li>Timer berjalan otomatis dan jawaban tersimpan selama pengerjaan.</li>
                                <li>Kumpulkan jawaban sebelum waktu habis.</li>
                            </ol>
                        </div>
                    </div>
                </section>
            @else
                <section class="dash-section" aria-labelledby="dash-focus-title">
                    <p class="dash-section-label">Selesai</p>
                    <div class="dash-focus">
                        <div class="dash-focus-head">
                            <h2 id="dash-focus-title">Selesai <span class="dash-count">{{ $completed }}</span></h2>
                        </div>
                        <p class="dash-focus-meta">{{ $completed }} dari {{ $total }} tes selesai</p>
                    </div>
                </section>
            @endif

            <section class="dash-section" aria-labelledby="dash-step-title">
                <h2 class="dash-section-label" id="dash-step-title">Urutan tes</h2>
                <ol class="dash-stepper">
                    @foreach($assignments as $assignment)
                        @php
                            $stepClass = $assignment->status === 'in_progress'
                                ? 'dash-step--active'
                                : ($assignment->status === 'completed' ? 'dash-step--done' : 'dash-step--next');
                            $stepStateClass = $assignment->status === 'completed'
                                ? 'dash-state--done'
                                : ($assignment->status === 'in_progress' ? '' : 'dash-state--next');
                            $stepStateText = $assignment->status === 'completed'
                                ? 'Selesai'
                                : ($assignment->status === 'in_progress' ? 'Berlangsung' : 'Ditugaskan');
                        @endphp
                        <li class="dash-step {{ $stepClass }}">
                            <span class="dash-step-num">{{ $positions[$assignment->id] }}</span>
                            <span class="dash-step-name">{{ $assignment->label() }}</span>
                            <span class="dash-state {{ $stepStateClass }}"><span class="dash-dot" aria-hidden="true"></span>{{ $stepStateText }}</span>
                        </li>
                    @endforeach
                </ol>
                @if($remainingMinutes > 0)
                    <p class="dash-eta">Estimasi sisa waktu: {{ $remainingMinutes }} menit</p>
                @endif
            </section>
        @endif

        @if(Auth::user()->admin_notes)
            <div class="dash-note">
                <span>Catatan HR</span>
                <p>{{ Auth::user()->admin_notes }}</p>
            </div>
        @endif
    </main>
</div>
@endsection
