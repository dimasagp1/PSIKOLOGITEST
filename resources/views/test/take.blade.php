@extends('layouts.app')

@section('title', 'Tes Kraepelin - Pengerjaan')
@section('test_shell', '1')

@section('content')
<div class="kraepelin-take">
    <header class="kt-topbar">
        <div class="kt-topbar-inner">
            <a href="{{ route('home') }}" class="kt-brand">
                <span class="kt-brand-mark" aria-hidden="true">
                    <x-ui.brand-mark />
                </span>
                <span class="kt-brand-text">
                    <span class="kt-brand-name">PSIKOLOGITEST</span>
                    <span class="kt-brand-sub">Sistem Penilaian Psikologi Perusahaan</span>
                </span>
            </a>
            <nav class="kt-nav" aria-label="Navigasi peserta">
                <a href="{{ route('home') }}" class="kt-nav-link">Dashboard</a>
                <a href="{{ route('test.index') }}" class="kt-nav-link">Daftar Tes</a>
                <a href="{{ route('test.status') }}" class="kt-nav-link">Status Tes</a>
                <a href="{{ route('logout') }}" class="kt-nav-link kt-nav-link--logout" onclick="event.preventDefault(); document.getElementById('logout-kraepelin-form').submit();">Keluar</a>
                <form id="logout-kraepelin-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
            </nav>
        </div>
    </header>

    <main class="kt-main">
        <div class="kt-layout">
            <section class="kt-card" aria-labelledby="kt-title">
                <div class="kt-card-head">
                    <div>
                        <p class="kt-kicker">Sesi Aktif &middot; Kecepatan &amp; Ketelitian</p>
                        <h1 id="kt-title" class="kt-title">Tes Kraepelin</h1>
                    </div>
                    <div class="kt-timers" aria-label="Penghitung waktu tes">
                        <div class="kt-timer-box kt-timer-box--total">
                            <span class="kt-timer-label">Sisa Total</span>
                            <span class="kt-timer-val" id="total-timer">12:00</span>
                        </div>
                        <div class="kt-timer-box kt-timer-box--question">
                            <span class="kt-timer-label">Waktu Soal</span>
                            <span class="badge badge-info ml-2" id="question-timer">15</span>
                        </div>
                    </div>
                </div>

                <div class="kt-progress-wrap">
                    <div class="kt-progress-meta">
                        <span>Soal <strong id="current-number">{{ $session->current_position + 1 }}</strong> dari <strong>{{ count($session->current_test_data) }}</strong></span>
                        <span id="progress-text" class="kt-progress-pct">0%</span>
                    </div>
                    <div class="progress kt-progress">
                        <div id="progress-bar" class="progress-bar bg-success"
                             role="progressbar" style="width: 0%" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                </div>

                <div class="kt-stimulus">
                    <span class="kt-stimulus-label">Hitung Penjumlahan</span>
                    <div class="kt-stimulus-math" id="question-display">
                        {{ $session->current_test_data[$session->current_position]['number1'] }} + {{ $session->current_test_data[$session->current_position]['number2'] }}
                    </div>
                </div>

                <form id="answer-form" class="kt-form">
                    @csrf
                    <div class="kt-input-group">
                        <label for="answer-input" class="kt-input-label">Jawaban Anda</label>
                        <input type="number"
                               inputmode="numeric"
                               class="form-control kt-answer-input mx-auto"
                               id="answer-input"
                               min="2"
                               max="18"
                               required
                               autofocus
                               placeholder="?">
                        <small class="kt-input-hint">
                            Rentang <kbd>2</kbd>&ndash;<kbd>18</kbd> &middot; Tekan <kbd>Enter</kbd> untuk lanjut
                        </small>
                    </div>

                    <div class="kt-actions" role="group" aria-label="Aksi pengerjaan soal">
                        <button type="submit" class="btn btn-primary kt-btn kt-btn--primary" id="submit-btn">
                            <i class="fas fa-arrow-right" aria-hidden="true"></i> Jawab &amp; Lanjut
                        </button>
                        <button type="button" class="btn btn-secondary kt-btn kt-btn--quiet" id="skip-btn">
                            <i class="fas fa-forward" aria-hidden="true"></i> Lewati
                        </button>
                        <button type="button" class="btn btn-success kt-btn kt-btn--done" id="complete-btn">
                            <i class="fas fa-check-circle" aria-hidden="true"></i> Selesai
                        </button>
                    </div>
                </form>
            </section>

            <aside class="kt-aside" aria-label="Aturan pengerjaan tes">
                <p class="kt-aside-kicker">Panduan Singkat</p>
                <h2 class="kt-aside-title">Aturan Tes Kraepelin</h2>
                <ol class="kt-rule-list">
                    <li>
                        <span class="kt-rule-num" aria-hidden="true">01</span>
                        <div>
                            <strong>15 Detik per Soal</strong>
                            <span>Setiap butir penjumlahan memiliki batas waktu 15 detik.</span>
                        </div>
                    </li>
                    <li>
                        <span class="kt-rule-num" aria-hidden="true">02</span>
                        <div>
                            <strong>Auto-Skip Otomatis</strong>
                            <span>Jika waktu soal habis, sistem otomatis berpindah ke soal berikutnya.</span>
                        </div>
                    </li>
                    <li>
                        <span class="kt-rule-num" aria-hidden="true">03</span>
                        <div>
                            <strong>Total Waktu 12 Menit</strong>
                            <span>Sisa waktu keseluruhan terus berjalan dan disinkronkan ke server.</span>
                        </div>
                    </li>
                    <li>
                        <span class="kt-rule-num" aria-hidden="true">04</span>
                        <div>
                            <strong>Lewati atau Akhiri</strong>
                            <span>Gunakan <em>Lewati</em> bila ragu, atau <em>Selesai</em> jika ingin mengakhiri sesi.</span>
                        </div>
                    </li>
                </ol>
            </aside>
        </div>
    </main>

    <div id="ktTimeoutOverlay" class="kt-timeout-overlay" role="status" aria-live="assertive" style="display: none;">
        <div class="kt-timeout-card">
            <div class="kt-timeout-spinner" aria-hidden="true"></div>
            <h2 class="kt-timeout-title">Waktu Pengerjaan Habis</h2>
            <p class="kt-timeout-copy">Sedang menyimpan jawaban Anda dan mengarahkan ke halaman status tes...</p>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    body.test-shell .content { padding: 0; }
    body.test-shell .content > .container-fluid { padding: 0; }
    body.test-shell .content-wrapper { background: var(--color-surface); }

    .kraepelin-take {
        min-height: 100vh;
        background: var(--color-surface);
        color: var(--color-ink);
        font-family: var(--font-body);
    }
    .kraepelin-take * { box-sizing: border-box; }
    .kraepelin-take a:focus-visible,
    .kraepelin-take button:focus-visible,
    .kraepelin-take input:focus-visible {
        outline: 2px solid var(--color-primary-strong);
        outline-offset: 2px;
    }

    /* Topbar */
    .kt-topbar {
        position: sticky;
        top: 0;
        z-index: 40;
        border-bottom: 1px solid var(--color-border);
        background: var(--color-card);
    }
    .kt-topbar-inner {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px 16px;
        flex-wrap: wrap;
        min-height: 58px;
        max-width: var(--shell-max);
        margin: 0 auto;
        padding: 8px var(--shell-pad);
    }
    .kt-brand {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        min-height: 44px;
        color: var(--color-ink);
        text-decoration: none;
    }
    .kt-brand:hover { color: var(--color-ink); text-decoration: none; }
    .kt-brand-mark {
        width: 34px;
        height: 34px;
        border-radius: 8px;
        background: var(--color-primary);
        color: #FFFFFF;
        display: grid;
        place-items: center;
        flex: none;
    }
    .kt-brand-text { display: flex; flex-direction: column; justify-content: center; }
    .kt-brand-name { font-family: var(--font-heading); font-size: 14px; font-weight: 700; letter-spacing: .12em; line-height: 1.2; }
    .kt-brand-sub { color: var(--color-muted); font-size: 11px; }
    .kt-nav { display: flex; align-items: center; gap: 4px; flex-wrap: wrap; }
    .kt-nav-link {
        display: inline-flex;
        align-items: center;
        min-height: 44px;
        padding: 0 12px;
        border-radius: var(--radius-control);
        color: var(--color-muted);
        font-size: 13.5px;
        font-weight: 600;
        text-decoration: none;
    }
    .kt-nav-link:hover { background: var(--color-primary-soft); color: var(--color-primary-strong); text-decoration: none; }
    .kt-nav-link--logout:hover { background: var(--color-destructive-soft); color: #991B1B; }

    /* Layout */
    .kt-main { max-width: var(--shell-max); margin: 0 auto; padding: 24px var(--shell-pad) 40px; }
    .kt-layout {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 310px;
        gap: 18px;
        align-items: start;
    }

    /* Focus Card */
    .kt-card {
        background: var(--color-card);
        border: 1px solid var(--color-border);
        border-top: 3px solid var(--color-primary);
        border-radius: var(--radius-card);
        padding: 20px 22px 24px;
        box-shadow: 0 8px 24px rgba(36, 33, 30, 0.05);
    }
    .kt-card-head {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 14px;
        flex-wrap: wrap;
        padding-bottom: 16px;
        border-bottom: 1px solid var(--color-border);
    }
    .kt-kicker {
        margin: 0 0 3px;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: var(--color-primary-strong);
    }
    .kt-title {
        margin: 0;
        font-family: var(--font-heading);
        font-size: 21px;
        font-weight: 700;
        color: var(--color-ink);
    }
    .kt-timers {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }
    .kt-timer-box {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 6px 11px;
        border: 1px solid var(--color-border);
        border-radius: var(--radius-control);
        background: var(--color-surface);
    }
    .kt-timer-box--total {
        border-color: #FECACA;
        background: var(--color-destructive-soft);
    }
    .kt-timer-label {
        font-size: 10.5px;
        font-weight: 700;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        color: var(--color-muted);
    }
    .kt-timer-box--total .kt-timer-label { color: #991B1B; }
    .kt-timer-val {
        font-family: var(--font-mono);
        font-variant-numeric: tabular-nums;
        font-size: 17px;
        font-weight: 700;
        color: var(--color-destructive);
        line-height: 1;
    }
    #question-timer {
        font-family: var(--font-mono);
        font-variant-numeric: tabular-nums;
        font-size: 15px;
        font-weight: 700;
        padding: 5px 10px;
        border-radius: 6px;
        margin-left: 0 !important;
        min-width: 38px;
        text-align: center;
    }
    #question-timer.badge-info { background: var(--color-primary); color: #FFFFFF; }
    #question-timer.badge-warning { background: var(--color-warning); color: #FFFFFF; }
    #question-timer.badge-danger { background: var(--color-destructive); color: #FFFFFF; }

    /* Progress */
    .kt-progress-wrap { margin-top: 16px; }
    .kt-progress-meta {
        display: flex;
        align-items: center;
        justify-content: space-between;
        font-size: 12.5px;
        color: var(--color-muted);
        margin-bottom: 7px;
    }
    .kt-progress-meta strong,
    .kt-progress-pct {
        font-family: var(--font-mono);
        font-variant-numeric: tabular-nums;
        color: var(--color-ink);
        font-weight: 700;
    }
    .kt-progress {
        height: 8px;
        background: var(--color-border);
        border-radius: var(--radius-pill);
        overflow: hidden;
    }
    .kt-progress .progress-bar.bg-success {
        background: var(--color-primary) !important;
        transition: width 0.25s ease;
    }

    /* Stimulus */
    .kt-stimulus {
        margin-top: 18px;
        padding: 28px 18px;
        border: 1px solid var(--color-border);
        border-radius: var(--radius-card);
        background: var(--color-surface);
        text-align: center;
    }
    .kt-stimulus-label {
        display: block;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: var(--color-muted);
        margin-bottom: 8px;
    }
    .kt-stimulus-math {
        font-family: var(--font-mono);
        font-variant-numeric: tabular-nums;
        font-size: clamp(38px, 6vw, 54px);
        font-weight: 700;
        letter-spacing: 0.04em;
        color: var(--color-primary-strong);
        line-height: 1.1;
    }

    /* Form & Actions */
    .kt-form { margin-top: 20px; text-align: center; }
    .kt-input-group { margin-bottom: 18px; }
    .kt-input-label {
        display: block;
        font-family: var(--font-heading);
        font-size: 14px;
        font-weight: 600;
        color: var(--color-ink);
        margin-bottom: 8px;
    }
    .kt-answer-input {
        width: 190px;
        height: 68px;
        font-family: var(--font-mono);
        font-variant-numeric: tabular-nums;
        font-size: 30px;
        font-weight: 700;
        text-align: center;
        border: 1.5px solid var(--color-primary-line);
        border-radius: var(--radius-card);
        background: var(--color-card);
        color: var(--color-ink);
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }
    .kt-answer-input:focus {
        border-color: var(--color-primary);
        box-shadow: 0 0 0 3px rgba(31, 111, 107, 0.18);
        outline: none;
    }
    .kt-input-hint {
        display: block;
        margin-top: 8px;
        font-size: 12.5px;
        color: var(--color-muted);
    }
    .kt-input-hint kbd {
        background: var(--color-surface);
        color: var(--color-ink);
        border: 1px solid var(--color-border);
        border-radius: 4px;
        padding: 1px 6px;
        font-family: var(--font-mono);
        font-size: 11px;
    }

    .kt-actions {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-wrap: wrap;
        gap: 10px;
    }
    .kt-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        min-height: 46px;
        padding: 0 20px;
        border-radius: var(--radius-control);
        font-size: 14px;
        font-weight: 600;
    }
    .kt-btn--primary {
        background: var(--color-primary) !important;
        border-color: var(--color-primary) !important;
        color: #FFFFFF !important;
    }
    .kt-btn--primary:hover {
        background: var(--color-primary-hover) !important;
        border-color: var(--color-primary-hover) !important;
    }
    .kt-btn--quiet {
        background: var(--color-card) !important;
        border: 1px solid var(--color-border) !important;
        color: var(--color-ink) !important;
    }
    .kt-btn--quiet:hover {
        background: var(--color-surface) !important;
        border-color: var(--color-muted) !important;
    }
    .kt-btn--done {
        background: var(--color-primary-soft) !important;
        border: 1px solid var(--color-primary-line) !important;
        color: var(--color-primary-strong) !important;
    }
    .kt-btn--done:hover {
        background: var(--color-primary-strong) !important;
        border-color: var(--color-primary-strong) !important;
        color: #FFFFFF !important;
    }

    /* Aside Panel */
    .kt-aside {
        background: var(--color-card);
        border: 1px solid var(--color-border);
        border-radius: var(--radius-card);
        padding: 18px;
    }
    .kt-aside-kicker {
        margin: 0 0 3px;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: var(--color-primary-strong);
    }
    .kt-aside-title {
        margin: 0 0 14px;
        font-family: var(--font-heading);
        font-size: 16px;
        font-weight: 700;
        color: var(--color-ink);
    }
    .kt-rule-list {
        list-style: none;
        margin: 0;
        padding: 0;
        display: grid;
        gap: 10px;
    }
    .kt-rule-list li {
        display: grid;
        grid-template-columns: 28px minmax(0, 1fr);
        gap: 10px;
        align-items: start;
        padding: 10px 11px;
        border: 1px solid var(--color-border);
        border-radius: var(--radius-control);
        background: var(--color-surface);
    }
    .kt-rule-num {
        width: 28px;
        height: 28px;
        border-radius: 6px;
        background: var(--color-primary-soft);
        border: 1px solid var(--color-primary-line);
        color: var(--color-primary-strong);
        font-family: var(--font-mono);
        font-variant-numeric: tabular-nums;
        font-size: 11px;
        font-weight: 700;
        display: grid;
        place-items: center;
    }
    .kt-rule-list strong {
        display: block;
        font-family: var(--font-heading);
        font-size: 13px;
        color: var(--color-ink);
        line-height: 1.25;
    }
    .kt-rule-list div > span {
        display: block;
        margin-top: 2px;
        font-size: 12.5px;
        color: var(--color-muted);
        line-height: 1.4;
    }

    /* Timeout Overlay */
    .kt-timeout-overlay {
        position: fixed;
        inset: 0;
        z-index: 2100;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
        background: rgba(36, 33, 30, 0.45);
        backdrop-filter: blur(2px);
    }
    .kt-timeout-card {
        width: 100%;
        max-width: 400px;
        padding: 24px 22px;
        border: 1px solid var(--color-primary-line);
        border-top: 3px solid var(--color-primary);
        border-radius: var(--radius-card);
        background: var(--color-card);
        text-align: center;
        box-shadow: 0 12px 28px rgba(36, 33, 30, 0.16);
    }
    .kt-timeout-spinner {
        width: 34px;
        height: 34px;
        margin: 0 auto 14px;
        border: 3px solid var(--color-primary-soft);
        border-top-color: var(--color-primary);
        border-radius: 50%;
        animation: kt-spin 0.8s linear infinite;
    }
    .kt-timeout-title { margin: 0; font-family: var(--font-heading); font-size: 17px; font-weight: 600; color: var(--color-ink); }
    .kt-timeout-copy { margin: 6px 0 0; font-size: 13px; color: var(--color-muted); line-height: 1.45; }
    @keyframes kt-spin { to { transform: rotate(360deg); } }

    @media (max-width: 900px) {
        .kt-layout { grid-template-columns: 1fr; }
    }
    @media (max-width: 600px) {
        .kt-topbar-inner { gap: 6px; padding-top: 6px; padding-bottom: 6px; }
        .kt-nav { width: 100%; gap: 2px; }
        .kt-nav-link { padding: 0 10px; font-size: 13px; }
        .kt-main { padding-top: 16px; }
        .kt-card { padding: 16px 14px 20px; }
        .kt-actions { flex-direction: column; }
        .kt-actions .kt-btn { width: 100%; }
    }
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
let totalTimeRemaining = {{ (int) ($remainingTotalSeconds ?? $session->time_remaining) }};
let questionTimeRemaining = {{ (int) $session->getRemainingTimeForCurrentQuestion() }};
let totalDeadlineMs = Date.now() + (totalTimeRemaining * 1000);
let questionDeadlineMs = Date.now() + (questionTimeRemaining * 1000);
let totalTimerInterval;
let questionTimerInterval;
let syncTimeInterval;
let autoSkipCheckInterval;
let totalQuestions = {{ count($session->current_test_data) }};
let currentQuestion = {{ $session->current_position }};
const QUESTION_TIME_LIMIT = 15;
const TOTAL_TIME_LIMIT = 720;
const KRAEPLIN_STATUS_URL = @json($session->test_assignment_id ? route('test.kraeplin.result', $session->test_assignment_id) : route('test.status'));
let isProcessing = false;
let testCompleted = false;

function showTimeoutOverlay(visible) {
    const overlay = document.getElementById('ktTimeoutOverlay');
    if (overlay) {
        overlay.style.display = visible ? 'flex' : 'none';
    }
}

function finishOnTimeUp() {
    testCompleted = true;
    clearAllIntervals();
    disableAllButtons();
    showTimeoutOverlay(true);

    const minDisplay = new Promise(resolve => setTimeout(resolve, 900));
    const saveRequest = submitTimeUpdate(0).then(response => {
        if (!response.ok) {
            throw new Error('HTTP ' + response.status);
        }
        return response.json();
    });

    Promise.all([saveRequest, minDisplay])
        .then(([data]) => {
            window.location.href = (data && data.status_url) ? data.status_url : KRAEPLIN_STATUS_URL;
        })
        .catch(() => {
            showTimeoutOverlay(false);
            Swal.fire({
                icon: 'warning',
                title: 'Waktu Habis',
                text: 'Gagal menyimpan hasil tes secara otomatis. Periksa koneksi Anda lalu coba lagi.',
                confirmButtonText: 'Coba Simpan Ulang',
                allowOutsideClick: false,
                allowEscapeKey: false
            }).then((result) => {
                if (result.isConfirmed) {
                    finishOnTimeUp();
                }
            });
        });
}

function updateTotalTimer() {
    totalTimeRemaining = Math.max(0, Math.ceil((totalDeadlineMs - Date.now()) / 1000));
    const minutes = Math.floor(totalTimeRemaining / 60);
    const seconds = totalTimeRemaining % 60;
    document.getElementById('total-timer').textContent = 
        `${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
    
    if (totalTimeRemaining <= 0 && !testCompleted) {
        finishOnTimeUp();
    }
}

function updateQuestionTimer() {
    questionTimeRemaining = Math.max(0, Math.ceil((questionDeadlineMs - Date.now()) / 1000));
    document.getElementById('question-timer').textContent = questionTimeRemaining;
    
    // Update color based on remaining time
    const questionTimer = document.getElementById('question-timer');
    if (questionTimeRemaining <= 5) {
        questionTimer.className = 'badge badge-danger ml-2';
    } else if (questionTimeRemaining <= 10) {
        questionTimer.className = 'badge badge-warning ml-2';
    } else {
        questionTimer.className = 'badge badge-info ml-2';
    }
    
    if (questionTimeRemaining <= 0 && !isProcessing && !testCompleted) {
        autoSkipQuestion();
    }
}

function clearAllIntervals() {
    if (totalTimerInterval) clearInterval(totalTimerInterval);
    if (questionTimerInterval) clearInterval(questionTimerInterval);
    if (syncTimeInterval) clearInterval(syncTimeInterval);
    if (autoSkipCheckInterval) clearInterval(autoSkipCheckInterval);
}

function autoSkipQuestion() {
    if (isProcessing || testCompleted) return;
    
    isProcessing = true;
    disableAllButtons();
    
    console.log('Auto-skip question:', currentQuestion + 1);
    
    fetch('{{ route("test.skip") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('Network response was not ok: ' + response.status);
        }
        return response.json();
    })
    .then(data => {
        console.log('Auto-skip response:', data);
        
        if (data.completed) {
            handleTestCompletion(data);
        } else if (data.success) {
            handleNextQuestion(data);
        } else {
            throw new Error(data.error || 'Terjadi kesalahan tidak diketahui');
        }
    })
    .catch(error => {
        console.error('Error auto-skip:', error);
        resetButtons();
    })
    .finally(() => {
        isProcessing = false;
    });
}

function updateProgress() {
    const progress = ((currentQuestion + 1) / totalQuestions) * 100;
    const progressBar = document.getElementById('progress-bar');
    const progressText = document.getElementById('progress-text');
    
    progressBar.style.width = progress + '%';
    progressBar.setAttribute('aria-valuenow', progress);
    progressText.textContent = Math.round(progress) + '%';
    
    document.getElementById('current-number').textContent = currentQuestion + 1;
}

function submitTimeUpdate(time) {
    return fetch('{{ route("test.update-time") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({
            time_remaining: time
        })
    });
}

function submitAnswer(answer) {
    if (isProcessing || testCompleted) return;
    
    // Validasi answer
    if (answer < 2 || answer > 18) {
        Swal.fire('Peringatan', 'Jawaban harus antara 2 dan 18.', 'warning');
        document.getElementById('answer-input').focus();
        return;
    }
    
    isProcessing = true;
    disableAllButtons();
    
    console.log('Mengirim jawaban:', {
        question: currentQuestion + 1,
        answer: answer
    });
    
    fetch('{{ route("test.submit") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({
            answer: parseInt(answer)
        })
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('Network response was not ok: ' + response.status);
        }
        return response.json();
    })
    .then(data => {
        console.log('Response dari server:', data);
        
        if (data.completed) {
            handleTestCompletion(data);
        } else if (data.success) {
            handleNextQuestion(data);
            // TIDAK tampilkan notifikasi untuk setiap jawaban
        } else {
            throw new Error(data.error || 'Terjadi kesalahan tidak diketahui');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        resetButtons();
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'Terjadi kesalahan saat mengirim jawaban: ' + error.message,
            confirmButtonText: 'OK'
        });
    })
    .finally(() => {
        isProcessing = false;
    });
}

function skipQuestion() {
    if (isProcessing || testCompleted) return;
    
    isProcessing = true;
    disableAllButtons();
    
    console.log('Melewatkan soal:', currentQuestion + 1);
    
    fetch('{{ route("test.skip") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('Network response was not ok: ' + response.status);
        }
        return response.json();
    })
    .then(data => {
        console.log('Response skip dari server:', data);
        
        if (data.completed) {
            handleTestCompletion(data);
        } else if (data.success) {
            handleNextQuestion(data);
            // Tampilkan notifikasi hanya untuk skip manual
            Swal.fire({
                icon: 'info',
                title: 'Soal Dilewati',
                text: 'Soal telah dilewati dan dilanjutkan ke soal berikutnya.',
                timer: 1500,
                showConfirmButton: false
            });
        } else {
            throw new Error(data.error || 'Terjadi kesalahan tidak diketahui');
        }
    })
    .catch(error => {
        console.error('Error skip:', error);
        resetButtons();
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'Terjadi kesalahan saat melewati soal: ' + error.message,
            confirmButtonText: 'OK'
        });
    })
    .finally(() => {
        isProcessing = false;
    });
}

function completeTest() {
    if (isProcessing || testCompleted) return;
    
    Swal.fire({
        title: 'Selesaikan Tes?',
        html: `
            <p>Apakah Anda yakin ingin menyelesaikan tes sekarang?</p>
            <p><strong>Progress: ${Math.round(((currentQuestion + 1) / totalQuestions) * 100)}% (${currentQuestion + 1} dari ${totalQuestions} soal)</strong></p>
            <p class="text-warning"><i class="fas fa-exclamation-triangle"></i> Pastikan Anda sudah memeriksa semua jawaban.</p>
        `,
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Ya, Selesaikan & Simpan',
        cancelButtonText: 'Lanjutkan Tes',
        confirmButtonColor: '#28a745',
        cancelButtonColor: '#6c757d'
    }).then((result) => {
        if (result.isConfirmed) {
            processCompleteTest();
        }
    });
}

function processCompleteTest() {
    isProcessing = true;
    testCompleted = true;
    disableAllButtons();
    
    console.log('Menyelesaikan tes secara manual...');
    
    fetch('{{ route("test.complete") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('Network response was not ok: ' + response.status);
        }
        return response.json();
    })
    .then(data => {
        console.log('Complete test response:', data);
        
        if (data.success) {
            handleTestCompletion(data);
        } else {
            throw new Error(data.error || 'Terjadi kesalahan tidak diketahui');
        }
    })
    .catch(error => {
        console.error('Error complete test:', error);
        testCompleted = false;
        resetButtons();
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'Terjadi kesalahan saat menyelesaikan tes: ' + error.message,
            confirmButtonText: 'OK'
        });
    })
    .finally(() => {
        isProcessing = false;
    });
}

function handleTestCompletion(data) {
    testCompleted = true;
    clearAllIntervals();
    window.location.href = (data && data.status_url) ? data.status_url : KRAEPLIN_STATUS_URL;
}


function handleNextQuestion(data) {
    currentQuestion = data.next_position;
    questionTimeRemaining = QUESTION_TIME_LIMIT;
    questionDeadlineMs = Date.now() + (QUESTION_TIME_LIMIT * 1000);
    if (typeof data.time_remaining === 'number') {
        totalDeadlineMs = Math.min(totalDeadlineMs, Date.now() + (data.time_remaining * 1000));
    }
    updateProgress();
    
    // Reset form
    const answerInput = document.getElementById('answer-input');
    answerInput.value = '';
    answerInput.disabled = false;
    answerInput.focus();
    
    resetButtons();
    
    // Update question display dengan data REAL dari server
    if (data.next_question_data) {
        updateQuestionDisplayWithRealData(data.next_question_data);
    } else {
        // Fallback ke random jika data tidak ada
        updateQuestionDisplayWithRandom();
    }
}

function updateQuestionDisplayWithRealData(questionData) {
    const num1 = questionData.number1;
    const num2 = questionData.number2;
    document.getElementById('question-display').textContent = `${num1} + ${num2}`;
    
    // Debug log
    console.log('Updated question display with real data:', { num1, num2 });
}

function updateQuestionDisplayWithRandom() {
    // Hanya untuk fallback - seharusnya tidak terpakai
    const num1 = Math.floor(Math.random() * 9) + 1;
    const num2 = Math.floor(Math.random() * 9) + 1;
    document.getElementById('question-display').textContent = `${num1} + ${num2}`;
    
    console.warn('Using random question data - this should not happen!');
}


function disableAllButtons() {
    const submitBtn = document.getElementById('submit-btn');
    const skipBtn = document.getElementById('skip-btn');
    const completeBtn = document.getElementById('complete-btn');
    const answerInput = document.getElementById('answer-input');
    
    submitBtn.disabled = true;
    skipBtn.disabled = true;
    completeBtn.disabled = true;
    answerInput.disabled = true;
    
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memproses...';
}

function resetButtons() {
    const submitBtn = document.getElementById('submit-btn');
    const skipBtn = document.getElementById('skip-btn');
    const completeBtn = document.getElementById('complete-btn');
    
    if (!testCompleted) {
        submitBtn.disabled = false;
        skipBtn.disabled = false;
        completeBtn.disabled = false;
        
        submitBtn.innerHTML = '<i class="fas fa-arrow-right"></i> Jawab & Lanjut';
        skipBtn.innerHTML = '<i class="fas fa-forward"></i> Lewati';
        completeBtn.innerHTML = '<i class="fas fa-check-circle"></i> Selesai';
    }
}

function updateQuestionDisplay() {
    // Untuk sementara, generate angka acak
    // Di production, sebaiknya ambil dari data session yang di-update
    const num1 = Math.floor(Math.random() * 9) + 1;
    const num2 = Math.floor(Math.random() * 9) + 1;
    document.getElementById('question-display').textContent = `${num1} + ${num2}`;
}

function checkAutoSkipFromServer() {
    if (isProcessing || testCompleted) return;
    
    fetch('{{ route("test.check-auto-skip") }}')
    .then(response => {
        if (!response.ok) {
            throw new Error('HTTP ' + response.status);
        }
        return response.json();
    })
    .then(data => {
        if (data.completed) {
            handleTestCompletion(data);
            return;
        }
        if (typeof data.total_time_remaining === 'number') {
            totalDeadlineMs = Math.min(totalDeadlineMs, Date.now() + (data.total_time_remaining * 1000));
        }
        if (data.should_skip && !isProcessing && !testCompleted) {
            autoSkipQuestion();
        }
    })
    .catch(error => console.error('Error checking auto-skip:', error));
}

// Event Listeners
document.getElementById('answer-form').addEventListener('submit', function(e) {
    e.preventDefault();
    const answer = parseInt(document.getElementById('answer-input').value);
    
    if (answer >= 2 && answer <= 18) {
        submitAnswer(answer);
    } else {
        Swal.fire('Peringatan', 'Jawaban harus antara 2 dan 18.', 'warning');
        document.getElementById('answer-input').focus();
    }
});

document.getElementById('skip-btn').addEventListener('click', function() {
    if (isProcessing || testCompleted) return;
    
    Swal.fire({
        title: 'Lewati Soal?',
        text: 'Apakah Anda yakin ingin melewati soal ini?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Ya, Lewati',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            skipQuestion();
        }
    });
});

document.getElementById('complete-btn').addEventListener('click', function() {
    completeTest();
});

document.getElementById('answer-input').addEventListener('keydown', function(e) {
    if (e.key === 'Enter') {
        e.preventDefault();
        document.getElementById('answer-form').dispatchEvent(new Event('submit'));
    }
});

// Prevent leaving page during test dengan peringatan data tidak tersimpan
window.addEventListener('beforeunload', function (e) {
    if (totalTimeRemaining > 0 && !testCompleted) {
        e.preventDefault();
        e.returnValue = 'PERINGATAN: Tes masih berlangsung. Jika Anda meninggalkan halaman sekarang, progress tes mungkin akan hilang dan jawaban tidak tersimpan!';
        return e.returnValue;
    }
});

// Initialize
document.addEventListener('DOMContentLoaded', function() {
    // Update timers display
    updateTotalTimer();
    updateQuestionTimer();
    updateProgress();

    // Start timers
    totalTimerInterval = setInterval(updateTotalTimer, 1000);
    questionTimerInterval = setInterval(updateQuestionTimer, 1000);
    
    // Update server every 30 seconds for total time
    syncTimeInterval = setInterval(() => {
        if (totalTimeRemaining > 0 && !isProcessing && !testCompleted) {
            submitTimeUpdate(totalTimeRemaining);
        }
    }, 30000);
    
    // Check for auto-skip from server every second
    autoSkipCheckInterval = setInterval(checkAutoSkipFromServer, 1000);
    
    // Focus on input
    document.getElementById('answer-input').focus();
});
</script>
@endpush