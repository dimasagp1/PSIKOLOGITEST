@extends('layouts.app')

@section('title', 'Tes Kraepelin - Pengerjaan')
@section('test_shell', '1')

@section('content')
<div class="kraepelin-take">
    <header class="kt-topbar">
        <div class="kt-topbar-inner">
            <a href="{{ route('home') }}" class="kt-brand">
                <span class="kt-brand-name">PSIKOLOGITEST</span>
                <span class="kt-brand-sub">Penilaian Psikologi</span>
            </a>
            <nav class="kt-nav" aria-label="Navigasi peserta">
                <a href="{{ route('home') }}" class="kt-nav-link">Dashboard</a>
                <a href="{{ route('test.index') }}" class="kt-nav-link">Daftar Tes</a>
                <a href="{{ route('test.status') }}" class="kt-nav-link">Status Tes</a>
                <a href="{{ route('logout') }}" class="kt-nav-link" onclick="event.preventDefault(); document.getElementById('logout-kraepelin-form').submit();">Keluar</a>
                <form id="logout-kraepelin-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
            </nav>
        </div>
    </header>

    <main class="kt-main">
<div class="container-fluid">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <div class="card">
                <div class="card-header bg-warning">
                    <h3 class="card-title text-white">
                        <i class="fas fa-edit"></i> Tes Kraepelin - Sedang Berlangsung
                    </h3>
                    <div class="card-tools">
                        <span class="badge badge-danger" id="total-timer">12:00</span>
                        <span class="badge badge-info ml-2" id="question-timer">15</span>
                    </div>
                </div>
                <div class="card-body text-center">
                    <!-- Progress Bar -->
                    <div class="progress mb-4" style="height: 20px;">
                        <div id="progress-bar" class="progress-bar bg-success progress-bar-striped progress-bar-animated" 
                             role="progressbar" style="width: 0%" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100">
                            <span id="progress-text" class="font-weight-bold">0%</span>
                        </div>
                    </div>
                    
                    <!-- Soal Display -->
                    <div class="card bg-light mb-4">
                        <div class="card-body py-5">
                            <div class="display-4 font-weight-bold text-primary mb-3" id="question-display">
                                {{ $session->current_test_data[$session->current_position]['number1'] }} + 
                                {{ $session->current_test_data[$session->current_position]['number2'] }}
                            </div>
                            <small class="text-muted">Soal <span id="current-number">{{ $session->current_position + 1 }}</span> dari {{ count($session->current_test_data) }}</small>
                        </div>
                    </div>
                    
                    <!-- Form Jawaban -->
                    <form id="answer-form" class="mt-4">
                        @csrf
                        <div class="form-group">
                            <label for="answer-input" class="h5">Jawaban Anda:</label>
                            <input type="number" 
                                   class="form-control form-control-lg text-center mx-auto" 
                                   id="answer-input" 
                                   min="2" 
                                   max="18" 
                                   required 
                                   autofocus
                                   style="font-size: 2rem; height: 80px; width: 200px;"
                                   placeholder="?">
                            <small class="form-text text-muted mt-2">
                                Tekan <kbd>Enter</kbd> untuk submit jawaban
                            </small>
                        </div>
                        
                        <div class="btn-group mt-3" role="group">
                            <button type="submit" class="btn btn-primary btn-lg px-4" id="submit-btn">
                                <i class="fas fa-arrow-right"></i> Jawab & Lanjut
                            </button>
                            <button type="button" class="btn btn-secondary btn-lg px-4" id="skip-btn">
                                <i class="fas fa-forward"></i> Lewati
                            </button>
                            <button type="button" class="btn btn-success btn-lg px-4" id="complete-btn">
                                <i class="fas fa-check-circle"></i> Selesai
                            </button>
                        </div>
                    </form>

                    <!-- Info Penting -->
                    <div class="alert alert-info mt-4">
                        <h6><i class="fas fa-lightbulb"></i> Informasi Tes:</h6>
                        <ul class="mb-0">
                            <li>Setiap soal memiliki waktu <strong>15 detik</strong></li>
                            <li>Soal akan otomatis dilewati setelah 15 detik</li>
                            <li>Total waktu tes: <strong>12 menit</strong></li>
                            <li>Gunakan tombol "Lewati" untuk langsung ke soal berikutnya</li>
                            <li>Gunakan tombol "Selesai" untuk mengakhiri tes kapan saja</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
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
    body.test-shell .content-wrapper { background: var(--dash-surface); }

    .kraepelin-take {
        min-height: 100vh;
        background: var(--dash-surface);
        color: var(--dash-ink);
        font-family: 'Source Sans 3', system-ui, -apple-system, 'Segoe UI', sans-serif;
    }
    .kraepelin-take * { box-sizing: border-box; }
    .kraepelin-take a:focus-visible,
    .kraepelin-take button:focus-visible { outline: 2px solid var(--dash-accent-strong); outline-offset: 3px; }

    .kt-topbar { border-bottom: 1px solid var(--dash-line); background: var(--dash-raised); }
    .kt-topbar-inner {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
        min-height: 56px;
        max-width: var(--shell-max);
        margin: 0 auto;
        padding: 0 var(--shell-pad);
    }
    .kt-brand {
        display: flex;
        flex-direction: column;
        justify-content: center;
        min-height: 44px;
        color: var(--dash-ink);
        text-decoration: none;
    }
    .kt-brand-name { font-size: 14px; font-weight: 600; letter-spacing: .14em; }
    .kt-brand-sub { color: var(--dash-muted); font-size: 11px; letter-spacing: .02em; }
    .kt-nav { display: flex; align-items: center; gap: 4px; flex-wrap: wrap; }
    .kt-nav-link {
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
    .kt-nav-link:hover { background: var(--dash-accent-soft); color: var(--dash-accent-strong); }

    .kt-main { max-width: var(--shell-max); margin: 0 auto; padding: 20px var(--shell-pad) 32px; }
    .kt-main .container-fluid { padding: 0; }
    .kt-main .row { margin-left: 0; margin-right: 0; }
    .kt-main [class*="col-"] { padding-left: 0; padding-right: 0; }

    .kraepelin-take .card { border: 1px solid var(--dash-line); border-radius: 12px; overflow: hidden; }
    .kraepelin-take .card-header { border-bottom: none; }
    .kraepelin-take .card-header.bg-warning { background: var(--dash-accent) !important; }
    .kraepelin-take .card-header .card-title { font-weight: 600; }
    .kraepelin-take .card-body { background: var(--dash-raised); }
    .kraepelin-take .card.bg-light { background: var(--dash-surface) !important; border-color: var(--dash-line); }
    .kraepelin-take #question-display { color: var(--dash-accent-strong) !important; font-family: 'Source Sans 3', system-ui, sans-serif; }
    .kraepelin-take .text-primary { color: var(--dash-accent-strong) !important; }
    .kraepelin-take .text-muted { color: var(--dash-muted) !important; }
    .kraepelin-take .progress { background: var(--dash-line); border-radius: 99px; }
    .kraepelin-take .progress-bar.bg-success { background: var(--dash-accent) !important; }
    .kraepelin-take .btn-primary { background: var(--dash-accent); border-color: var(--dash-accent); }
    .kraepelin-take .btn-primary:hover { background: var(--dash-accent-hover); border-color: var(--dash-accent-hover); }
    .kraepelin-take .btn-success { background: var(--dash-accent-strong); border-color: var(--dash-accent-strong); }
    .kraepelin-take .btn-success:hover { background: var(--dash-accent); border-color: var(--dash-accent); }
    .kraepelin-take .btn-secondary { background: var(--dash-muted); border-color: var(--dash-muted); }
    .kraepelin-take .alert-info { background: var(--dash-accent-soft); border-color: var(--dash-accent-line); color: var(--dash-accent-strong); }
    .kraepelin-take .badge-info { background: var(--dash-accent); }
    .kraepelin-take #answer-input { border-color: var(--dash-accent-line); }
    .kraepelin-take #answer-input:focus {
        border-color: var(--dash-accent);
        box-shadow: 0 0 0 0.2rem rgba(31, 111, 107, .2);
        transform: scale(1.05);
        transition: all 0.2s ease;
    }
    .kraepelin-take #answer-input:focus-visible { outline: 2px solid var(--dash-accent-strong); outline-offset: 3px; }

    .progress-bar {
        transition: width 0.3s ease;
    }
    #question-display {
        text-shadow: 2px 2px 4px rgba(0,0,0,0.06);
    }
    #question-timer {
        font-size: 1.1em;
        padding: 8px 12px;
    }
    .btn-group .btn {
        margin: 0 2px;
    }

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
        border: 1px solid var(--dash-accent-line);
        border-top: 3px solid var(--dash-accent);
        border-radius: 12px;
        background: var(--dash-raised);
        text-align: center;
        box-shadow: 0 12px 28px rgba(36, 33, 30, 0.16);
    }
    .kt-timeout-spinner {
        width: 34px;
        height: 34px;
        margin: 0 auto 14px;
        border: 3px solid var(--dash-accent-soft);
        border-top-color: var(--dash-accent);
        border-radius: 50%;
        animation: kt-spin 0.8s linear infinite;
    }
    .kt-timeout-title { margin: 0; font-size: 17px; font-weight: 600; color: var(--dash-ink); }
    .kt-timeout-copy { margin: 6px 0 0; font-size: 13px; color: var(--dash-muted); line-height: 1.45; }
    @keyframes kt-spin { to { transform: rotate(360deg); } }

    @media (max-width: 600px) {
        .kt-topbar-inner { gap: 8px; min-height: 0; }
        .kt-brand { display: inline-flex; align-items: center; }
        .kt-nav { width: 100%; gap: 0; }
        .kt-nav-link { padding: 0 10px; }
        .kt-main { padding-top: 16px; }
        .kraepelin-take .btn-group { display: flex; flex-wrap: wrap; width: 100%; }
        .kraepelin-take .btn-group .btn { flex: 1 1 auto; margin: 4px 0; }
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