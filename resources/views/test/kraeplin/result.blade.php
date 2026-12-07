@extends('layouts.app')

@section('title', 'Status ' . $testLabel)
@section('brand_suffix', 'PSIKOLOGITEST')
@section('test_shell', '1')

@section('content')
@php
    $durationSeconds = 0;
    if ($kraeplinTest && (int) $kraeplinTest->completion_time > 0) {
        $durationSeconds = (int) $kraeplinTest->completion_time;
    } elseif ($assignment->started_at && $assignment->completed_at) {
        $durationSeconds = $assignment->started_at->diffInSeconds($assignment->completed_at);
    }
    $durationText = floor($durationSeconds / 60) . ' menit ' . ($durationSeconds % 60) . ' detik';

    $totalQuestions = (int) config('tests.kraeplin.question_count', 50);
    $answeredCount = $kraeplinTest
        ? min((int) $kraeplinTest->correct_answers + (int) $kraeplinTest->wrong_answers, $totalQuestions ?: PHP_INT_MAX)
        : 0;
    $completedAt = $assignment->completed_at ?? $kraeplinTest?->created_at;

    $nextAssignment = $assignments->first(function ($item) use ($assignment) {
        return $item->id !== $assignment->id
            && $item->status !== 'completed'
            && !empty(config('tests.' . $item->test_type . '.available'));
    });
    $isNextPsychological = $nextAssignment
        ? in_array($nextAssignment->test_type, ['msdt', 'papi', 'disc'], true)
        : false;
@endphp

@include('test.partials.result-card-styles')

<div class="psy-page">
    <header class="psy-topbar">
        <div class="psy-topbar-inner">
            <a href="{{ route('home') }}" class="psy-brand">
                <span class="psy-brand-name">PSIKOLOGITEST</span>
                <span class="psy-brand-sub">Penilaian Psikologi</span>
            </a>
            <nav class="psy-nav" aria-label="Navigasi peserta">
                <a href="{{ route('home') }}" class="psy-nav-link">Dashboard</a>
                <a href="{{ route('test.index') }}" class="psy-nav-link">Daftar Tes</a>
                <a href="{{ route('test.status') }}" class="psy-nav-link is-active">Status Tes</a>
                <a href="{{ route('logout') }}" class="psy-nav-link" onclick="event.preventDefault(); document.getElementById('logout-kraeplin-result-form').submit();">Keluar</a>
                <form id="logout-kraeplin-result-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
            </nav>
        </div>
    </header>

    <main class="psy-main">
        <div class="psy-done">
            <div class="psy-done-header">
                <div class="psy-done-title">
                    <span class="psy-done-check" aria-hidden="true">&#10003;</span>
                    <div>
                        <h1>Tes selesai</h1>
                        <p>{{ $testLabel }}</p>
                    </div>
                </div>
                <div class="psy-done-meta">
                    <strong>{{ $completedAt ? $completedAt->format('d M Y, H:i') : '-' }}</strong>
                    <span>{{ $durationText }}</span>
                </div>
            </div>

            <div class="psy-done-body">
                <div class="psy-done-alert">
                    <strong>Jawaban Anda sudah tersimpan.</strong>
                    Hasil dan interpretasi tes hanya dapat dilihat oleh HR atau psikolog.
                </div>

                <div class="psy-done-stats">
                    <div class="psy-done-stat">
                        <span>Peserta</span>
                        <strong>{{ $assignment->user->name }}</strong>
                    </div>
                    <div class="psy-done-stat">
                        <span>Status Tes</span>
                        <strong>Tes selesai</strong>
                    </div>
                    <div class="psy-done-stat">
                        <span>Waktu Pengerjaan</span>
                        <strong>{{ $durationText }}</strong>
                    </div>
                    <div class="psy-done-stat">
                        <span>Soal Terjawab</span>
                        <strong>{{ $answeredCount }} dari {{ $totalQuestions }}</strong>
                    </div>
                </div>

                <div class="psy-done-actions">
                    @if($nextAssignment)
                        @if($isNextPsychological)
                            <a href="{{ route('test.' . $nextAssignment->test_type . '.start', $nextAssignment) }}" class="psy-done-action primary">
                                Lanjut: {{ $nextAssignment->label() }} &rarr;
                            </a>
                        @else
                            <form action="{{ route('test.start') }}" method="POST" class="d-inline">
                                @csrf
                                <input type="hidden" name="assignment_id" value="{{ $nextAssignment->id }}">
                                <button type="submit" class="psy-done-action primary">
                                    Lanjut: {{ $nextAssignment->label() }} &rarr;
                                </button>
                            </form>
                        @endif
                    @endif
                    <a href="{{ route('test.index') }}" class="psy-done-action">Kembali ke daftar tes</a>
                </div>
            </div>
        </div>
    </main>
</div>
@endsection
