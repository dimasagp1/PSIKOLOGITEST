@extends('layouts.app')

@section('title', 'Tes Kraepelin - Pengerjaan')
@section('test_shell', '1')

@section('content')
@php
    $isColumnFormat = $session->isColumnFormat();
    $testData = $session->current_test_data ?? [];
    $columnCount = $isColumnFormat ? (int) ($testData['column_count'] ?? 40) : 1;
    $pairsPerColumn = $isColumnFormat ? (int) ($testData['pairs_per_column'] ?? 59) : 50;
    $secondsPerColumn = $isColumnFormat ? (int) ($testData['seconds_per_column'] ?? 30) : 15;
    $currentColIndex = (int) ($session->current_position ?? 0);
    $answeredCount = $session->answeredCount();
    $colRemaining = (int) $session->getRemainingTimeForCurrentQuestion();
    $statusRedirectUrl = $session->test_assignment_id
        ? route('test.kraeplin.result', $session->test_assignment_id)
        : route('test.status');

    // Sanitize payload for client JS (never pass correct_unit to the browser)
    $clientColumns = [];
    if ($isColumnFormat) {
        foreach (($testData['columns'] ?? []) as $col) {
            $colAnswers = [];
            foreach (($col['items'] ?? []) as $item) {
                if (isset($item['user_answer']) && $item['user_answer'] !== null && $item['user_answer'] !== '') {
                    $colAnswers[(int) $item['row']] = (int) $item['user_answer'];
                }
            }
            $clientColumns[] = [
                'index' => (int) ($col['index'] ?? 0),
                'digits' => array_map('intval', $col['digits'] ?? []),
                'answers' => (object) $colAnswers,
            ];
        }
    }
@endphp

<div class="kt-page">
    <div class="kt-shell">
        {{-- Sticky Topbar --}}
        <header class="kt-topbar" aria-label="Status Pengerjaan Tes Kraepelin">
            <div class="kt-brand-block">
                <div class="kt-title-row">
                    <h1>Tes Kraepelin</h1>
                    <span class="kt-mode-pill">
                        @if($isColumnFormat)
                            Kolom <span id="col-badge-current">{{ min($columnCount, $currentColIndex + 1) }}</span>/<span id="col-badge-total">{{ $columnCount }}</span>
                        @else
                            Soal <span id="legacy-badge-current">{{ min(50, $currentColIndex + 1) }}</span>/50
                        @endif
                    </span>
                </div>
                <p class="kt-subtitle">
                    @if($isColumnFormat)
                        Kerjakan dari <strong>bawah ke atas</strong> &middot; ketik <strong>1 digit satuan</strong> hasil penjumlahan
                    @else
                        Penjumlahan dua angka cepat &middot; 15 detik per soal
                    @endif
                </p>
            </div>

            <div class="kt-topbar-right">
                <div class="kt-timer-group" role="timer" aria-live="off">
                    <div class="kt-timer-chip" title="Sisa waktu keseluruhan tes">
                        <span class="kt-timer-label">Total</span>
                        <span class="kt-timer-val" id="total-timer">{{ sprintf('%02d:%02d', intdiv((int) $remainingTotalSeconds, 60), (int) $remainingTotalSeconds % 60) }}</span>
                    </div>
                    <div class="kt-timer-chip kt-timer-chip--col" id="col-timer-chip" title="Sisa waktu kolom aktif">
                        <span class="kt-timer-label">{{ $isColumnFormat ? 'Kolom' : 'Soal' }}</span>
                        <span class="kt-timer-val" id="column-timer">{{ $colRemaining }}s</span>
                    </div>
                </div>

                <button type="button" id="complete-btn" class="kt-finish-btn">
                    <i class="fas fa-flag-checkered" aria-hidden="true"></i>
                    <span>Selesai Tes</span>
                </button>
            </div>
        </header>

        @if($isColumnFormat)
            <div class="kt-layout">
                {{-- Primary Kraepelin Column Sheet --}}
                <main class="kt-sheet-card" aria-label="Lembar Kerja Kolom Kraepelin">
                    <div class="kt-sheet-head">
                        <div class="kt-sheet-meta">
                            <span class="kt-chip-dir">
                                <i class="fas fa-arrow-up" aria-hidden="true"></i>
                                <span>Bawah &rarr; Atas</span>
                            </span>
                            <span class="kt-answered-pill">
                                <strong id="answered-total-badge">{{ $answeredCount }}</strong> terisi
                            </span>
                            <span class="kt-col-row-pill" id="active-row-indicator">
                                Baris <strong>1</strong>/{{ $pairsPerColumn }}
                            </span>
                        </div>

                        <div class="kt-sheet-actions">
                            <button type="button" id="mobile-rules-btn" class="kt-btn-ghost kt-mobile-only" title="Panduan cara mengerjakan">
                                <i class="fas fa-question-circle" aria-hidden="true"></i>
                                <span>Panduan</span>
                            </button>
                            <button type="button" id="toggle-sound-btn" class="kt-btn-ghost is-active" title="Aktifkan atau matikan suara aba-aba pindah kolom">
                                <i class="fas fa-volume-up" aria-hidden="true"></i>
                                <span id="toggle-sound-label">Aba-aba</span>
                            </button>
                            <button type="button" id="toggle-keypad-btn" class="kt-btn-ghost" title="Tampilkan atau sembunyikan keypad angka layar">
                                <i class="fas fa-keyboard" aria-hidden="true"></i>
                                <span id="toggle-keypad-label">Keypad</span>
                            </button>
                        </div>
                    </div>

                    {{-- Column progress strip --}}
                    <div class="kt-col-progress-wrap" aria-hidden="true">
                        <div class="kt-col-progress-bar" id="col-progress-bar" style="width: {{ (($currentColIndex + 1) / max(1, $columnCount)) * 100 }}%"></div>
                    </div>

                    {{-- Viewport wrapper so banners float cleanly over columns without shifting numbers --}}
                    <div class="kt-viewport-wrap">
                        <div class="kt-switch-banner" id="kt-switch-banner" role="status" aria-live="polite" hidden>
                            <i class="fas fa-arrow-right" aria-hidden="true"></i>
                            <span id="kt-switch-text">Pindah ke Kolom 2 &mdash; Mulai dari bawah!</span>
                        </div>

                        <div class="kt-cue-toast" id="kt-cue-toast" aria-hidden="true" hidden>
                            <i class="fas fa-bell" aria-hidden="true"></i>
                            <span id="kt-cue-toast-text">PINDAH KOLOM!</span>
                        </div>

                        {{-- Scrollable Window of Nearby Columns --}}
                        <div class="kt-sheet-viewport" id="kt-sheet-viewport" tabindex="0" aria-label="Area pengerjaan kolom Kraepelin, ketik angka 0 sampai 9">
                            <div class="kt-columns-track" id="kt-columns-track">
                                {{-- Rendered synchronously by JS --}}
                            </div>
                        </div>
                    </div>

                    {{-- Footer Hint + On-Screen Numeric Keypad (auto-shown on mobile/tablet, toggleable on desktop) --}}
                    <div class="kt-sheet-foot">
                        <p class="kt-kb-hint">
                            <i class="fas fa-lightbulb" aria-hidden="true"></i>
                            <span>Contoh: <strong>8 + 7 = 15</strong> &rarr; cukup tekan <strong>5</strong>. Otomatis naik ke baris berikutnya. Tekan <strong>Backspace</strong> untuk koreksi.</span>
                        </p>
                    </div>

                    <div class="kt-keypad" id="kt-keypad" aria-label="Keypad Angka Kraepelin">
                        <div class="kt-keypad-grid">
                            @foreach([1, 2, 3, 4, 5, 6, 7, 8, 9] as $digitKey)
                                <button type="button" class="kt-key-btn" data-key="{{ $digitKey }}">{{ $digitKey }}</button>
                            @endforeach
                            <button type="button" class="kt-key-btn kt-key-btn--action" data-key="backspace" aria-label="Hapus jawaban baris sebelumnya">
                                <i class="fas fa-backspace" aria-hidden="true"></i>
                            </button>
                            <button type="button" class="kt-key-btn" data-key="0">0</button>
                            <button type="button" class="kt-key-btn kt-key-btn--info" id="scroll-active-btn" title="Pusatkan baris aktif">
                                <i class="fas fa-crosshairs" aria-hidden="true"></i>
                            </button>
                        </div>
                    </div>
                </main>

                {{-- Concise Rules Sidebar (Modal on Mobile) --}}
                <aside class="kt-side-card" id="kt-side-card" aria-label="Panduan Pengerjaan">
                    <div class="kt-side-head">
                        <div>
                            <p class="kt-side-kicker">PANDUAN KRAEPELIN</p>
                            <h2>Cara Pengerjaan</h2>
                        </div>
                        <button type="button" id="close-rules-btn" class="kt-btn-ghost kt-mobile-only" aria-label="Tutup panduan">
                            <i class="fas fa-times" aria-hidden="true"></i>
                        </button>
                    </div>

                    <ol class="kt-rules-list">
                        <li>
                            <span class="kt-rule-num">01</span>
                            <div>
                                <strong>Jumlahkan Bawah ke Atas</strong>
                                <p>Mulai dari kotak paling bawah pada kolom aktif, jumlahkan dua angka di sebelah kiri lalu naik ke atas.</p>
                            </div>
                        </li>
                        <li>
                            <span class="kt-rule-num">02</span>
                            <div>
                                <strong>Tulis Digit Satuan Saja</strong>
                                <p>Jika hasil penjumlahan &ge; 10 (misal <code>14</code>), ketik digit belakangnya saja (<code>4</code>). Tanpa menekan Enter.</p>
                            </div>
                        </li>
                        <li>
                            <span class="kt-rule-num">03</span>
                            <div>
                                <strong>Pindah Kolom Tiap {{ $secondsPerColumn }} Detik</strong>
                                <p>Setiap {{ $secondsPerColumn }} detik sistem otomatis berpindah ke kolom kanan berikutnya dan kembali dimulai dari paling bawah.</p>
                            </div>
                        </li>
                        <li>
                            <span class="kt-rule-num">04</span>
                            <div>
                                <strong>Fokus &amp; Konsisten</strong>
                                <p>Jaga kecepatan dan ketelitian di seluruh {{ $columnCount }} kolom ({{ (int) config('tests.kraeplin.duration_minutes', 20) }} menit total).</p>
                            </div>
                        </li>
                    </ol>

                    <div class="kt-sync-status" id="kt-sync-status">
                        <span class="kt-sync-dot" aria-hidden="true"></span>
                        <span id="kt-sync-text">Tersinkronisasi dengan server</span>
                    </div>
                </aside>
            </div>
        @else
            {{-- Legacy 50-Question Fallback (strictly backwards compatible for older in-progress sessions) --}}
            <div class="kt-layout">
                <main class="kt-sheet-card" aria-label="Soal Kraepelin">
                    @php
                        $question = $session->getNextQuestion();
                        $qIndex = (int) ($question['index'] ?? 0);
                    @endphp
                    <div class="kt-legacy-box">
                        <p class="kt-legacy-kicker">SOAL {{ $qIndex + 1 }} DARI 50</p>
                        <div class="kt-legacy-eq" aria-live="polite">
                            <span id="legacy-num1">{{ $question['number1'] ?? 0 }}</span>
                            <span class="kt-legacy-op">+</span>
                            <span id="legacy-num2">{{ $question['number2'] ?? 0 }}</span>
                            <span class="kt-legacy-op">=</span>
                            <span class="kt-legacy-q">?</span>
                        </div>
                        <form id="legacy-answer-form" class="kt-legacy-form">
                            <input type="number" id="legacy-answer-input" min="2" max="18" inputmode="numeric" autocomplete="off" autofocus required placeholder="Hasil">
                            <button type="submit" class="kt-finish-btn kt-legacy-submit">Kirim &amp; Lanjut</button>
                        </form>
                        <button type="button" id="legacy-skip-btn" class="kt-btn-ghost" style="margin-top: 10px;">Lewati Soal</button>
                    </div>
                </main>
                <aside class="kt-side-card">
                    <div class="kt-side-head">
                        <p class="kt-side-kicker">SESI LAMA</p>
                        <h2>Mode 50 Soal</h2>
                    </div>
                    <p style="font-size: 0.875rem; color: var(--color-muted, #57504A); line-height: 1.55;">
                        Sesi ini dimulai sebelum pembaruan format kolom, sehingga tetap diselesaikan dalam mode 50 soal agar progres Anda tidak hilang.
                    </p>
                </aside>
            </div>
        @endif
    </div>
</div>

{{-- Timeout Overlay --}}
<div id="ktTimeoutOverlay" class="kt-timeout-overlay" role="dialog" aria-modal="true" aria-labelledby="ktTimeoutTitle">
    <div class="kt-timeout-card">
        <div class="kt-timeout-icon"><i class="fas fa-hourglass-end" aria-hidden="true"></i></div>
        <h3 id="ktTimeoutTitle">Waktu Tes Kraepelin Selesai</h3>
        <p id="ktTimeoutMsg">Seluruh kolom dan jawaban Anda telah disimpan. Mengarahkan ke halaman ringkasan...</p>
    </div>
</div>
@endsection

@push('styles')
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

    .kt-page {
        padding: 14px 0 28px;
        min-height: 100vh;
    }

    .kt-shell {
        max-width: 1180px;
        margin: 0 auto;
        padding: 0 clamp(10px, 2vw, 24px);
    }
    .kt-shell * { box-sizing: border-box; }

    .kt-topbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px 16px;
        flex-wrap: wrap;
        background: var(--color-card, #FFFFFF);
        border: 1px solid var(--color-border, #E6E0D8);
        border-radius: var(--radius-card, 12px);
        padding: 12px 18px;
        margin-bottom: 14px;
        box-shadow: 0 4px 14px rgba(36, 33, 30, 0.04);
    }

    .kt-brand-block {
        min-width: 0;
    }

    .kt-title-row {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    .kt-title-row h1 {
        font-family: var(--font-heading);
        font-size: 1.12rem;
        font-weight: 700;
        color: var(--color-ink, #24211E);
        margin: 0;
    }

    .kt-mode-pill {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 3px 10px;
        border-radius: 999px;
        font-family: var(--font-mono);
        font-size: 0.78rem;
        font-weight: 600;
        font-variant-numeric: tabular-nums;
        background: var(--color-primary-soft, #EAF4F2);
        color: var(--color-primary, #1F6F6B);
        border: 1px solid var(--color-primary-line, #BFDCD7);
    }

    .kt-subtitle {
        margin: 4px 0 0;
        font-size: 0.82rem;
        color: var(--color-muted, #57504A);
    }

    .kt-topbar-right {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    .kt-timer-group {
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .kt-timer-chip {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 7px 12px;
        border-radius: var(--radius-control, 8px);
        background: var(--color-surface, #FBFAF8);
        border: 1px solid var(--color-border, #E6E0D8);
        font-variant-numeric: tabular-nums;
    }

    .kt-timer-label {
        font-size: 0.72rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: var(--color-muted, #57504A);
    }

    .kt-timer-val {
        font-family: var(--font-mono);
        font-size: 0.96rem;
        font-weight: 700;
        color: var(--color-ink, #24211E);
        min-width: 3ch;
        text-align: right;
    }

    .kt-timer-chip--col {
        background: var(--color-primary-soft, #EAF4F2);
        border-color: var(--color-primary-line, #BFDCD7);
    }

    .kt-timer-chip--col .kt-timer-val {
        color: var(--color-primary, #1F6F6B);
    }

    .kt-timer-chip--warn {
        background: #FEF3C7;
        border-color: #FCD34D;
    }

    .kt-timer-chip--warn .kt-timer-val {
        color: #B45309;
    }

    .kt-timer-chip--danger {
        background: #FEE2E2;
        border-color: #FCA5A5;
    }

    .kt-timer-chip--danger .kt-timer-val {
        color: #B91C1C;
    }

    .kt-finish-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        min-height: 38px;
        padding: 7px 14px;
        border-radius: var(--radius-control, 8px);
        border: 1px solid var(--color-border, #E6E0D8);
        background: var(--color-card, #FFFFFF);
        color: var(--color-ink, #24211E);
        font-weight: 600;
        font-size: 0.84rem;
        cursor: pointer;
        transition: background-color 140ms ease, border-color 140ms ease, color 140ms ease;
    }

    .kt-finish-btn:hover {
        background: #FEE2E2;
        border-color: #FCA5A5;
        color: #991B1B;
    }

    .kt-finish-btn:focus-visible,
    .kt-btn-ghost:focus-visible,
    .kt-key-btn:focus-visible,
    .kt-sheet-viewport:focus-visible {
        outline: 2px solid var(--color-primary, #1F6F6B);
        outline-offset: 2px;
    }

    /* Main 2-column workspace */
    .kt-layout {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 290px;
        gap: 16px;
        align-items: start;
    }

    .kt-sheet-card {
        position: relative;
        background: var(--color-card, #FFFFFF);
        border: 1px solid var(--color-border, #E6E0D8);
        border-radius: var(--radius-card, 12px);
        box-shadow: 0 4px 16px rgba(36, 33, 30, 0.05);
        overflow: hidden;
    }

    .kt-mobile-only {
        display: none !important;
    }

    .kt-sheet-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        flex-wrap: wrap;
        padding: 10px 16px;
        border-bottom: 1px solid var(--color-border, #E6E0D8);
        background: var(--color-surface, #FBFAF8);
    }

    .kt-sheet-meta {
        display: flex;
        align-items: center;
        gap: 6px;
        flex-wrap: wrap;
    }

    .kt-chip-dir {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 4px 10px;
        border-radius: 999px;
        background: var(--color-primary, #1F6F6B);
        color: #FFFFFF;
        font-size: 0.74rem;
        font-weight: 600;
    }

    .kt-answered-pill,
    .kt-col-row-pill {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 4px 10px;
        border-radius: 999px;
        background: var(--color-card, #FFFFFF);
        border: 1px solid var(--color-border, #E6E0D8);
        font-size: 0.76rem;
        color: var(--color-muted, #57504A);
        font-variant-numeric: tabular-nums;
    }

    .kt-answered-pill strong,
    .kt-col-row-pill strong {
        color: var(--color-ink, #24211E);
        font-family: var(--font-mono);
    }

    .kt-btn-ghost {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        min-height: 34px;
        padding: 5px 11px;
        border-radius: var(--radius-control, 8px);
        border: 1px solid var(--color-border, #E6E0D8);
        background: var(--color-card, #FFFFFF);
        color: var(--color-muted, #57504A);
        font-size: 0.78rem;
        font-weight: 600;
        cursor: pointer;
    }

    .kt-btn-ghost:hover,
    .kt-btn-ghost.is-active {
        border-color: var(--color-primary, #1F6F6B);
        color: var(--color-primary, #1F6F6B);
        background: var(--color-primary-soft, #EAF4F2);
    }

    .kt-col-progress-wrap {
        width: 100%;
        height: 4px;
        background: var(--color-border, #E6E0D8);
    }

    .kt-col-progress-bar {
        height: 100%;
        background: var(--color-primary, #1F6F6B);
        transition: width 260ms ease;
    }

    .kt-viewport-wrap {
        position: relative;
        width: 100%;
    }

    .kt-switch-banner {
        position: absolute;
        left: 0;
        right: 0;
        top: 0;
        z-index: 11;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 7px 12px;
        background: #ECFDF5;
        border-bottom: 1px solid #A7F3D0;
        color: #065F46;
        font-size: 0.82rem;
        font-weight: 600;
        pointer-events: none;
    }

    .kt-switch-banner[hidden] {
        display: none;
    }

    .kt-switch-banner.is-prewarn {
        background: #FEF3C7;
        border-bottom-color: #FCD34D;
        color: #92400E;
    }

    .kt-sheet-actions {
        display: flex;
        align-items: center;
        gap: 6px;
        flex-wrap: wrap;
    }

    .kt-cue-toast {
        position: absolute;
        top: 34px;
        left: 50%;
        transform: translateX(-50%);
        z-index: 12;
        width: max-content;
        max-width: 92%;
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 8px 15px;
        border-radius: 999px;
        background: #124F4B;
        color: #FFFFFF;
        font-family: var(--font-heading);
        font-size: 0.82rem;
        font-weight: 700;
        box-shadow: 0 10px 26px rgba(18, 79, 75, 0.34);
        pointer-events: none;
    }

    .kt-cue-toast[hidden] {
        display: none;
    }

    /* Scrollable Columns Sheet */
    .kt-sheet-viewport {
        height: 430px;
        overflow-y: auto;
        overflow-x: hidden;
        padding: 16px 14px 22px;
        background: #F6F5F1;
        scroll-behavior: auto;
        user-select: none;
    }

    .kt-columns-track {
        display: flex;
        align-items: flex-start;
        justify-content: center;
        gap: 12px;
        min-height: 100%;
    }

    .kt-col-card {
        flex: 0 0 auto;
        width: 112px;
        background: var(--color-card, #FFFFFF);
        border: 1px solid var(--color-border, #E6E0D8);
        border-radius: var(--radius-control, 8px);
        padding: 0 8px 12px;
        transition: opacity 160ms ease, border-color 160ms ease, box-shadow 160ms ease;
    }

    .kt-col-card--past {
        opacity: 0.62;
        background: #F9F8F5;
    }

    .kt-col-card--future {
        opacity: 0.36;
        background: #F3F2EE;
    }

    .kt-col-card--future .kt-digit {
        filter: blur(2.6px);
    }

    .kt-col-card--active {
        width: 126px;
        border: 2px solid var(--color-primary, #1F6F6B);
        box-shadow: 0 8px 24px rgba(31, 111, 107, 0.14);
        background: #FFFFFF;
    }

    .kt-col-card--flash {
        box-shadow: 0 0 0 4px rgba(31, 111, 107, 0.25);
    }

    .kt-col-header {
        position: sticky;
        top: -16px;
        z-index: 4;
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 7px 6px;
        margin: 0 -8px 8px;
        background: var(--color-surface, #FBFAF8);
        border-bottom: 1px solid var(--color-border, #E6E0D8);
        border-radius: 6px 6px 0 0;
        font-family: var(--font-mono);
        font-size: 0.74rem;
        font-weight: 700;
        color: var(--color-muted, #57504A);
    }

    .kt-col-card--active .kt-col-header {
        background: var(--color-primary, #1F6F6B);
        color: #FFFFFF;
        border-bottom-color: var(--color-primary, #1F6F6B);
    }

    .kt-col-state {
        font-size: 0.68rem;
        font-family: var(--font-body);
        font-weight: 600;
    }

    /* Staggered vertical Kraepelin grid */
    .kt-col-grid {
        display: grid;
        grid-template-columns: 36px 48px;
        grid-auto-rows: 17px;
        align-items: center;
        justify-items: center;
        justify-content: center;
        gap: 0 4px;
    }

    .kt-digit {
        grid-column: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 34px;
        height: 30px;
        border-radius: 7px;
        font-family: var(--font-mono);
        font-size: 1.15rem;
        font-weight: 700;
        color: var(--color-ink, #24211E);
        font-variant-numeric: tabular-nums;
        transition: background-color 90ms ease, color 90ms ease;
    }

    .kt-digit--pair {
        background: #DCFCE7;
        color: #14532D;
        box-shadow: inset 0 0 0 1.5px #1F6F6B;
    }

    .kt-answer-box {
        grid-column: 2;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        height: 28px;
        border-radius: 7px;
        border: 1.5px dashed #CBD5E1;
        background: #F8FAFC;
        font-family: var(--font-mono);
        font-size: 0.98rem;
        font-weight: 700;
        color: #64748B;
        font-variant-numeric: tabular-nums;
        position: relative;
        transition: border-color 90ms ease, background-color 90ms ease, transform 90ms ease;
    }

    .kt-col-card--active .kt-answer-box {
        cursor: pointer;
    }

    .kt-answer-box--filled {
        border-style: solid;
        border-color: #94A3B8;
        background: #F1F5F9;
        color: var(--color-ink, #24211E);
    }

    .kt-col-card--active .kt-answer-box--filled {
        border-color: #1F6F6B;
        background: #E6F4F1;
        color: #134E4A;
    }

    .kt-answer-box--active {
        border-style: solid;
        border-width: 2px;
        border-color: #1F6F6B;
        background: #FFFFFF;
        color: #1F6F6B;
        box-shadow: 0 0 0 3px rgba(31, 111, 107, 0.2);
    }

    .kt-answer-box--active::after {
        content: "";
        width: 8px;
        height: 2px;
        background: #1F6F6B;
        border-radius: 2px;
        animation: kt-caret 1s steps(2, start) infinite;
    }

    .kt-answer-box--active.kt-answer-box--hasval::after {
        display: none;
    }

    @keyframes kt-caret {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.15; }
    }

    .kt-col-done-banner {
        margin-top: 8px;
        padding: 6px 8px;
        border-radius: 6px;
        background: #ECFDF5;
        border: 1px solid #A7F3D0;
        color: #065F46;
        font-size: 0.72rem;
        font-weight: 600;
        text-align: center;
    }

    .kt-sheet-foot {
        padding: 10px 18px;
        border-top: 1px solid var(--color-border, #E6E0D8);
        background: var(--color-surface, #FBFAF8);
    }

    .kt-kb-hint {
        margin: 0;
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 0.8rem;
        color: var(--color-muted, #57504A);
    }

    .kt-kb-hint i {
        color: var(--color-primary, #1F6F6B);
    }

    /* On-screen numeric keypad */
    .kt-keypad {
        display: none;
        padding: 10px 14px 12px;
        border-top: 1px solid var(--color-border, #E6E0D8);
        background: var(--color-card, #FFFFFF);
    }

    .kt-keypad.is-open {
        display: block;
    }

    .kt-keypad-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 8px;
        max-width: 340px;
        margin: 0 auto;
    }

    .kt-key-btn {
        min-height: 46px;
        border-radius: var(--radius-control, 8px);
        border: 1px solid var(--color-border, #E6E0D8);
        background: var(--color-surface, #FBFAF8);
        color: var(--color-ink, #24211E);
        font-family: var(--font-mono);
        font-size: 1.15rem;
        font-weight: 700;
        cursor: pointer;
        touch-action: manipulation;
        user-select: none;
        transition: background-color 80ms ease, border-color 80ms ease, transform 60ms ease;
    }

    .kt-key-btn:active {
        transform: scale(0.97);
        background: var(--color-primary-soft, #EAF4F2);
        border-color: var(--color-primary, #1F6F6B);
    }

    .kt-key-btn--action {
        background: #FEF2F2;
        border-color: #FECACA;
        color: #B91C1C;
    }

    .kt-key-btn--info {
        background: var(--color-primary-soft, #EAF4F2);
        border-color: var(--color-primary-line, #BFDCD7);
        color: var(--color-primary, #1F6F6B);
    }

    /* Rules Sidebar */
    .kt-side-card {
        background: var(--color-card, #FFFFFF);
        border: 1px solid var(--color-border, #E6E0D8);
        border-radius: var(--radius-card, 12px);
        padding: 18px;
        box-shadow: 0 4px 16px rgba(36, 33, 30, 0.04);
    }

    .kt-side-head {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 8px;
    }

    .kt-side-kicker {
        margin: 0 0 4px;
        font-size: 0.7rem;
        font-weight: 700;
        letter-spacing: 0.08em;
        color: var(--color-primary, #1F6F6B);
    }

    .kt-side-head h2 {
        margin: 0 0 14px;
        font-family: var(--font-heading);
        font-size: 1.05rem;
        font-weight: 700;
        color: var(--color-ink, #24211E);
    }

    .kt-rules-list {
        list-style: none;
        margin: 0;
        padding: 0;
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .kt-rules-list li {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        padding: 10px 12px;
        border-radius: var(--radius-control, 8px);
        background: var(--color-surface, #FBFAF8);
        border: 1px solid var(--color-border, #E6E0D8);
    }

    .kt-rule-num {
        flex: 0 0 auto;
        width: 28px;
        height: 28px;
        border-radius: 7px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-family: var(--font-mono);
        font-size: 0.76rem;
        font-weight: 700;
        background: var(--color-primary-soft, #EAF4F2);
        color: var(--color-primary, #1F6F6B);
        border: 1px solid var(--color-primary-line, #BFDCD7);
    }

    .kt-rules-list strong {
        display: block;
        font-size: 0.85rem;
        color: var(--color-ink, #24211E);
        margin-bottom: 2px;
    }

    .kt-rules-list p {
        margin: 0;
        font-size: 0.78rem;
        line-height: 1.45;
        color: var(--color-muted, #57504A);
    }

    .kt-sync-status {
        margin-top: 14px;
        padding-top: 12px;
        border-top: 1px solid var(--color-border, #E6E0D8);
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 0.76rem;
        color: var(--color-muted, #57504A);
    }

    .kt-sync-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #10B981;
    }

    /* Timeout overlay */
    .kt-timeout-overlay {
        display: none;
        position: fixed;
        inset: 0;
        z-index: 9999;
        background: rgba(15, 23, 42, 0.72);
        align-items: center;
        justify-content: center;
        padding: 20px;
    }

    .kt-timeout-overlay.is-visible {
        display: flex;
    }

    .kt-timeout-card {
        background: #FFFFFF;
        border-radius: var(--radius-card, 12px);
        padding: 28px 24px;
        max-width: 400px;
        width: 100%;
        text-align: center;
        box-shadow: 0 20px 44px rgba(15, 23, 42, 0.25);
    }

    .kt-timeout-icon {
        width: 52px;
        height: 52px;
        margin: 0 auto 14px;
        border-radius: 14px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: var(--color-primary-soft, #EAF4F2);
        color: var(--color-primary, #1F6F6B);
        font-size: 1.35rem;
    }

    .kt-timeout-card h3 {
        margin: 0 0 8px;
        font-family: var(--font-heading);
        font-size: 1.15rem;
        color: var(--color-ink, #24211E);
    }

    .kt-timeout-card p {
        margin: 0;
        font-size: 0.88rem;
        color: var(--color-muted, #57504A);
        line-height: 1.5;
    }

    /* Legacy 50-question fallback styles */
    .kt-legacy-box {
        padding: 36px 24px;
        text-align: center;
    }

    .kt-legacy-kicker {
        margin: 0 0 10px;
        font-size: 0.75rem;
        font-weight: 700;
        letter-spacing: 0.08em;
        color: var(--color-primary, #1F6F6B);
    }

    .kt-legacy-eq {
        display: inline-flex;
        align-items: center;
        gap: 14px;
        font-family: var(--font-mono);
        font-size: 2.3rem;
        font-weight: 700;
        color: var(--color-ink, #24211E);
        margin-bottom: 22px;
    }

    .kt-legacy-op {
        color: var(--color-primary, #1F6F6B);
    }

    .kt-legacy-form {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    .kt-legacy-form input {
        width: 120px;
        height: 46px;
        text-align: center;
        font-family: var(--font-mono);
        font-size: 1.25rem;
        font-weight: 700;
        border: 2px solid var(--color-border, #E6E0D8);
        border-radius: var(--radius-control, 8px);
    }

    .kt-legacy-submit {
        background: var(--color-primary, #1F6F6B);
        color: #FFFFFF;
        border-color: var(--color-primary, #1F6F6B);
    }

    @media (max-width: 991.98px) {
        body.test-shell .wrapper,
        body.test-shell .content-wrapper {
            height: 100dvh !important;
            max-height: 100dvh;
            overflow: hidden !important;
        }

        .kt-mobile-only {
            display: inline-flex !important;
        }

        .kt-page {
            height: 100dvh;
            max-height: 100dvh;
            min-height: 0;
            overflow: hidden;
            padding: 6px 0 6px;
            display: flex;
            flex-direction: column;
        }

        .kt-shell {
            flex: 1 1 0;
            min-height: 0;
            width: 100%;
            display: flex;
            flex-direction: column;
            padding: 0 8px;
        }

        .kt-topbar {
            flex: 0 0 auto;
        }

        .kt-layout {
            flex: 1 1 0;
            min-height: 0;
            display: flex;
            flex-direction: column;
            gap: 0;
        }

        .kt-sheet-card {
            flex: 1 1 0;
            min-height: 0;
            display: flex;
            flex-direction: column;
        }

        .kt-sheet-head,
        .kt-col-progress-wrap,
        .kt-keypad {
            flex: 0 0 auto;
        }

        .kt-keypad {
            display: block;
        }

        #toggle-keypad-btn {
            display: none;
        }

        .kt-viewport-wrap {
            flex: 1 1 0;
            min-height: 0;
            display: flex;
            flex-direction: column;
        }

        .kt-sheet-viewport {
            flex: 1 1 0;
            min-height: 0;
            height: auto !important;
        }

        .kt-side-card {
            display: none;
        }

        .kt-side-card.is-modal-open {
            display: block;
            position: fixed;
            inset: 14px;
            z-index: 950;
            max-height: calc(100dvh - 28px);
            overflow-y: auto;
            box-shadow: 0 24px 60px rgba(15, 23, 42, 0.38);
            border: 2px solid var(--color-primary, #1F6F6B);
        }
    }

    @media (max-width: 767.98px) {
        .kt-topbar {
            padding: 7px 10px;
            margin-bottom: 6px;
            gap: 6px;
        }

        .kt-title-row h1 {
            font-size: 0.96rem;
        }

        .kt-mode-pill {
            font-size: 0.72rem;
            padding: 2px 8px;
        }

        .kt-subtitle {
            display: none;
        }

        .kt-topbar-right {
            width: 100%;
            justify-content: space-between;
            gap: 6px;
        }

        .kt-timer-group {
            flex: 1 1 auto;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 6px;
        }

        .kt-timer-chip {
            justify-content: space-between;
            padding: 4px 8px;
        }

        .kt-timer-label {
            font-size: 0.65rem;
        }

        .kt-timer-val {
            font-size: 0.84rem;
        }

        .kt-finish-btn {
            padding: 4px 10px;
            font-size: 0.74rem;
            min-height: 32px;
        }

        .kt-sheet-head {
            padding: 6px 8px;
            gap: 6px;
        }

        .kt-chip-dir,
        .kt-answered-pill,
        .kt-col-row-pill,
        .kt-btn-ghost {
            font-size: 0.69rem;
            padding: 2px 7px;
            min-height: 28px;
        }

        .kt-switch-banner {
            top: 0;
            font-size: 0.76rem;
            padding: 5px 10px;
        }

        .kt-cue-toast {
            top: 30px;
            font-size: 0.76rem;
            padding: 6px 12px;
        }

        .kt-sheet-viewport {
            padding: 10px 6px 12px;
        }

        .kt-col-header {
            top: -10px;
        }

        .kt-columns-track {
            gap: 8px;
        }

        .kt-col-card {
            width: 78px;
            padding: 0 5px 10px;
        }

        .kt-col-card--past .kt-col-grid,
        .kt-col-card--future .kt-col-grid {
            grid-template-columns: 26px 32px;
            gap: 0 2px;
        }

        .kt-col-card--past .kt-digit,
        .kt-col-card--future .kt-digit {
            width: 24px;
            font-size: 0.94rem;
        }

        .kt-col-card--past .kt-answer-box,
        .kt-col-card--future .kt-answer-box {
            width: 28px;
            height: 24px;
            font-size: 0.84rem;
        }

        .kt-col-card--active {
            width: 120px;
            padding: 0 7px 10px;
        }

        .kt-col-card--active .kt-col-grid {
            grid-template-columns: 34px 48px;
            gap: 0 4px;
        }

        .kt-sheet-foot {
            display: none;
        }

        .kt-keypad {
            padding: 6px 8px 8px;
        }

        .kt-keypad-grid {
            gap: 5px;
            max-width: 100%;
        }

        .kt-key-btn {
            min-height: 44px;
            font-size: 1.08rem;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .kt-col-progress-bar,
        .kt-col-card,
        .kt-digit,
        .kt-answer-box,
        .kt-key-btn {
            transition: none !important;
        }

        .kt-answer-box--active::after {
            animation: none !important;
        }
    }
</style>
@endpush

@push('scripts')
@if($isColumnFormat)
<script>
(function () {
    const CSRF_TOKEN = @json(csrf_token());
    const COLUMNS = @json($clientColumns);
    const COLUMN_COUNT = {{ $columnCount }};
    const PAIRS_PER_COLUMN = {{ $pairsPerColumn }};
    const SECONDS_PER_COLUMN = {{ $secondsPerColumn }};
    const STATUS_URL = @json($statusRedirectUrl);
    const URL_SAVE_COLUMN = @json(route('test.save-column'));
    const URL_CHECK_SKIP = @json(route('test.check-auto-skip'));
    const URL_COMPLETE = @json(route('test.complete'));
    const URL_UPDATE_TIME = @json(route('test.update-time'));

    let currentCol = Math.min(COLUMN_COUNT - 1, Math.max(0, {{ $currentColIndex }}));
    let totalRemaining = Math.max(0, {{ (int) $remainingTotalSeconds }});
    let colRemaining = Math.min(SECONDS_PER_COLUMN, Math.max(0, {{ $colRemaining }}));
    let isTerminating = false;
    let isDirty = false;
    let pendingFlush = Promise.resolve();
    let activeRow = 0;

    // Normalized per-column answers map: answersMap[colIdx][rowIdx] = digit (0..9)
    const answersMap = COLUMNS.map(col => {
        const out = {};
        if (col.answers && typeof col.answers === 'object') {
            Object.keys(col.answers).forEach(k => {
                const r = parseInt(k, 10);
                const v = parseInt(col.answers[k], 10);
                if (!Number.isNaN(r) && !Number.isNaN(v)) {
                    out[r] = v;
                }
            });
        }
        return out;
    });

    function computeResumeRow(colIdx) {
        const colAns = answersMap[colIdx] || {};
        const keys = Object.keys(colAns).map(k => parseInt(k, 10)).filter(n => !Number.isNaN(n));
        if (!keys.length) return 0;
        const maxAnswered = Math.max(...keys);
        return Math.min(PAIRS_PER_COLUMN, maxAnswered + 1);
    }

    activeRow = computeResumeRow(currentCol);

    const els = {
        track: document.getElementById('kt-columns-track'),
        viewport: document.getElementById('kt-sheet-viewport'),
        totalTimer: document.getElementById('total-timer'),
        colTimer: document.getElementById('column-timer'),
        colTimerChip: document.getElementById('col-timer-chip'),
        colBadgeCurr: document.getElementById('col-badge-current'),
        answeredBadge: document.getElementById('answered-total-badge'),
        rowIndicator: document.getElementById('active-row-indicator'),
        progressBar: document.getElementById('col-progress-bar'),
        switchBanner: document.getElementById('kt-switch-banner'),
        switchText: document.getElementById('kt-switch-text'),
        cueToast: document.getElementById('kt-cue-toast'),
        cueToastText: document.getElementById('kt-cue-toast-text'),
        toggleSoundBtn: document.getElementById('toggle-sound-btn'),
        toggleSoundLabel: document.getElementById('toggle-sound-label'),
        syncText: document.getElementById('kt-sync-text'),
        keypad: document.getElementById('kt-keypad'),
        toggleKeypadBtn: document.getElementById('toggle-keypad-btn'),
        completeBtn: document.getElementById('complete-btn'),
        scrollActiveBtn: document.getElementById('scroll-active-btn'),
        timeoutOverlay: document.getElementById('ktTimeoutOverlay'),
    };

    function formatMMSS(sec) {
        const s = Math.max(0, Math.floor(sec));
        const m = Math.floor(s / 60);
        const rem = s % 60;
        return String(m).padStart(2, '0') + ':' + String(rem).padStart(2, '0');
    }

    function countTotalAnswered() {
        let total = 0;
        for (let c = 0; c < answersMap.length; c++) {
            total += Object.keys(answersMap[c]).length;
        }
        return total;
    }

    function updateHeaderDisplays() {
        if (els.colBadgeCurr) {
            els.colBadgeCurr.textContent = String(Math.min(COLUMN_COUNT, currentCol + 1));
        }
        if (els.answeredBadge) {
            els.answeredBadge.textContent = String(countTotalAnswered());
        }
        if (els.rowIndicator) {
            const displayRow = activeRow >= PAIRS_PER_COLUMN ? PAIRS_PER_COLUMN : (activeRow + 1);
            els.rowIndicator.innerHTML = 'Baris <strong>' + displayRow + '</strong>/' + PAIRS_PER_COLUMN;
        }
        if (els.progressBar) {
            els.progressBar.style.width = (((currentCol + 1) / COLUMN_COUNT) * 100).toFixed(2) + '%';
        }
    }

    function updateTimersUI() {
        if (els.totalTimer) {
            els.totalTimer.textContent = formatMMSS(totalRemaining);
        }
        if (els.colTimer) {
            els.colTimer.textContent = Math.max(0, colRemaining) + 's';
        }
        if (els.colTimerChip) {
            els.colTimerChip.classList.remove('kt-timer-chip--warn', 'kt-timer-chip--danger');
            if (colRemaining <= 3) {
                els.colTimerChip.classList.add('kt-timer-chip--danger');
            } else if (colRemaining <= 5) {
                els.colTimerChip.classList.add('kt-timer-chip--warn');
            }
        }
    }

    function getWindowBounds() {
        const isMobile = window.innerWidth < 768;
        const maxCols = isMobile ? 3 : 5;
        const half = Math.floor(maxCols / 2);
        let start = Math.max(0, currentCol - half);
        let end = Math.min(COLUMN_COUNT - 1, start + maxCols - 1);
        start = Math.max(0, end - maxCols + 1);
        return { start, end };
    }

    function buildColumnCard(colIdx) {
        const colData = COLUMNS[colIdx];
        const colAns = answersMap[colIdx] || {};
        const digits = colData.digits || [];
        const digitsCount = digits.length; // 25
        const isPast = colIdx < currentCol;
        const isActive = colIdx === currentCol;
        const isFuture = colIdx > currentCol;

        const card = document.createElement('div');
        card.className = 'kt-col-card ' + (isActive ? 'kt-col-card--active' : (isPast ? 'kt-col-card--past' : 'kt-col-card--future'));
        card.dataset.colIndex = String(colIdx);

        const header = document.createElement('div');
        header.className = 'kt-col-header';
        header.innerHTML = '<span>K' + (colIdx + 1) + '</span>' +
            '<span class="kt-col-state">' + (isActive ? 'Aktif' : (isPast ? 'Selesai' : 'Siap')) + '</span>';
        card.appendChild(header);

        const grid = document.createElement('div');
        grid.className = 'kt-col-grid';

        // Place digits top-to-bottom: d = 24 .. 0
        for (let d = digitsCount - 1; d >= 0; d--) {
            const digitEl = document.createElement('div');
            digitEl.className = 'kt-digit';
            if (isActive && activeRow < PAIRS_PER_COLUMN && (d === activeRow || d === activeRow + 1)) {
                digitEl.classList.add('kt-digit--pair');
            }
            digitEl.style.gridRow = String(2 * (digitsCount - 1 - d) + 1) + ' / span 2';
            digitEl.dataset.digitRow = String(d);
            digitEl.textContent = String(digits[d] ?? 0);
            grid.appendChild(digitEl);
        }

        // Place 24 answer boxes staggered between digits: p = 23 .. 0
        for (let p = PAIRS_PER_COLUMN - 1; p >= 0; p--) {
            const box = document.createElement('div');
            box.className = 'kt-answer-box';
            box.style.gridRow = String(2 * (PAIRS_PER_COLUMN - 1 - p) + 2) + ' / span 2';
            box.dataset.pairRow = String(p);

            const hasVal = Object.prototype.hasOwnProperty.call(colAns, p);
            if (hasVal) {
                box.textContent = String(colAns[p]);
                box.classList.add('kt-answer-box--filled');
            }

            if (isActive && p === activeRow) {
                box.classList.add('kt-answer-box--active');
                if (hasVal) box.classList.add('kt-answer-box--hasval');
                box.id = 'kt-active-box';
            }

            if (isActive) {
                box.addEventListener('click', function () {
                    if (isTerminating) return;
                    activeRow = p;
                    refreshActiveHighlights();
                    scrollActiveIntoView(false);
                });
            }

            grid.appendChild(box);
        }

        card.appendChild(grid);

        if (isActive && activeRow >= PAIRS_PER_COLUMN) {
            const doneNote = document.createElement('div');
            doneNote.className = 'kt-col-done-banner';
            doneNote.textContent = 'Kolom terisi! Siap kolom berikutnya...';
            card.appendChild(doneNote);
        }

        return card;
    }

    function renderColumnsWindow(forceBottomScroll) {
        if (!els.track) return;
        const { start, end } = getWindowBounds();
        els.track.innerHTML = '';

        for (let c = start; c <= end; c++) {
            els.track.appendChild(buildColumnCard(c));
        }

        updateHeaderDisplays();
        scrollActiveIntoView(forceBottomScroll);
    }

    function refreshActiveHighlights() {
        const activeCard = els.track ? els.track.querySelector('.kt-col-card--active') : null;
        if (!activeCard) return;

        const colAns = answersMap[currentCol] || {};
        activeCard.querySelectorAll('.kt-digit').forEach(el => {
            const d = parseInt(el.dataset.digitRow, 10);
            el.classList.toggle('kt-digit--pair', activeRow < PAIRS_PER_COLUMN && (d === activeRow || d === activeRow + 1));
        });

        activeCard.querySelectorAll('.kt-answer-box').forEach(box => {
            const p = parseInt(box.dataset.pairRow, 10);
            const hasVal = Object.prototype.hasOwnProperty.call(colAns, p);
            box.textContent = hasVal ? String(colAns[p]) : '';
            box.classList.toggle('kt-answer-box--filled', hasVal);
            box.classList.toggle('kt-answer-box--active', p === activeRow);
            box.classList.toggle('kt-answer-box--hasval', p === activeRow && hasVal);
            if (p === activeRow) {
                box.id = 'kt-active-box';
            } else if (box.id === 'kt-active-box') {
                box.removeAttribute('id');
            }
        });

        let doneNote = activeCard.querySelector('.kt-col-done-banner');
        if (activeRow >= PAIRS_PER_COLUMN && !doneNote) {
            doneNote = document.createElement('div');
            doneNote.className = 'kt-col-done-banner';
            doneNote.textContent = 'Kolom terisi! Siap kolom berikutnya...';
            activeCard.appendChild(doneNote);
        } else if (activeRow < PAIRS_PER_COLUMN && doneNote) {
            doneNote.remove();
        }

        updateHeaderDisplays();
    }

    function scrollActiveIntoView(jumpToBottom) {
        if (!els.viewport) return;
        if (jumpToBottom && activeRow === 0) {
            els.viewport.scrollTop = els.viewport.scrollHeight;
            return;
        }
        const target = document.getElementById('kt-active-box') || els.track.querySelector('.kt-col-card--active');
        if (!target) return;

        const vpRect = els.viewport.getBoundingClientRect();
        const tgRect = target.getBoundingClientRect();
        // Keep active row in comfortable ~55% vertical band of viewport
        const desiredTop = vpRect.top + vpRect.height * 0.52;
        const delta = tgRect.top - desiredTop;
        if (Math.abs(delta) > 22) {
            els.viewport.scrollTop += delta;
        }
    }

    let cueSoundEnabled = true;
    try {
        const savedSound = localStorage.getItem('kt_cue_sound');
        if (savedSound !== null) cueSoundEnabled = savedSound === '1';
    } catch (e) {}

    let audioCtx = null;
    function unlockAudio() {
        try {
            const Ctx = window.AudioContext || window.webkitAudioContext;
            if (!Ctx) return;
            if (!audioCtx) audioCtx = new Ctx();
            if (audioCtx.state === 'suspended') audioCtx.resume();
        } catch (e) {}
    }

    function playCueTone(isPreWarn) {
        if (!cueSoundEnabled) return;
        try {
            unlockAudio();
            if (!audioCtx) return;
            const now = audioCtx.currentTime;
            if (isPreWarn) {
                const osc = audioCtx.createOscillator();
                const gain = audioCtx.createGain();
                osc.type = 'sine';
                osc.frequency.setValueAtTime(520, now);
                gain.gain.setValueAtTime(0.001, now);
                gain.gain.exponentialRampToValueAtTime(0.05, now + 0.01);
                gain.gain.exponentialRampToValueAtTime(0.001, now + 0.05);
                osc.connect(gain);
                gain.connect(audioCtx.destination);
                osc.start(now);
                osc.stop(now + 0.055);
                return;
            }
            [880, 1175].forEach((freq, idx) => {
                const osc = audioCtx.createOscillator();
                const gain = audioCtx.createGain();
                osc.type = 'sine';
                osc.frequency.setValueAtTime(freq, now + idx * 0.11);
                gain.gain.setValueAtTime(0.001, now + idx * 0.11);
                gain.gain.exponentialRampToValueAtTime(0.2, now + idx * 0.11 + 0.015);
                gain.gain.exponentialRampToValueAtTime(0.001, now + idx * 0.11 + 0.11);
                osc.connect(gain);
                gain.connect(audioCtx.destination);
                osc.start(now + idx * 0.11);
                osc.stop(now + idx * 0.11 + 0.12);
            });
        } catch (e) {}
    }

    function syncSoundBtnUI() {
        if (!els.toggleSoundBtn || !els.toggleSoundLabel) return;
        els.toggleSoundBtn.classList.toggle('is-active', cueSoundEnabled);
        const icon = els.toggleSoundBtn.querySelector('i');
        if (icon) {
            icon.className = cueSoundEnabled ? 'fas fa-volume-up' : 'fas fa-volume-mute';
        }
        els.toggleSoundLabel.textContent = cueSoundEnabled ? 'Aba-aba' : 'Diam';
    }

    if (els.toggleSoundBtn) {
        syncSoundBtnUI();
        els.toggleSoundBtn.addEventListener('click', function () {
            cueSoundEnabled = !cueSoundEnabled;
            try { localStorage.setItem('kt_cue_sound', cueSoundEnabled ? '1' : '0'); } catch (e) {}
            syncSoundBtnUI();
            if (cueSoundEnabled) playCueTone(false);
        });
    }

    document.addEventListener('pointerdown', unlockAudio, { once: true, passive: true });
    document.addEventListener('keydown', unlockAudio, { once: true });

    function showSwitchBanner(colNumber) {
        playCueTone(false);
        try { if (navigator.vibrate) navigator.vibrate([90, 45, 90]); } catch (e) {}

        if (els.switchBanner && els.switchText) {
            els.switchBanner.classList.remove('is-prewarn');
            els.switchText.textContent = 'PINDAH! Lanjut Kolom ' + colNumber + ' — Mulai dari paling bawah!';
            els.switchBanner.hidden = false;
        }
        if (els.cueToast && els.cueToastText) {
            els.cueToastText.textContent = 'PINDAH KOLOM! → K' + colNumber + ' (Mulai dari bawah ↑)';
            els.cueToast.hidden = false;
        }

        const activeCard = els.track ? els.track.querySelector('.kt-col-card--active') : null;
        if (activeCard) {
            activeCard.classList.add('kt-col-card--flash');
            setTimeout(() => activeCard.classList.remove('kt-col-card--flash'), 550);
        }

        clearTimeout(showSwitchBanner._t);
        showSwitchBanner._t = setTimeout(() => {
            if (els.switchBanner) els.switchBanner.hidden = true;
            if (els.cueToast) els.cueToast.hidden = true;
        }, 2200);
    }

    function handleDigitInput(digit) {
        if (isTerminating) return;
        if (activeRow >= PAIRS_PER_COLUMN) return;

        answersMap[currentCol][activeRow] = digit;
        isDirty = true;

        if (activeRow < PAIRS_PER_COLUMN) {
            activeRow += 1;
        }

        refreshActiveHighlights();
        scrollActiveIntoView(false);
    }

    function handleBackspace() {
        if (isTerminating) return;
        if (activeRow > 0) {
            if (activeRow < PAIRS_PER_COLUMN && Object.prototype.hasOwnProperty.call(answersMap[currentCol], activeRow)) {
                delete answersMap[currentCol][activeRow];
            } else {
                activeRow -= 1;
                delete answersMap[currentCol][activeRow];
            }
        } else {
            delete answersMap[currentCol][0];
        }
        isDirty = true;
        refreshActiveHighlights();
        scrollActiveIntoView(false);
    }

    function setSyncStatus(label, isOk) {
        if (!els.syncText) return;
        els.syncText.textContent = label;
        const dot = document.querySelector('.kt-sync-dot');
        if (dot) {
            dot.style.background = isOk ? '#10B981' : '#F59E0B';
        }
    }

    async function flushColumn(colIdx, advanceFlag, keepaliveFlag = false) {
        if (colIdx < 0 || colIdx >= COLUMN_COUNT) return null;
        const payload = {
            column_index: colIdx,
            answers: answersMap[colIdx] || {},
            advance: Boolean(advanceFlag),
        };

        isDirty = false;
        setSyncStatus('Menyimpan jawaban...', false);

        try {
            const resp = await fetch(URL_SAVE_COLUMN, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': CSRF_TOKEN,
                },
                body: JSON.stringify(payload),
                keepalive: Boolean(keepaliveFlag),
            });
            const data = await resp.json();
            if (resp.ok && data) {
                setSyncStatus('Tersinkronisasi dengan server', true);
                return data;
            }
        } catch (err) {
            isDirty = true;
            setSyncStatus('Koneksi lambat, mencoba ulang...', false);
        }
        return null;
    }

    function queueFlush(colIdx, advanceFlag) {
        pendingFlush = pendingFlush.then(() => flushColumn(colIdx, advanceFlag));
        return pendingFlush;
    }

    async function finishTest(reasonMessage) {
        if (isTerminating) return;
        isTerminating = true;

        if (els.timeoutOverlay) {
            const msgEl = document.getElementById('ktTimeoutMsg');
            if (msgEl && reasonMessage) msgEl.textContent = reasonMessage;
            els.timeoutOverlay.classList.add('is-visible');
        }

        try {
            const resp = await fetch(URL_COMPLETE, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': CSRF_TOKEN,
                },
                body: JSON.stringify({
                    column_index: currentCol,
                    answers: answersMap[currentCol] || {},
                }),
                keepalive: true,
            });
            const data = await resp.json();
            window.location.href = (data && data.redirect_url) ? data.redirect_url : STATUS_URL;
        } catch (e) {
            window.location.href = STATUS_URL;
        }
    }

    async function advanceColumnLocally() {
        const finishedCol = currentCol;

        if (finishedCol >= COLUMN_COUNT - 1) {
            await finishTest('Seluruh 40 kolom Kraepelin telah selesai. Menyimpan skor Anda...');
            return;
        }

        currentCol += 1;
        colRemaining = SECONDS_PER_COLUMN;
        activeRow = computeResumeRow(currentCol);

        renderColumnsWindow(true);
        updateTimersUI();
        showSwitchBanner(currentCol + 1);

        const res = await queueFlush(finishedCol, true);
        if (res && res.completed) {
            window.location.href = res.redirect_url || STATUS_URL;
        }
    }

    // Physical keyboard support (digits 0-9, Numpad0-9, Backspace)
    document.addEventListener('keydown', function (e) {
        if (isTerminating) return;
        if (document.querySelector('.swal2-container')) return;
        if (e.ctrlKey || e.metaKey || e.altKey) return;

        if (/^[0-9]$/.test(e.key)) {
            e.preventDefault();
            handleDigitInput(parseInt(e.key, 10));
            return;
        }
        if (e.key === 'Backspace') {
            e.preventDefault();
            handleBackspace();
        }
    });

    // Touch / Click On-Screen Keypad
    if (els.keypad) {
        els.keypad.querySelectorAll('.kt-key-btn[data-key]').forEach(btn => {
            btn.addEventListener('click', function () {
                const key = btn.dataset.key;
                if (key === 'backspace') {
                    handleBackspace();
                } else if (/^[0-9]$/.test(key)) {
                    handleDigitInput(parseInt(key, 10));
                }
            });
        });
    }

    if (els.scrollActiveBtn) {
        els.scrollActiveBtn.addEventListener('click', function () {
            scrollActiveIntoView(activeRow === 0);
        });
    }

    const mobileRulesBtn = document.getElementById('mobile-rules-btn');
    const closeRulesBtn = document.getElementById('close-rules-btn');
    const sideCard = document.getElementById('kt-side-card');
    if (mobileRulesBtn && sideCard) {
        mobileRulesBtn.addEventListener('click', function () {
            sideCard.classList.toggle('is-modal-open');
        });
    }
    if (closeRulesBtn && sideCard) {
        closeRulesBtn.addEventListener('click', function () {
            sideCard.classList.remove('is-modal-open');
        });
    }

    if (els.toggleKeypadBtn && els.keypad) {
        els.toggleKeypadBtn.addEventListener('click', function () {
            const isOpen = els.keypad.classList.toggle('is-open');
            els.toggleKeypadBtn.classList.toggle('is-active', isOpen);
        });
    }

    if (els.completeBtn) {
        els.completeBtn.addEventListener('click', function () {
            if (isTerminating) return;
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    title: 'Akhiri Tes Kraepelin?',
                    text: 'Kolom saat ini akan disimpan dan sesi tes segera diselesaikan.',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#1F6F6B',
                    cancelButtonColor: '#6B7280',
                    confirmButtonText: 'Ya, Selesaikan',
                    cancelButtonText: 'Lanjutkan Tes',
                }).then(result => {
                    if (result.isConfirmed) {
                        finishTest('Menyimpan hasil akhir Tes Kraepelin...');
                    }
                });
            } else if (confirm('Akhiri Tes Kraepelin sekarang?')) {
                finishTest('Menyimpan hasil akhir Tes Kraepelin...');
            }
        });
    }

    // Re-render responsive 3 vs 5 column window cleanly on resize
    let lastIsMobile = window.innerWidth < 768;
    window.addEventListener('resize', function () {
        const nowMobile = window.innerWidth < 768;
        if (nowMobile !== lastIsMobile) {
            lastIsMobile = nowMobile;
            renderColumnsWindow(false);
        }
    });

    // 1-second timer tick
    setInterval(function () {
        if (isTerminating) return;

        totalRemaining = Math.max(0, totalRemaining - 1);
        if (totalRemaining <= 0) {
            updateTimersUI();
            finishTest('Waktu Tes Kraepelin berakhir. Menyimpan seluruh jawaban Anda...');
            return;
        }

        colRemaining -= 1;
        if (colRemaining <= 0) {
            advanceColumnLocally();
        } else {
            updateTimersUI();
            if (colRemaining <= 3 && currentCol < COLUMN_COUNT - 1) {
                playCueTone(true);
                if (els.switchBanner && els.switchText) {
                    els.switchBanner.classList.add('is-prewarn');
                    els.switchText.textContent = 'Bersiap pindah kolom dalam ' + colRemaining + ' detik...';
                    els.switchBanner.hidden = false;
                }
            }
        }
    }, 1000);

    // Periodic autosave every 4s if user typed answers
    setInterval(function () {
        if (isTerminating || !isDirty) return;
        queueFlush(currentCol, false);
    }, 4000);

    // Periodic server sync every 3s (keeps column & total timer authoritative)
    setInterval(async function () {
        if (isTerminating) return;
        try {
            const resp = await fetch(URL_CHECK_SKIP, { headers: { 'Accept': 'application/json' } });
            if (!resp.ok) return;
            const data = await resp.json();

            if (data.completed) {
                window.location.href = data.status_url || STATUS_URL;
                return;
            }

            if (typeof data.total_time_remaining === 'number') {
                totalRemaining = Math.min(totalRemaining, data.total_time_remaining);
            }

            if (typeof data.current_column === 'number' && data.current_column > currentCol) {
                const prevCol = currentCol;
                await queueFlush(prevCol, false);
                currentCol = Math.min(COLUMN_COUNT - 1, data.current_column);
                colRemaining = Math.max(1, Number(data.remaining_time_for_question ?? SECONDS_PER_COLUMN));
                activeRow = computeResumeRow(currentCol);
                renderColumnsWindow(true);
                showSwitchBanner(currentCol + 1);
            }
        } catch (e) {
            // Silent retry on next tick
        }
    }, 3000);

    // Save time & dirty column before unload
    window.addEventListener('beforeunload', function () {
        if (isTerminating) return;
        if (isDirty) {
            flushColumn(currentCol, false, true);
        }
        try {
            navigator.sendBeacon(
                URL_UPDATE_TIME,
                new Blob([JSON.stringify({ _token: CSRF_TOKEN, time_remaining: totalRemaining })], { type: 'application/json' })
            );
        } catch (e) {}
    });

    // Initial render
    renderColumnsWindow(activeRow === 0);
    updateTimersUI();
})();
</script>
@else
<script>
(function () {
    const CSRF_TOKEN = @json(csrf_token());
    const STATUS_URL = @json($statusRedirectUrl);
    let qIndex = {{ (int) ($session->current_position ?? 0) }};
    let totalRemaining = Math.max(0, {{ (int) $remainingTotalSeconds }});
    let qRemaining = Math.max(0, {{ $colRemaining }});
    let done = false;

    const form = document.getElementById('legacy-answer-form');
    const input = document.getElementById('legacy-answer-input');
    const skipBtn = document.getElementById('legacy-skip-btn');
    const completeBtn = document.getElementById('complete-btn');
    const totalEl = document.getElementById('total-timer');
    const colEl = document.getElementById('column-timer');

    function fmt(s) {
        const m = Math.floor(s / 60);
        const r = s % 60;
        return String(m).padStart(2, '0') + ':' + String(r).padStart(2, '0');
    }

    function applyNext(data) {
        if (!data) return;
        if (data.completed) {
            done = true;
            window.location.href = data.redirect_url || data.status_url || STATUS_URL;
            return;
        }
        if (data.next_question) {
            qIndex = data.next_question.index;
            document.getElementById('legacy-num1').textContent = data.next_question.number1;
            document.getElementById('legacy-num2').textContent = data.next_question.number2;
            document.getElementById('legacy-badge-current').textContent = String(qIndex + 1);
            qRemaining = 15;
            if (input) {
                input.value = '';
                input.focus();
            }
        }
    }

    async function sendAnswer(val) {
        if (done) return;
        const resp = await fetch(@json(route('test.submit')), {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF_TOKEN },
            body: JSON.stringify({ question_index: qIndex, answer: val }),
        });
        const data = await resp.json();
        applyNext(data);
    }

    if (form) {
        form.addEventListener('submit', e => {
            e.preventDefault();
            if (input && input.value !== '') sendAnswer(input.value);
        });
    }
    if (skipBtn) skipBtn.addEventListener('click', () => sendAnswer(null));
    if (completeBtn) {
        completeBtn.addEventListener('click', async () => {
            if (done) return;
            done = true;
            const resp = await fetch(@json(route('test.complete')), {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF_TOKEN },
                body: JSON.stringify({}),
            });
            const data = await resp.json();
            window.location.href = (data && data.redirect_url) ? data.redirect_url : STATUS_URL;
        });
    }

    setInterval(async () => {
        if (done) return;
        totalRemaining = Math.max(0, totalRemaining - 1);
        qRemaining = Math.max(0, qRemaining - 1);
        if (totalEl) totalEl.textContent = fmt(totalRemaining);
        if (colEl) colEl.textContent = qRemaining + 's';
        if (qRemaining === 0 || totalRemaining === 0) {
            const resp = await fetch(@json(route('test.check-auto-skip')), { headers: { 'Accept': 'application/json' } });
            const data = await resp.json();
            if (data.completed) {
                done = true;
                window.location.href = data.status_url || STATUS_URL;
            } else if (data.skipped) {
                applyNext({ next_question: data.next_question });
            }
        }
    }, 1000);
})();
</script>
@endif
@endpush
