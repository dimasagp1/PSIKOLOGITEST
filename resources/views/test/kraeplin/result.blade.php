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

<div class="p-shell">
    @include('test.partials.participant-topbar', ['logoutFormId' => 'logout-kraeplin-result-form'])

    <main class="p-main">
        <div class="psy-done">
            <div class="psy-done-header">
                <div class="psy-done-title">
                    <span class="psy-done-check" aria-hidden="true">
                        <i class="fas fa-check"></i>
                    </span>
                    <div>
                        <h1>Tes Selesai</h1>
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
                        <strong class="is-data">{{ $durationText }}</strong>
                    </div>
                    <div class="psy-done-stat">
                        <span>Soal Terjawab</span>
                        <strong class="is-data">{{ $answeredCount }} dari {{ $totalQuestions }}</strong>
                    </div>
                </div>

                <div class="psy-done-actions">
                    @if($nextAssignment)
                        @if($isNextPsychological)
                            <a href="{{ route('test.' . $nextAssignment->test_type . '.start', $nextAssignment) }}" class="p-btn p-btn--primary">
                                <span>Lanjut: {{ $nextAssignment->label() }} &rarr;</span>
                            </a>
                        @else
                            <form action="{{ route('test.start') }}" method="POST">
                                @csrf
                                <input type="hidden" name="assignment_id" value="{{ $nextAssignment->id }}">
                                <button type="submit" class="p-btn p-btn--primary">
                                    <span>Lanjut: {{ $nextAssignment->label() }} &rarr;</span>
                                </button>
                            </form>
                        @endif
                    @endif
                    <a href="{{ route('test.index') }}" class="p-btn p-btn--quiet">Kembali ke Daftar Tes</a>
                </div>
            </div>
        </div>
    </main>
</div>
@endsection
