@extends('layouts.app')

@section('title', 'Status Tes')
@section('brand_suffix', 'PSIKOLOGITEST')

@section('test_status_shell', '1')

@push('styles')
<style>
    .test-status-shell {
        background: var(--dash-surface);
        color: var(--dash-ink);
    }
    .test-status-shell,
    .test-status-shell button,
    .test-status-shell input { font-family: 'Source Sans 3', system-ui, -apple-system, 'Segoe UI', sans-serif; }

    .test-status-shell .main-header,
    .test-status-shell .main-sidebar { display: none !important; }
    .test-status-shell .wrapper { height: auto; overflow: visible; }
    .test-status-shell .content-wrapper { margin: 0 !important; height: auto; overflow: visible; }
    .test-status-shell .content { padding: 0; }
    body.test-status-shell .content > .container-fluid { padding: 0; }

    .test-status-shell a:focus-visible,
    .test-status-shell button:focus-visible { outline: 2px solid var(--dash-accent-strong); outline-offset: 3px; }

    .status-topbar { border-bottom: 1px solid var(--dash-line); background: var(--dash-raised); }
    .status-topbar-inner {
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
    .status-brand {
        display: flex;
        flex-direction: column;
        justify-content: center;
        min-height: 44px;
        color: var(--dash-ink);
        text-decoration: none;
    }
    .status-brand-name { font-size: 14px; font-weight: 600; letter-spacing: 0.14em; }
    .status-brand-sub { color: var(--dash-muted); font-size: 11px; letter-spacing: 0.02em; }
    .status-nav { display: flex; align-items: center; gap: 4px; flex-wrap: wrap; }
    .status-nav-link {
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
    .status-nav-link:hover { background: var(--dash-accent-soft); color: var(--dash-accent-strong); }
    .status-nav-link.is-active { color: var(--dash-accent-strong); background: var(--dash-accent-soft); }

    .status-main { max-width: var(--shell-max); margin: 0 auto; padding: 20px var(--shell-pad) 32px; }
    .status-kicker {
        margin: 0 0 4px;
        color: var(--dash-muted);
        font-size: 11px;
        font-weight: 600;
        letter-spacing: 0.08em;
        text-transform: uppercase;
    }
    .status-main h1 { margin: 0; font-size: 22px; font-weight: 600; letter-spacing: -0.01em; line-height: 1.15; }

    .status-section { margin-top: 20px; }
    .status-section-label {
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
    .status-count {
        padding: 1px 7px;
        border-radius: 999px;
        background: var(--dash-accent-soft);
        color: var(--dash-accent-strong);
        font-size: 11px;
        letter-spacing: 0;
    }

    .status-summary {
        padding: 16px;
        border: 1px solid var(--dash-accent-line);
        border-radius: 10px;
        background: var(--dash-accent-soft);
    }
    .status-summary-head { display: flex; align-items: baseline; justify-content: space-between; gap: 12px; flex-wrap: wrap; }
    .status-summary-count { margin: 0; font-size: 18px; font-weight: 600; }
    .status-summary-count small { margin-left: 4px; color: var(--dash-muted); font-size: 12px; font-weight: 400; }
    .status-summary-percent { color: var(--dash-accent-strong); font-size: 22px; font-weight: 600; }
    .status-progress {
        height: 8px;
        margin-top: 10px;
        border-radius: 99px;
        background: var(--dash-raised);
        overflow: hidden;
    }
    .status-progress > span { display: block; height: 100%; border-radius: 99px; background: var(--dash-accent); }
    .status-chips { display: flex; flex-wrap: wrap; gap: 6px; margin-top: 10px; }
    .status-chip {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 9px;
        border: 1px solid var(--dash-accent-line);
        border-radius: 999px;
        background: var(--dash-raised);
        color: var(--dash-accent-strong);
        font-size: 11px;
        font-weight: 600;
    }
    .status-chip b { font-weight: 600; }

    .status-list { display: grid; gap: 12px; }

    .status-card {
        border: 1px solid var(--dash-line);
        border-top: 3px solid var(--dash-line);
        border-radius: 10px;
        background: var(--dash-raised);
    }
    .status-card--in_progress { border-top-color: var(--dash-accent); }
    .status-card--completed { border-top-color: var(--dash-accent-line); }
    .status-card--assigned { border-top-color: var(--dash-line); }

    .status-card-head {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 16px;
        padding: 14px 16px;
    }
    .status-card-text { min-width: 0; flex: 1; }
    .status-card-title { display: flex; align-items: center; flex-wrap: wrap; gap: 8px; }
    .status-row-title { margin: 0; font-size: 15px; font-weight: 600; }
    .status-row-meta { margin: 4px 0 0; color: var(--dash-muted); font-size: 12px; line-height: 1.4; }

    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        flex: none;
        padding: 3px 8px;
        border: 1px solid var(--dash-accent-line);
        border-radius: 999px;
        background: var(--dash-accent-soft);
        color: var(--dash-accent-strong);
        font-size: 11px;
        font-weight: 600;
    }
    .status-badge--in_progress { background: var(--dash-accent); border-color: var(--dash-accent); color: #FFFFFF; }
    .status-badge--completed { background: var(--dash-raised); }
    .status-badge--assigned { background: var(--dash-surface); border-color: var(--dash-line); color: var(--dash-muted); }
    .status-dot { width: 7px; height: 7px; border-radius: 50%; background: var(--dash-accent); flex: none; }
    .status-badge--completed .status-dot { background: var(--dash-muted); }
    .status-badge--assigned .status-dot { background: transparent; border: 1.5px solid var(--dash-muted); }

    .status-progress-line { display: flex; align-items: center; gap: 10px; max-width: 440px; margin-top: 9px; }
    .status-progress-bar { flex: 1; height: 7px; border-radius: 99px; background: var(--dash-line); overflow: hidden; }
    .status-progress-bar > span { display: block; height: 100%; border-radius: 99px; background: var(--dash-accent); }
    .status-progress-text { color: var(--dash-muted); font-size: 11px; white-space: nowrap; }
    .status-dates { margin: 7px 0 0; color: var(--dash-muted); font-size: 11px; }
    .status-dates span + span::before { content: " \00b7 "; }

    .status-action {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex: none;
        min-height: 44px;
        padding: 0 14px;
        border: 1px solid var(--dash-accent-line);
        border-radius: 6px;
        background: var(--dash-raised);
        color: var(--dash-accent-strong);
        font: 600 12px 'Source Sans 3', system-ui, sans-serif;
        text-decoration: none;
        white-space: nowrap;
        cursor: pointer;
    }
    .status-action:hover { background: var(--dash-accent-soft); border-color: var(--dash-accent); }
    .status-action--solid { background: var(--dash-accent); border-color: var(--dash-accent); color: #FFFFFF; }
    .status-action--solid:hover { background: var(--dash-accent-hover); border-color: var(--dash-accent-hover); }
    .status-action--quiet { border-color: var(--dash-line); color: var(--dash-muted); background: var(--dash-surface); }

    .status-empty { margin: 0; color: var(--dash-muted); font-size: 13px; }
    .status-footer { display: flex; gap: 8px; flex-wrap: wrap; margin-top: 24px; padding-top: 14px; border-top: 1px solid var(--dash-line); }

    @media (max-width: 600px) {
        .status-topbar-inner { gap: 8px; min-height: 0; }
        .status-brand { display: inline-flex; align-items: center; }
        .status-nav { width: 100%; gap: 0; }
        .status-nav-link { padding: 0 10px; }
        .status-main { padding-top: 16px; }
        .status-card-head { flex-direction: column; align-items: stretch; gap: 10px; padding: 12px 14px; }
        .status-card-head .status-action { width: 100%; }
        .status-row-title { font-size: 13px; }
        .status-progress-line { max-width: none; }
        .status-progress-text { white-space: normal; }
        .status-action { width: 100%; padding: 0 10px; font-size: 11px; }
        .status-footer .status-action { width: 100%; }
    }
</style>
@endpush

@section('content')
@php
    $isPsychological = function ($assignment) {
        return in_array($assignment->test_type, ['msdt', 'papi', 'disc'], true);
    };
    $countAnswers = function ($answers) {
        $count = 0;
        foreach ((array) $answers as $value) {
            if (is_array($value)) {
                if (!empty(array_filter($value, fn ($item) => $item !== null && $item !== ''))) {
                    $count++;
                }
            } elseif ($value !== null && $value !== '') {
                $count++;
            }
        }
        return $count;
    };
    $answeredCount = function ($assignment) use ($countAnswers, $activeSession) {
        if ($assignment->result && is_array($assignment->result->answers)) {
            return $countAnswers($assignment->result->answers);
        }
        if ($assignment->kraeplinTest) {
            return (int) $assignment->kraeplinTest->correct_answers
                + (int) $assignment->kraeplinTest->wrong_answers;
        }
        if ($assignment->status === 'in_progress'
            && $assignment->test_type === 'kraeplin'
            && $activeSession) {
            return (int) $activeSession->current_position;
        }
        return 0;
    };

    $total = $assignments->count();
    $completed = $assignments->where('status', 'completed')->count();
    $inProgress = $assignments->where('status', 'in_progress')->count();
    $assigned = $assignments->where('status', 'assigned')->count();
    $percent = $total > 0 ? (int) round(($completed / $total) * 100) : 0;
    $positions = $assignments->values()->mapWithKeys(fn ($assignment, $index) => [$assignment->id => $index + 1]);
@endphp

<div class="test-status-shell">
    <header class="status-topbar">
        <div class="status-topbar-inner">
            <a href="{{ route('home') }}" class="status-brand">
                <span class="status-brand-name">PSIKOLOGITEST</span>
                <span class="status-brand-sub">Penilaian Psikologi</span>
            </a>
            <nav class="status-nav" aria-label="Navigasi peserta">
                <a href="{{ route('home') }}" class="status-nav-link">Dashboard</a>
                <a href="{{ route('test.index') }}" class="status-nav-link">Daftar Tes</a>
                <a href="{{ route('test.status') }}" class="status-nav-link is-active">Status Tes</a>
                <a href="{{ route('logout') }}" class="status-nav-link" onclick="event.preventDefault(); document.getElementById('logout-status-form').submit();">Keluar</a>
                <form id="logout-status-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
            </nav>
        </div>
    </header>

    <main class="status-main">
        <p class="status-kicker">Riwayat pengerjaan</p>
        <h1>Status Tes</h1>

        @if($assignments->isEmpty())
            <section class="status-section">
                <p class="status-section-label">Penugasan</p>
                <p class="status-empty">Belum ada tes yang ditugaskan kepada Anda.</p>
            </section>
        @else
            <section class="status-section" aria-labelledby="status-summary-title">
                <h2 class="status-section-label" id="status-summary-title">Ringkasan</h2>
                <div class="status-summary">
                    <div class="status-summary-head">
                        <p class="status-summary-count">
                            {{ $completed }} dari {{ $total }}<small>tes selesai</small>
                        </p>
                        <span class="status-summary-percent">{{ $percent }}%</span>
                    </div>
                    <div class="status-progress" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="{{ $percent }}" aria-label="Progres penyelesaian tes">
                        <span style="width: {{ $percent }}%"></span>
                    </div>
                    <div class="status-chips">
                        <span class="status-chip">Selesai <b>{{ $completed }}</b></span>
                        <span class="status-chip">Berlangsung <b>{{ $inProgress }}</b></span>
                        <span class="status-chip">Belum dimulai <b>{{ $assigned }}</b></span>
                    </div>
                </div>
            </section>

            <section class="status-section" aria-labelledby="status-history-title">
                <h2 class="status-section-label" id="status-history-title">
                    Riwayat tes <span class="status-count">{{ $total }}</span>
                </h2>
                <div class="status-list">
                    @foreach($assignments as $assignment)
                        @php
                            $testConfig = config('tests.' . $assignment->test_type, []);
                            $totalQuestions = (int) ($testConfig['question_count'] ?? 0);
                            $answered = min($answeredCount($assignment), $totalQuestions ?: PHP_INT_MAX);
                            $questionPercent = $totalQuestions > 0
                                ? (int) round(($answered / $totalQuestions) * 100)
                                : 0;
                            $statusLabel = $assignment->status === 'completed'
                                ? 'Tes selesai'
                                : ($assignment->status === 'in_progress' ? 'Berlangsung' : 'Ditugaskan');
                            $completedAt = $assignment->completed_at
                                ?? $assignment->result?->completed_at
                                ?? $assignment->kraeplinTest?->created_at;
                        @endphp
                        <article class="status-card status-card--{{ $assignment->status }}">
                            <div class="status-card-head">
                                <div class="status-card-text">
                                    <div class="status-card-title">
                                        <h3 class="status-row-title">{{ $assignment->label() }}</h3>
                                        <span class="status-badge status-badge--{{ $assignment->status }}">
                                            <span class="status-dot" aria-hidden="true"></span>{{ $statusLabel }}
                                        </span>
                                    </div>
                                    <p class="status-row-meta">
                                        Urutan {{ $positions[$assignment->id] }}
                                        &middot; {{ $testConfig['description'] ?? '-' }}
                                    </p>

                                    @if($assignment->status === 'assigned')
                                        <p class="status-row-meta">Belum dimulai &middot; {{ $totalQuestions }} soal</p>
                                    @else
                                        <div class="status-progress-line">
                                            <div class="status-progress-bar" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="{{ $questionPercent }}" aria-label="Soal terjawab {{ $assignment->label() }}">
                                                <span style="width: {{ $questionPercent }}%"></span>
                                            </div>
                                            <span class="status-progress-text">{{ $answered }} dari {{ $totalQuestions }} soal terjawab</span>
                                        </div>
                                    @endif

                                    <p class="status-dates">
                                        @if($assignment->started_at)
                                            <span>Mulai {{ $assignment->started_at->format('d M Y, H:i') }}</span>
                                        @endif
                                        @if($completedAt)
                                            <span>Selesai {{ $completedAt->format('d M Y, H:i') }}</span>
                                        @endif
                                    </p>
                                </div>

                                <div>
                                    @if($assignment->status === 'in_progress')
                                        <a href="{{ $isPsychological($assignment) ? route('test.' . $assignment->test_type . '.take', $assignment) : route('test.take') }}" class="status-action status-action--solid">
                                            Lanjutkan
                                        </a>
                                    @elseif($assignment->status === 'completed')
                                        <a href="{{ route('test.' . $assignment->test_type . '.result', $assignment) }}" class="status-action">
                                            Lihat status tes
                                        </a>
                                    @elseif($assignment->status === 'assigned')
                                        <a href="{{ route('test.index') }}" class="status-action status-action--quiet">
                                            Buka daftar tes
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>
        @endif

        <div class="status-footer">
            <a href="{{ route('test.index') }}" class="status-action status-action--quiet">Lihat Daftar Tes</a>
            <a href="{{ route('home') }}" class="status-action status-action--quiet">Kembali ke Dashboard</a>
        </div>
    </main>
</div>
@endsection
