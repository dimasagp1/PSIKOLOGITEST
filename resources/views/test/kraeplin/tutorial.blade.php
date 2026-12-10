@extends('layouts.app')

@section('title', 'Tutorial Tes Kraepelin')
@section('brand_suffix', 'PSIKOLOGITEST')
@section('test_shell', '1')

@section('content')
@php
    $columnCount = (int) config('tests.kraeplin.column_count', 40);
    $digitsPerColumn = (int) config('tests.kraeplin.digits_per_column', 60);
    $secondsPerColumn = (int) config('tests.kraeplin.seconds_per_column', 30);
    $durationMinutes = (int) config('tests.kraeplin.duration_minutes', 20);
@endphp

<div class="p-shell">
    @include('test.partials.participant-topbar', ['logoutFormId' => 'logout-kraeplin-tutorial-form'])

    <main class="p-main ktut-main">
        <div class="ktut-header">
            <p class="ktut-kicker">PANDUAN &amp; LATIHAN SINGKAT</p>
            <h1>Sebelum Memulai Tes Kraepelin</h1>
            <p class="ktut-lead">
                Timer tes <strong>belum berjalan</strong>. Pahami aturan di bawah ini dan coba simulasi mini terlebih dahulu sampai Anda benar-benar siap.
            </p>
        </div>

        <div class="ktut-specs" aria-label="Spesifikasi Tes Kraepelin">
            <div class="ktut-spec-item">
                <span>Jumlah Kolom</span>
                <strong>{{ $columnCount }} Kolom</strong>
            </div>
            <div class="ktut-spec-item">
                <span>Isi per Kolom</span>
                <strong>{{ $digitsPerColumn }} Angka</strong>
            </div>
            <div class="ktut-spec-item">
                <span>Waktu per Kolom</span>
                <strong>{{ $secondsPerColumn }} Detik</strong>
            </div>
            <div class="ktut-spec-item">
                <span>Total Waktu</span>
                <strong>{{ $durationMinutes }} Menit</strong>
            </div>
        </div>

        <div class="ktut-grid">
            {{-- Panduan Langkah --}}
            <section class="ktut-card" aria-labelledby="ktut-rules-title">
                <h2 id="ktut-rules-title" class="ktut-card-title">
                    <i class="fas fa-book-open" aria-hidden="true"></i>
                    <span>Cara Mengerjakan</span>
                </h2>

                <ol class="ktut-steps">
                    <li>
                        <span class="ktut-step-badge">1</span>
                        <div>
                            <strong>Hitung dari Bawah ke Atas</strong>
                            <p>Mulailah selalu dari <strong>kotak paling bawah</strong> pada kolom aktif, jumlahkan dua angka berdekatan di sebelah kirinya, lalu lanjut naik ke atas.</p>
                        </div>
                    </li>
                    <li>
                        <span class="ktut-step-badge">2</span>
                        <div>
                            <strong>Cukup Ketik 1 Digit Satuan</strong>
                            <p>Jika hasil penjumlahan dua digit (&ge; 10), ketik angka belakangnya saja. Contoh: <code>8 + 7 = 15</code> &rarr; tekan <strong>5</strong>. Fokus otomatis naik tanpa perlu menekan Enter.</p>
                        </div>
                    </li>
                    <li>
                        <span class="ktut-step-badge">3</span>
                        <div>
                            <strong>Ikuti Aba-Aba Pindah Kolom</strong>
                            <p>Setiap <strong>{{ $secondsPerColumn }} detik</strong> sistem memberi aba-aba <strong>&ldquo;PINDAH!&rdquo;</strong> (tampilan, suara beep, &amp; getaran ringan) dan langsung memindahkan Anda ke kolom berikutnya dari paling bawah lagi.</p>
                        </div>
                    </li>
                    <li>
                        <span class="ktut-step-badge">4</span>
                        <div>
                            <strong>Jaga Ritme Tetap Stabil</strong>
                            <p>Anda <strong>tidak wajib</strong> menamatkan semua baris dalam satu kolom. Penilaian melihat kecepatan, ketelitian, dan kestabilan ritme kerja dari kolom awal hingga akhir.</p>
                        </div>
                    </li>
                </ol>

                <div class="ktut-cue-test">
                    <div>
                        <strong>Pengaturan Aba-Aba Suara</strong>
                        <p>Pastikan volume perangkat tidak terlalu pelan jika ingin mendengar aba-aba saat pindah kolom.</p>
                    </div>
                    <div class="ktut-cue-controls">
                        <button type="button" id="ktut-test-cue-btn" class="p-btn p-btn--quiet">
                            <i class="fas fa-volume-up" aria-hidden="true"></i>
                            <span>Tes Bunyi Aba-aba</span>
                        </button>
                        <label class="ktut-sound-toggle">
                            <input type="checkbox" id="ktut-sound-pref" checked>
                            <span>Aktifkan suara aba-aba saat tes</span>
                        </label>
                    </div>
                </div>
            </section>

            {{-- Simulasi Mini Interaktif --}}
            <section class="ktut-card ktut-sim-card" aria-labelledby="ktut-sim-title">
                <div class="ktut-sim-head">
                    <div>
                        <h2 id="ktut-sim-title" class="ktut-card-title" style="margin-bottom: 2px;">
                            <i class="fas fa-hand-pointer" aria-hidden="true"></i>
                            <span>Latihan Mini (Tanpa Timer)</span>
                        </h2>
                        <p class="ktut-sim-sub">Coba isi 4 penjumlahan dari bawah ke atas.</p>
                    </div>
                    <button type="button" id="ktut-reset-sim" class="ktut-mini-btn">Ulangi</button>
                </div>

                <div class="ktut-sim-feedback" id="ktut-sim-feedback" aria-live="polite">
                    Tekan digit satuan untuk baris paling bawah: <strong>6 + 7 = 13</strong> &rarr; ketik <strong>3</strong>
                </div>

                <div class="ktut-sim-body">
                    <div class="ktut-sim-board">
                        <div class="ktut-sim-col" aria-label="Kolom simulasi Kraepelin">
                            <div class="ktut-sim-col-head">Latihan K1 &uarr;</div>
                            <div class="ktut-sim-grid" id="ktut-sim-grid">
                                {{-- Rendered by JS --}}
                            </div>
                        </div>
                    </div>

                    <div class="ktut-sim-keypad" aria-label="Keypad simulasi">
                        @foreach([1, 2, 3, 4, 5, 6, 7, 8, 9] as $d)
                            <button type="button" class="ktut-key" data-sim-key="{{ $d }}">{{ $d }}</button>
                        @endforeach
                        <button type="button" class="ktut-key ktut-key--back" data-sim-key="backspace" aria-label="Hapus"><i class="fas fa-backspace" aria-hidden="true"></i></button>
                        <button type="button" class="ktut-key" data-sim-key="0">0</button>
                        <button type="button" class="ktut-key ktut-key--hint" id="ktut-cue-sim-btn" title="Lihat simulasi aba-aba pindah kolom">
                            <i class="fas fa-bell" aria-hidden="true"></i>
                        </button>
                    </div>
                </div>
            </section>
        </div>

        {{-- Start Confirmation Bar --}}
        <div class="ktut-footer-bar">
            <a href="{{ route('test.index') }}" class="p-btn p-btn--quiet">Kembali ke Daftar Tes</a>

            <form action="{{ route('test.start') }}" method="POST" id="ktut-start-form">
                @csrf
                <input type="hidden" name="assignment_id" value="{{ $assignment->id }}">
                <button type="submit" class="p-btn p-btn--primary ktut-start-btn" id="ktut-start-btn">
                    <i class="fas fa-play" aria-hidden="true"></i>
                    <span>Saya Siap &mdash; Mulai Tes Kraepelin</span>
                </button>
            </form>
        </div>
    </main>
</div>
@endsection

@push('styles')
@include('test.partials.participant-shell-styles')
<style>
    body.test-shell {
        background: var(--color-surface, #FBFAF8);
        color: var(--color-ink, #24211E);
        font-family: var(--font-body);
    }
    body.test-shell .wrapper {
        height: auto;
        min-height: 100vh;
        overflow: visible;
    }
    body.test-shell .content-wrapper {
        margin: 0 !important;
        height: auto !important;
        min-height: 100vh;
        overflow: visible !important;
        background: var(--color-surface, #FBFAF8);
    }
    body.test-shell .content { padding: 0; }
    body.test-shell .content > .container-fluid { padding: 0; }

    .ktut-main {
        max-width: 1100px;
        margin: 0 auto;
        padding: 18px 20px 32px;
    }
    .ktut-main * { box-sizing: border-box; }

    .ktut-header { margin-bottom: 14px; }

    .ktut-kicker {
        margin: 0 0 4px;
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 0.08em;
        color: var(--color-primary, #1F6F6B);
    }

    .ktut-header h1 {
        margin: 0 0 4px;
        font-family: var(--font-heading);
        font-size: clamp(1.3rem, 2.5vw, 1.65rem);
        font-weight: 700;
        color: var(--color-ink, #24211E);
    }

    .ktut-lead {
        margin: 0;
        font-size: 0.92rem;
        color: var(--color-muted, #57504A);
        max-width: 72ch;
        line-height: 1.5;
    }

    .ktut-specs {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 10px;
        margin-bottom: 14px;
    }

    .ktut-spec-item {
        background: var(--color-card, #FFFFFF);
        border: 1px solid var(--color-border, #E6E0D8);
        border-radius: var(--radius-control, 8px);
        padding: 10px 14px;
    }

    .ktut-spec-item span {
        display: block;
        font-size: 0.73rem;
        color: var(--color-muted, #57504A);
        margin-bottom: 2px;
    }

    .ktut-spec-item strong {
        font-family: var(--font-mono);
        font-size: 0.96rem;
        color: var(--color-ink, #24211E);
    }

    .ktut-grid {
        display: grid;
        grid-template-columns: minmax(0, 1.25fr) minmax(0, 1fr);
        gap: 16px;
        align-items: stretch;
    }

    .ktut-card {
        background: var(--color-card, #FFFFFF);
        border: 1px solid var(--color-border, #E6E0D8);
        border-radius: var(--radius-card, 12px);
        padding: 16px 18px;
        box-shadow: 0 4px 16px rgba(36, 33, 30, 0.04);
        display: flex;
        flex-direction: column;
    }

    .ktut-card-title {
        display: flex;
        align-items: center;
        gap: 8px;
        margin: 0 0 12px;
        font-family: var(--font-heading);
        font-size: 1.02rem;
        font-weight: 700;
        color: var(--color-ink, #24211E);
    }

    .ktut-card-title i {
        color: var(--color-primary, #1F6F6B);
    }

    .ktut-steps {
        list-style: none;
        margin: 0;
        padding: 0;
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .ktut-steps li {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        padding: 10px 12px;
        border-radius: var(--radius-control, 8px);
        background: var(--color-surface, #FBFAF8);
        border: 1px solid var(--color-border, #E6E0D8);
    }

    .ktut-step-badge {
        flex: 0 0 auto;
        width: 26px;
        height: 26px;
        border-radius: 7px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: var(--color-primary, #1F6F6B);
        color: #FFFFFF;
        font-family: var(--font-mono);
        font-size: 0.78rem;
        font-weight: 700;
        margin-top: 1px;
    }

    .ktut-steps li > div > strong {
        display: block;
        font-size: 0.88rem;
        color: var(--color-ink, #24211E);
        margin-bottom: 2px;
    }

    .ktut-steps p {
        margin: 0;
        font-size: 0.81rem;
        line-height: 1.48;
        color: var(--color-muted, #57504A);
    }

    .ktut-steps p strong {
        display: inline;
        color: var(--color-ink, #24211E);
    }

    .ktut-cue-test {
        margin-top: auto;
        padding: 12px 14px;
        border-radius: var(--radius-control, 8px);
        background: var(--color-primary-soft, #EAF4F2);
        border: 1px solid var(--color-primary-line, #BFDCD7);
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .ktut-cue-test strong {
        display: block;
        font-size: 0.84rem;
        color: var(--color-ink, #24211E);
    }

    .ktut-cue-test p {
        margin: 2px 0 0;
        font-size: 0.77rem;
        color: var(--color-muted, #57504A);
    }

    .ktut-cue-controls {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        flex-wrap: wrap;
    }

    .ktut-sound-toggle {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        margin: 0;
        font-size: 0.8rem;
        font-weight: 600;
        color: var(--color-ink, #24211E);
        cursor: pointer;
    }

    .ktut-sound-toggle input {
        width: 17px;
        height: 17px;
        accent-color: var(--color-primary, #1F6F6B);
    }

    /* Interactive Mini Simulation */
    .ktut-sim-head {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 10px;
    }

    .ktut-sim-sub {
        margin: 0;
        font-size: 0.8rem;
        color: var(--color-muted, #57504A);
    }

    .ktut-mini-btn {
        min-height: 32px;
        padding: 4px 12px;
        border-radius: 6px;
        border: 1px solid var(--color-border, #E6E0D8);
        background: var(--color-surface, #FBFAF8);
        font-size: 0.78rem;
        font-weight: 600;
        color: var(--color-muted, #57504A);
        cursor: pointer;
    }

    .ktut-sim-feedback {
        padding: 9px 12px;
        border-radius: var(--radius-control, 8px);
        background: #F1F5F9;
        border: 1px solid #CBD5E1;
        font-size: 0.8rem;
        color: var(--color-ink, #24211E);
        margin-bottom: 12px;
        line-height: 1.45;
    }

    .ktut-sim-feedback.is-good {
        background: #ECFDF5;
        border-color: #A7F3D0;
        color: #065F46;
    }

    .ktut-sim-feedback.is-warn {
        background: #FEF3C7;
        border-color: #FCD34D;
        color: #78350F;
    }

    .ktut-sim-body {
        flex: 1;
        display: grid;
        grid-template-columns: auto minmax(175px, 210px);
        gap: 16px;
        align-items: center;
        justify-content: center;
        padding: 16px 14px;
        border-radius: var(--radius-control, 8px);
        background: #F6F5F1;
        border: 1px solid var(--color-border, #E6E0D8);
    }

    .ktut-sim-board {
        display: flex;
        justify-content: center;
    }

    .ktut-sim-col {
        width: 128px;
        background: #FFFFFF;
        border: 2px solid var(--color-primary, #1F6F6B);
        border-radius: var(--radius-control, 8px);
        padding: 0 8px 12px;
    }

    .ktut-sim-col-head {
        margin: 0 -8px 10px;
        padding: 6px 8px;
        text-align: center;
        background: var(--color-primary, #1F6F6B);
        color: #FFFFFF;
        font-family: var(--font-mono);
        font-size: 0.74rem;
        font-weight: 700;
        border-radius: 6px 6px 0 0;
    }

    .ktut-sim-grid {
        display: grid;
        grid-template-columns: 34px 46px;
        grid-auto-rows: 17px;
        align-items: center;
        justify-items: center;
        justify-content: center;
        gap: 0 4px;
    }

    .ktut-sim-digit {
        grid-column: 1;
        width: 32px;
        height: 28px;
        border-radius: 6px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-family: var(--font-mono);
        font-size: 1.1rem;
        font-weight: 700;
        color: var(--color-ink, #24211E);
    }

    .ktut-sim-digit.is-pair {
        background: #DCFCE7;
        color: #14532D;
        box-shadow: inset 0 0 0 1.5px #1F6F6B;
    }

    .ktut-sim-box {
        grid-column: 2;
        width: 38px;
        height: 26px;
        border-radius: 6px;
        border: 1.5px dashed #CBD5E1;
        background: #F8FAFC;
        display: flex;
        align-items: center;
        justify-content: center;
        font-family: var(--font-mono);
        font-size: 0.95rem;
        font-weight: 700;
        color: #475569;
    }

    .ktut-sim-box.is-active {
        border: 2px solid #1F6F6B;
        background: #FFFFFF;
        box-shadow: 0 0 0 3px rgba(31, 111, 107, 0.2);
    }

    .ktut-sim-box.is-correct {
        border-style: solid;
        border-color: #10B981;
        background: #ECFDF5;
        color: #065F46;
    }

    .ktut-sim-keypad {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 7px;
        width: 100%;
    }

    .ktut-key {
        min-height: 44px;
        border-radius: var(--radius-control, 8px);
        border: 1px solid var(--color-border, #E6E0D8);
        background: #FFFFFF;
        font-family: var(--font-mono);
        font-size: 1.05rem;
        font-weight: 700;
        color: var(--color-ink, #24211E);
        cursor: pointer;
        touch-action: manipulation;
    }

    .ktut-key:active {
        background: var(--color-primary-soft, #EAF4F2);
        border-color: var(--color-primary, #1F6F6B);
    }

    .ktut-key--back {
        background: #FEF2F2;
        border-color: #FECACA;
        color: #B91C1C;
    }

    .ktut-key--hint {
        background: var(--color-primary-soft, #EAF4F2);
        border-color: var(--color-primary-line, #BFDCD7);
        color: var(--color-primary, #1F6F6B);
    }

    .ktut-footer-bar {
        margin-top: 16px;
        padding: 14px 18px;
        background: var(--color-card, #FFFFFF);
        border: 1px solid var(--color-border, #E6E0D8);
        border-radius: var(--radius-card, 12px);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
        box-shadow: 0 4px 16px rgba(36, 33, 30, 0.04);
    }

    .ktut-start-btn {
        min-height: 46px;
        padding: 10px 22px;
        font-size: 0.96rem;
        font-weight: 700;
    }

    @media (max-width: 900px) {
        .ktut-main { padding: 14px 12px 32px; }
        .ktut-specs {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
        .ktut-grid {
            grid-template-columns: 1fr;
        }
        .ktut-card {
            padding: 16px;
        }
        .ktut-cue-test {
            margin-top: 12px;
        }
    }

    @media (max-width: 520px) {
        .ktut-sim-body {
            grid-template-columns: 1fr;
            justify-items: center;
            padding: 12px;
        }
        .ktut-sim-keypad {
            max-width: 260px;
        }
        .ktut-footer-bar {
            flex-direction: column-reverse;
            align-items: stretch;
            padding: 14px;
        }
        .ktut-footer-bar form,
        .ktut-start-btn,
        .ktut-footer-bar .p-btn {
            width: 100%;
            justify-content: center;
        }
        .ktut-cue-controls {
            flex-direction: column;
            align-items: stretch;
        }
    }
</style>
@endpush

@push('scripts')
<script>
(function () {
    const DIGITS = [6, 7, 8, 5, 9];
    const PAIRS = DIGITS.length - 1;
    let activePair = 0;
    let simAnswers = {};
    let audioCtx = null;

    const simGrid = document.getElementById('ktut-sim-grid');
    const feedbackEl = document.getElementById('ktut-sim-feedback');
    const soundPref = document.getElementById('ktut-sound-pref');

    try {
        const saved = localStorage.getItem('kt_cue_sound');
        if (saved !== null && soundPref) {
            soundPref.checked = saved === '1';
        }
    } catch (e) {}

    if (soundPref) {
        soundPref.addEventListener('change', function () {
            try { localStorage.setItem('kt_cue_sound', soundPref.checked ? '1' : '0'); } catch (e) {}
        });
    }

    function playMoveCue() {
        try {
            const Ctx = window.AudioContext || window.webkitAudioContext;
            if (!Ctx) return;
            if (!audioCtx) audioCtx = new Ctx();
            if (audioCtx.state === 'suspended') audioCtx.resume();

            const now = audioCtx.currentTime;
            [880, 1175].forEach((freq, idx) => {
                const osc = audioCtx.createOscillator();
                const gain = audioCtx.createGain();
                osc.type = 'sine';
                osc.frequency.setValueAtTime(freq, now + idx * 0.11);
                gain.gain.setValueAtTime(0.001, now + idx * 0.11);
                gain.gain.exponentialRampToValueAtTime(0.18, now + idx * 0.11 + 0.015);
                gain.gain.exponentialRampToValueAtTime(0.001, now + idx * 0.11 + 0.11);
                osc.connect(gain);
                gain.connect(audioCtx.destination);
                osc.start(now + idx * 0.11);
                osc.stop(now + idx * 0.11 + 0.12);
            });
            if (navigator.vibrate) navigator.vibrate([80, 40, 80]);
        } catch (e) {}
    }

    function renderSim() {
        if (!simGrid) return;
        simGrid.innerHTML = '';

        for (let d = DIGITS.length - 1; d >= 0; d--) {
            const el = document.createElement('div');
            el.className = 'ktut-sim-digit' + (activePair < PAIRS && (d === activePair || d === activePair + 1) ? ' is-pair' : '');
            el.style.gridRow = String(2 * (DIGITS.length - 1 - d) + 1) + ' / span 2';
            el.textContent = String(DIGITS[d]);
            simGrid.appendChild(el);
        }

        for (let p = PAIRS - 1; p >= 0; p--) {
            const box = document.createElement('div');
            box.className = 'ktut-sim-box';
            box.style.gridRow = String(2 * (PAIRS - 1 - p) + 2) + ' / span 2';
            const hasVal = Object.prototype.hasOwnProperty.call(simAnswers, p);
            if (hasVal) {
                box.textContent = String(simAnswers[p]);
                box.classList.add('is-correct');
            }
            if (p === activePair) {
                box.classList.add('is-active');
            }
            simGrid.appendChild(box);
        }
    }

    function handleSimDigit(val) {
        if (activePair >= PAIRS) return;
        const a = DIGITS[activePair];
        const b = DIGITS[activePair + 1];
        const expected = (a + b) % 10;

        if (val !== expected) {
            feedbackEl.className = 'ktut-sim-feedback is-warn';
            feedbackEl.innerHTML = 'Belum tepat: <strong>' + a + ' + ' + b + ' = ' + (a + b) + '</strong> &rarr; ketik digit satuannya saja yaitu <strong>' + expected + '</strong>.';
            return;
        }

        simAnswers[activePair] = val;
        activePair += 1;
        renderSim();

        if (activePair >= PAIRS) {
            feedbackEl.className = 'ktut-sim-feedback is-good';
            feedbackEl.innerHTML = '<i class="fas fa-check-circle"></i> Bagus! Begitulah cara kerjanya. Jika sudah siap, tekan <strong>Saya Siap &mdash; Mulai Tes Kraepelin</strong> di bawah.';
        } else {
            const na = DIGITS[activePair];
            const nb = DIGITS[activePair + 1];
            feedbackEl.className = 'ktut-sim-feedback is-good';
            feedbackEl.innerHTML = 'Benar! Naik ke atas: sekarang hitung <strong>' + na + ' + ' + nb + '</strong> (ketik <strong>' + ((na + nb) % 10) + '</strong>).';
        }
    }

    document.querySelectorAll('[data-sim-key]').forEach(btn => {
        btn.addEventListener('click', function () {
            const key = btn.dataset.simKey;
            if (key === 'backspace') {
                if (activePair > 0) {
                    activePair -= 1;
                    delete simAnswers[activePair];
                    renderSim();
                }
            } else if (/^[0-9]$/.test(key)) {
                handleSimDigit(parseInt(key, 10));
            }
        });
    });

    document.addEventListener('keydown', function (e) {
        if (/^[0-9]$/.test(e.key)) {
            e.preventDefault();
            handleSimDigit(parseInt(e.key, 10));
        } else if (e.key === 'Backspace' && activePair > 0) {
            e.preventDefault();
            activePair -= 1;
            delete simAnswers[activePair];
            renderSim();
        }
    });

    document.getElementById('ktut-reset-sim')?.addEventListener('click', function () {
        activePair = 0;
        simAnswers = {};
        feedbackEl.className = 'ktut-sim-feedback';
        feedbackEl.innerHTML = 'Tekan digit satuan untuk baris paling bawah: <strong>6 + 7 = 13</strong> &rarr; ketik <strong>3</strong>';
        renderSim();
    });

    document.getElementById('ktut-test-cue-btn')?.addEventListener('click', playMoveCue);
    document.getElementById('ktut-cue-sim-btn')?.addEventListener('click', function () {
        playMoveCue();
        feedbackEl.className = 'ktut-sim-feedback is-good';
        feedbackEl.innerHTML = '<strong>PINDAH KOLOM!</strong> Ini contoh bunyi &amp; getaran aba-aba saat kolom berganti tiap {{ $secondsPerColumn }} detik.';
    });

    document.getElementById('ktut-start-form')?.addEventListener('submit', function () {
        try {
            if (soundPref) localStorage.setItem('kt_cue_sound', soundPref.checked ? '1' : '0');
        } catch (e) {}
    });

    renderSim();
})();
</script>
@endpush
