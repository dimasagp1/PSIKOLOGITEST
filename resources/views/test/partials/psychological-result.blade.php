@php
    $durationSeconds = $result->started_at && $result->completed_at
        ? $result->started_at->diffInSeconds($result->completed_at)
        : 0;
    $durationText = floor($durationSeconds / 60) . ' menit ' . ($durationSeconds % 60) . ' detik';

    $totalQuestions = (int) config('tests.' . $result->test_type . '.question_count', 0);
    $answeredCount = 0;
    foreach ((array) $result->answers as $value) {
        if (is_array($value)) {
            if (!empty(array_filter($value, fn ($item) => $item !== null && $item !== ''))) {
                $answeredCount++;
            }
        } elseif ($value !== null && $value !== '') {
            $answeredCount++;
        }
    }

    $nextAssignment = $assignments->first(function ($item) use ($assignment) {
        return $item->id !== $assignment->id
            && in_array($item->test_type, ['msdt', 'papi', 'disc'], true)
            && $item->status !== 'completed';
    });
@endphp

@include('test.partials.result-card-styles')

<div class="p-shell">
    @include('test.partials.participant-topbar', ['logoutFormId' => 'logout-result-form'])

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
                    <strong>{{ $result->completed_at ? $result->completed_at->format('d M Y, H:i') : '-' }}</strong>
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
                        <strong>{{ $result->user->name }}</strong>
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
                        <a href="{{ route('test.' . $nextAssignment->test_type . '.start', $nextAssignment) }}" class="p-btn p-btn--primary">
                            <span>Lanjut: {{ $nextAssignment->label() }} &rarr;</span>
                        </a>
                    @endif
                    <a href="{{ route('test.index') }}" class="p-btn p-btn--quiet">Kembali ke Daftar Tes</a>
                </div>
            </div>
        </div>
    </main>
</div>
