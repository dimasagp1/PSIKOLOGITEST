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
                <a href="{{ route('logout') }}" class="psy-nav-link" onclick="event.preventDefault(); document.getElementById('logout-result-form').submit();">Keluar</a>
                <form id="logout-result-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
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
                        <strong>{{ $durationText }}</strong>
                    </div>
                    <div class="psy-done-stat">
                        <span>Soal Terjawab</span>
                        <strong>{{ $answeredCount }} dari {{ $totalQuestions }}</strong>
                    </div>
                </div>

                <div class="psy-done-actions">
                    @if($nextAssignment)
                        <a href="{{ route('test.' . $nextAssignment->test_type . '.start', $nextAssignment) }}" class="psy-done-action primary">
                            Lanjut: {{ $nextAssignment->label() }} &rarr;
                        </a>
                    @endif
                    <a href="{{ route('test.index') }}" class="psy-done-action">Kembali ke daftar tes</a>
                </div>
            </div>
        </div>
    </main>
</div>
