@extends('layouts.app')

@section('title', 'Status Tes')
@section('brand_suffix', 'PSIKOLOGITEST')

@section('test_status_shell', '1')

@push('styles')
    @include('test.partials.participant-shell-styles')
    <style>
        .status-summary {
            padding: 18px 20px;
            border: 1px solid var(--color-primary-line);
            border-top: 3px solid var(--color-primary);
            border-radius: var(--radius-card);
            background: var(--color-card);
            box-shadow: 0 6px 20px rgba(36, 33, 30, 0.04);
        }
        .status-summary-head { display: flex; align-items: baseline; justify-content: space-between; gap: 12px; flex-wrap: wrap; }
        .status-summary-count { margin: 0; font-family: var(--font-heading); font-size: 18px; font-weight: 700; color: var(--color-ink); }
        .status-summary-count small { margin-left: 6px; color: var(--color-muted); font-family: var(--font-body); font-size: 13px; font-weight: 400; }
        .status-summary-percent {
            font-family: var(--font-mono);
            font-variant-numeric: tabular-nums;
            color: var(--color-primary-strong);
            font-size: 22px;
            font-weight: 700;
        }
        .status-progress {
            height: 8px;
            margin-top: 10px;
            border-radius: var(--radius-pill);
            background: var(--color-border);
            overflow: hidden;
        }
        .status-progress > span { display: block; height: 100%; border-radius: var(--radius-pill); background: var(--color-primary); }
        .status-chips { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 12px; }
        .status-chip {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 10px;
            border: 1px solid var(--color-border);
            border-radius: var(--radius-pill);
            background: var(--color-surface);
            color: var(--color-muted);
            font-size: 12px;
            font-weight: 600;
        }
        .status-chip b {
            font-family: var(--font-mono);
            font-variant-numeric: tabular-nums;
            color: var(--color-ink);
        }

        .status-list { display: grid; gap: 12px; }

        .status-card {
            border: 1px solid var(--color-border);
            border-top: 3px solid var(--color-border);
            border-radius: var(--radius-card);
            background: var(--color-card);
        }
        .status-card--in_progress { border-color: var(--color-primary-line); border-top-color: var(--color-primary); }
        .status-card--completed { border-top-color: var(--color-success); }
        .status-card--assigned { border-top-color: var(--color-border); }

        .status-card-head {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 16px;
            padding: 16px 18px;
        }
        .status-card-text { min-width: 0; flex: 1; }
        .status-card-title { display: flex; align-items: center; flex-wrap: wrap; gap: 8px; }
        .status-row-title { margin: 0; font-family: var(--font-heading); font-size: 16px; font-weight: 700; color: var(--color-ink); }
        .status-row-meta { margin: 4px 0 0; color: var(--color-muted); font-size: 13px; line-height: 1.45; }

        .status-progress-line { display: flex; align-items: center; gap: 10px; max-width: 440px; margin-top: 10px; }
        .status-progress-bar { flex: 1; height: 7px; border-radius: var(--radius-pill); background: var(--color-border); overflow: hidden; }
        .status-progress-bar > span { display: block; height: 100%; border-radius: var(--radius-pill); background: var(--color-primary); }
        .status-progress-text {
            font-family: var(--font-mono);
            font-variant-numeric: tabular-nums;
            color: var(--color-muted);
            font-size: 11.5px;
            white-space: nowrap;
        }
        .status-dates {
            margin: 8px 0 0;
            color: var(--color-muted);
            font-family: var(--font-mono);
            font-variant-numeric: tabular-nums;
            font-size: 11.5px;
        }
        .status-dates span + span::before { content: " \00b7 "; }

        .status-empty { margin: 0; color: var(--color-muted); font-size: 13.5px; }

        @media (max-width: 600px) {
            .status-summary { padding: 15px 14px; }
            .status-card-head { flex-direction: column; align-items: stretch; gap: 12px; padding: 14px; }
            .status-card-head .p-btn { width: 100%; }
            .status-progress-line { max-width: none; }
            .status-progress-text { white-space: normal; }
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
            return $activeSession->answeredCount();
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

<div class="p-shell">
    @include('test.partials.participant-topbar', ['logoutFormId' => 'logout-status-form'])

    <main class="p-main">
        <div class="p-head">
            <div>
                <p class="p-kicker">Riwayat Pengerjaan</p>
                <h1>Status Tes</h1>
                <p class="p-subtitle">Ringkasan kelengkapan jawaban, waktu mulai/selesai, dan akses ke status tiap modul.</p>
            </div>
            @if($total > 0)
                <div class="p-head-pill">
                    <span>Selesai</span>
                    <strong>{{ $completed }}/{{ $total }}</strong>
                </div>
            @endif
        </div>

        @if($assignments->isEmpty())
            <section class="p-section">
                <p class="p-section-label">Penugasan</p>
                <p class="status-empty">Belum ada tes yang ditugaskan kepada Anda.</p>
            </section>
        @else
            <section class="p-section" aria-labelledby="status-summary-title">
                <h2 class="p-section-label" id="status-summary-title">Ringkasan Progres</h2>
                <div class="status-summary">
                    <div class="status-summary-head">
                        <p class="status-summary-count">
                            {{ $completed }} dari {{ $total }}<small>modul tes selesai</small>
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

            <section class="p-section" aria-labelledby="status-history-title">
                <h2 class="p-section-label" id="status-history-title">
                    Riwayat Tes <span class="p-count">{{ $total }}</span>
                </h2>
                <div class="status-list">
                    @foreach($assignments as $assignment)
                        @php
                            $testConfig = config('tests.' . $assignment->test_type, []);
                            $isKraeplinCol = $assignment->test_type === 'kraeplin'
                                && (($assignment->kraeplinTest?->isColumnFormat())
                                    || ($assignment->status === 'in_progress' && $activeSession?->isColumnFormat())
                                    || ($assignment->status === 'assigned' && !empty($testConfig['column_count'])));
                            $totalColumns = (int) ($assignment->kraeplinTest?->columnCount() ?: ($activeSession?->columnCount() ?: ($testConfig['column_count'] ?? 40)));
                            $totalQuestions = $assignment->test_type === 'kraeplin' && $assignment->kraeplinTest && !$isKraeplinCol
                                ? $assignment->kraeplinTest->totalQuestionsCount()
                                : (int) ($testConfig['question_count'] ?? 0);
                            $answered = $answeredCount($assignment);
                            if (!$isKraeplinCol && $totalQuestions > 0) {
                                $answered = min($answered, $totalQuestions);
                            }
                            $activeColumns = $isKraeplinCol
                                ? ($assignment->status === 'in_progress' && $activeSession
                                    ? min($totalColumns, (int) $activeSession->current_position + 1)
                                    : (int) ($assignment->kraeplinTest?->analysis_results['active_columns'] ?? $totalColumns))
                                : 0;
                            $questionPercent = $isKraeplinCol
                                ? ($totalColumns > 0 ? (int) round(($activeColumns / $totalColumns) * 100) : 0)
                                : ($totalQuestions > 0 ? (int) round(($answered / $totalQuestions) * 100) : 0);
                            $statusLabel = $assignment->status === 'completed'
                                ? 'Tes selesai'
                                : ($assignment->status === 'in_progress' ? 'Berlangsung' : 'Ditugaskan');
                            $badgeClass = $assignment->status === 'completed'
                                ? 'p-badge--done'
                                : ($assignment->status === 'in_progress' ? 'p-badge--active' : 'p-badge--locked');
                            $completedAt = $assignment->completed_at
                                ?? $assignment->result?->completed_at
                                ?? $assignment->kraeplinTest?->created_at;
                        @endphp
                        <article class="status-card status-card--{{ $assignment->status }}">
                            <div class="status-card-head">
                                <div class="status-card-text">
                                    <div class="status-card-title">
                                        <h3 class="status-row-title">{{ $assignment->label() }}</h3>
                                        <span class="p-badge {{ $badgeClass }}">
                                            <span class="p-badge-dot" aria-hidden="true"></span>{{ $statusLabel }}
                                        </span>
                                    </div>
                                    <p class="status-row-meta">
                                        Urutan {{ str_pad((string) $positions[$assignment->id], 2, '0', STR_PAD_LEFT) }}
                                        &middot; {{ $testConfig['description'] ?? '-' }}
                                    </p>

                                    @if($assignment->status === 'assigned')
                                        <p class="status-row-meta">
                                            Belum dimulai &middot; {{ $isKraeplinCol ? $totalColumns . ' kolom' : $totalQuestions . ' soal' }}
                                        </p>
                                    @else
                                        <div class="status-progress-line">
                                            <div class="status-progress-bar" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="{{ $questionPercent }}" aria-label="Progres {{ $assignment->label() }}">
                                                <span style="width: {{ $questionPercent }}%"></span>
                                            </div>
                                            <span class="status-progress-text">
                                                @if($isKraeplinCol)
                                                    {{ $answered }} soal dijawab ({{ $activeColumns }}/{{ $totalColumns }} kolom)
                                                @else
                                                    {{ $answered }}/{{ $totalQuestions }} soal terjawab
                                                @endif
                                            </span>
                                        </div>
                                    @endif

                                    @if($assignment->started_at || $completedAt)
                                        <p class="status-dates">
                                            @if($assignment->started_at)
                                                <span>Mulai {{ $assignment->started_at->format('d M Y, H:i') }}</span>
                                            @endif
                                            @if($completedAt)
                                                <span>Selesai {{ $completedAt->format('d M Y, H:i') }}</span>
                                            @endif
                                        </p>
                                    @endif
                                </div>

                                <div>
                                    @if($assignment->status === 'in_progress')
                                        <a href="{{ $isPsychological($assignment) ? route('test.' . $assignment->test_type . '.take', $assignment) : route('test.take') }}" class="p-btn p-btn--primary">
                                            <i class="fas fa-play" aria-hidden="true"></i>
                                            <span>Lanjutkan</span>
                                        </a>
                                    @elseif($assignment->status === 'completed')
                                        <a href="{{ route('test.' . $assignment->test_type . '.result', $assignment) }}" class="p-btn">
                                            <span>Lihat status tes</span>
                                        </a>
                                    @elseif($assignment->status === 'assigned')
                                        <a href="{{ route('test.index') }}" class="p-btn p-btn--quiet">
                                            <span>Buka daftar tes</span>
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>
        @endif

        <div class="p-footer">
            <a href="{{ route('test.index') }}" class="p-btn p-btn--quiet">Lihat Daftar Tes</a>
            <a href="{{ route('home') }}" class="p-btn p-btn--quiet">Kembali ke Dashboard</a>
        </div>
    </main>
</div>
@endsection
