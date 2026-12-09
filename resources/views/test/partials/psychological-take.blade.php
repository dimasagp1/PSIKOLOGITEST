@php
    $isDisc = $testType === 'disc';
    $totalQuestions = $questions->count();
    $flagStorageKey = 'psych_flags_' . $result->id;
@endphp

<style>
    .psy-shell {
        --brand: var(--color-primary, #1F6F6B);
        --brand-dark: var(--color-primary-strong, #124F4B);
        --brand-soft: var(--color-primary-soft, #EAF4F2);
        --brand-line: var(--color-primary-line, #BFDCD7);
        --ink: var(--color-ink, #24211E);
        --muted: var(--color-muted-soft, #6E665F);
        --line: var(--color-border, #E6E0D8);
        background: var(--color-surface, #FBFAF8);
        font-family: var(--font-body, 'Source Sans 3', system-ui, -apple-system, 'Segoe UI', sans-serif);
        border: 1px solid var(--line);
        border-top: 3px solid var(--brand);
        border-radius: var(--radius-card, 12px);
        overflow: hidden;
        box-shadow: 0 10px 28px rgba(36, 33, 30, .06);
        position: relative;
    }
    .psy-shell * { box-sizing: border-box; }
    .psy-shell a:focus-visible,
    .psy-shell button:focus-visible,
    .psy-shell input:focus-visible {
        outline: 2px solid var(--brand-dark);
        outline-offset: 2px;
    }
    .psy-header {
        min-height: 62px; background: #fff; border-bottom: 1px solid var(--line);
        display: flex; align-items: center; justify-content: space-between;
        padding: 8px 24px; gap: 12px;
    }
    .psy-brand { display: flex; align-items: center; gap: 10px; }
    .psy-brand-text { display: flex; flex-direction: column; justify-content: center; }
    .psy-brand-name { font-family: var(--font-heading, 'Lexend', sans-serif); font-weight: 700; font-size: 14.5px; letter-spacing: .12em; color: var(--ink); line-height: 1.2; }
    .psy-brand-sub { font-size: 11px; color: var(--muted); }
    .psy-logo {
        width: 34px; height: 34px; border-radius: 8px; background: var(--brand);
        color: #fff; display: grid; place-items: center; flex: none;
    }
    .psy-user { display: flex; align-items: center; gap: 10px; }
    .psy-user-text { text-align: right; }
    .psy-user-text strong { display: block; font-size: 12px; }
    .psy-user-text small { display: block; color: var(--muted); font-size: 10px; }
    .psy-avatar {
        width: 32px; height: 32px; border-radius: 50%; background: #EAF4F2;
        color: var(--brand); display: grid; place-items: center; font-weight: 800; font-size: 12px;
    }

    .psy-body { display: grid; grid-template-columns: 290px minmax(0, 1fr) 300px; min-height: 720px; }

    .psy-sidebar { background: #FBFAF8; border-right: 1px solid var(--line); padding: 24px 16px; }
    .psy-side-title { font-size: 10px; font-weight: 800; letter-spacing: .12em; color: var(--muted); margin-bottom: 14px; padding-left: 4px; }
    .psy-side-item {
        display: flex; align-items: center; gap: 10px; padding: 12px 12px;
        border-radius: 11px; margin-bottom: 8px; color: #6E665F; font-size: 12px;
        background: #fff; border: 1px solid var(--line);
    }
    .psy-side-item.active { background: var(--brand); border-color: var(--brand); color: #fff; box-shadow: 0 8px 18px rgba(31, 111, 107, .28); }
    .psy-side-icon {
        width: 24px; height: 24px; border-radius: 7px; flex: none;
        background: #EAF4F2; color: var(--brand); display: grid; place-items: center; font-weight: 800; font-size: 10px;
    }
    .psy-side-item.active .psy-side-icon { background: rgba(255, 255, 255, .22); color: #fff; }
    .psy-side-name { flex: 1; font-weight: 700; }
    .psy-side-status { font-size: 9px; font-weight: 800; text-transform: uppercase; opacity: .75; }
    .psy-side-back { display: inline-flex; align-items: center; min-height: 44px; margin-top: 18px; color: var(--brand); font-size: 11px; font-weight: 700; text-decoration: none; }

    .psy-main { padding: 22px 28px 60px; }
    .psy-progress-strip { margin-bottom: 18px; }
    .psy-progress-top { display: flex; justify-content: space-between; align-items: center; font-family: var(--font-mono, monospace); font-variant-numeric: tabular-nums; font-size: 11.5px; font-weight: 600; color: #57504A; margin-bottom: 8px; }
    .psy-save { color: var(--color-success, #059669); font-family: var(--font-body, sans-serif); font-size: 11.5px; font-weight: 700; }
    .psy-save.saving { color: #b45309; }
    .psy-save.fail { color: #dc2626; }
    .psy-progress { height: 7px; background: #E6E0D8; border-radius: 99px; overflow: hidden; }
    .psy-progress i { display: block; height: 100%; width: 0; background: var(--brand); border-radius: 99px; transition: width .35s; }

    .psy-card { background: #fff; border: 1px solid var(--line); border-radius: 14px; padding: 24px 28px 28px; box-shadow: 0 4px 16px rgba(36, 33, 30, .04); }
    .psy-q-label { font-family: var(--font-heading, 'Lexend', sans-serif); color: var(--brand-dark); font-weight: 700; font-size: 12px; letter-spacing: .08em; margin-bottom: 6px; }
    .psy-q-desc { color: #6E665F; font-size: 13px; margin: 0 0 22px; max-width: 660px; line-height: 1.6; }

    .psy-option {
        display: flex; align-items: flex-start; gap: 14px; padding: 16px 18px;
        border: 1px solid var(--line); border-radius: 12px; margin-bottom: 12px;
        cursor: pointer; transition: border-color .15s, background .15s;
    }
    .psy-option:hover { border-color: #BFDCD7; }
    .psy-option.selected { border-color: var(--brand); background: #EAF4F2; box-shadow: inset 4px 0 0 var(--brand); }
    .psy-option-input { margin-top: 4px; accent-color: var(--brand); }
    .psy-option-letter { width: 26px; height: 26px; border-radius: 7px; background: #EAF4F2; color: var(--brand-dark); font-weight: 800; font-size: 11px; display: grid; place-items: center; flex: none; }
    .psy-option.selected .psy-option-letter { background: var(--brand); color: #fff; }
    .psy-option-text { font-size: 14px; line-height: 1.5; }

    .psy-table { width: 100%; border-collapse: collapse; }
    .psy-table th { font-size: 10px; letter-spacing: .08em; text-transform: uppercase; color: var(--muted); padding: 10px 8px; border-bottom: 1px solid var(--line); text-align: center; }
    .psy-table th:first-child { text-align: left; }
    .psy-table td { padding: 15px 8px; border-bottom: 1px solid #E6E0D8; font-size: 13px; }
    .psy-table tr:last-child td { border-bottom: none; }
    .psy-radio-cell { text-align: center; width: 90px; }
    .psy-radio-hit { display: flex; align-items: center; justify-content: center; min-height: 44px; cursor: pointer; }
    .psy-disc-input { width: 18px; height: 18px; accent-color: var(--brand); cursor: pointer; }

    .psy-extra-row { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-top: 22px; flex-wrap: wrap; }
    .psy-flag { display: inline-flex; align-items: center; min-height: 44px; background: #fff; border: 1px solid var(--line); border-radius: 9px; padding: 8px 13px; font-size: 11px; font-weight: 700; color: #6E665F; cursor: pointer; }
    .psy-flag.on { border-color: #f59e0b; background: #fffbeb; color: #b45309; }
    .psy-hint { font-size: 10px; color: var(--muted); }

    .psy-nav-row { display: flex; justify-content: space-between; align-items: center; border-top: 1px solid var(--line); margin-top: 20px; padding-top: 18px; }
    .psy-btn { display: inline-flex; align-items: center; justify-content: center; min-height: 44px; border-radius: 9px; padding: 10px 18px; font-size: 12px; font-weight: 700; cursor: pointer; border: 1px solid var(--line); background: #fff; color: var(--ink); }
    .psy-btn.primary { background: var(--brand); border-color: var(--brand); color: #fff; }
    .psy-btn:disabled { opacity: .45; cursor: not-allowed; }

    .psy-submit-card { margin-top: 24px; border: 1px solid #BFDCD7; background: #EAF4F2; border-radius: 12px; text-align: center; padding: 18px; }
    .psy-submit-card p { margin: 0 0 12px; color: #6E665F; font-size: 12px; }
    .psy-submit { display: inline-flex; align-items: center; justify-content: center; min-height: 44px; background: var(--brand); border: 1px solid var(--brand); color: #fff; font-weight: 800; font-size: 14px; padding: 12px 38px; border-radius: 99px; cursor: pointer; box-shadow: 0 10px 20px rgba(31, 111, 107, .28); }
    .psy-submit:disabled { opacity: .5; cursor: not-allowed; }
    .psy-submit-card small { display: block; margin-top: 10px; font-weight: 700; font-size: 11px; color: var(--muted); }
    .psy-submit-card small.text-danger { color: #dc2626; }
    .psy-submit-card small.text-success { color: #15803d; }

    .psy-navpanel { background: #fff; border-left: 1px solid var(--line); padding: 24px 20px; }
    .psy-nav-head { display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; }
    .psy-nav-title { font-size: 10px; font-weight: 800; letter-spacing: .12em; color: var(--muted); }
    .psy-nav-close { display: none; align-items: center; justify-content: center; min-height: 44px; padding: 0 12px; background: none; border: none; color: var(--brand); font-size: 11px; font-weight: 800; cursor: pointer; }
    .psy-timer {
        background: #fff5f5; border: 1px solid #fecaca; color: #dc2626;
        font-family: var(--font-mono, "Fira Code", monospace); font-variant-numeric: tabular-nums;
        font-weight: 700; font-size: 22px;
        padding: 10px 14px; border-radius: 12px; text-align: center; letter-spacing: 2px; margin-bottom: 20px;
    }
    .psy-timer small { display: block; font-family: inherit; font-size: 9px; letter-spacing: .12em; color: #f87171; margin-top: 3px; }
    .psy-num-grid { display: grid; grid-template-columns: repeat(5, 1fr); gap: 8px; }
    .psy-num {
        aspect-ratio: 1; border-radius: 8px; border: 1px solid var(--line); background: #fff;
        color: #57504A; font-family: var(--font-mono, monospace); font-variant-numeric: tabular-nums;
        font-weight: 700; font-size: 11px; display: grid; place-items: center;
        position: relative; cursor: pointer; padding: 0;
    }
    .psy-num.done { background: #EAF4F2; border-color: #BFDCD7; color: var(--brand-dark); }
    .psy-num.active { background: var(--brand); border-color: var(--brand); color: #fff; box-shadow: 0 6px 14px rgba(31, 111, 107, .32); }
    .psy-num.flagged::after { content: ""; position: absolute; top: 3px; right: 3px; width: 6px; height: 6px; border-radius: 50%; background: #f59e0b; }
    .psy-legend { margin-top: 20px; padding-top: 14px; border-top: 1px solid var(--line); font-size: 10px; color: var(--muted); line-height: 1.9; }
    .psy-dot { width: 8px; height: 8px; border-radius: 3px; display: inline-block; margin-right: 7px; }

    .psy-mobile-bar { display: none; }
    .psy-backdrop { display: none; }

    @media (max-width: 1180px) {
        .psy-body { grid-template-columns: 230px minmax(0, 1fr) 260px; }
        .psy-main { padding: 20px; }
        .psy-card { padding: 22px; }
    }
    @media (max-width: 900px) {
        .psy-shell { border-radius: 0; border: none; }
        .psy-body { display: block; min-height: 0; }
        .psy-sidebar { display: none; }
        .psy-main { padding: 16px 14px 130px; }
        .psy-card { padding: 18px 16px; border-radius: 14px; }
        .psy-navpanel {
            position: fixed; left: 0; right: 0; bottom: 0; z-index: 1060;
            max-height: 82vh; overflow-y: auto; border-radius: 20px 20px 0 0;
            border-top: 1px solid var(--line); transform: translateY(105%); transition: transform .25s ease;
        }
        .psy-navpanel.open { transform: translateY(0); }
        .psy-nav-close { display: inline-flex; }
        .psy-num-grid { grid-template-columns: repeat(6, 1fr); }
        .psy-num { font-size: 12px; }
        .psy-backdrop { position: fixed; inset: 0; background: rgba(15, 23, 42, .45); z-index: 1050; display: none; }
        .psy-backdrop.open { display: block; }
        .psy-mobile-bar {
            display: flex; align-items: center; gap: 8px; position: fixed; left: 0; right: 0; bottom: 0;
            background: #fff; border-top: 1px solid var(--line); padding: 10px 14px calc(10px + env(safe-area-inset-bottom));
            z-index: 1040; box-shadow: 0 -6px 18px rgba(15, 23, 42, .06);
        }
        .psy-mobile-meta { display: grid; font-family: var(--font-mono, monospace); font-variant-numeric: tabular-nums; font-size: 11px; font-weight: 700; color: #dc2626; min-width: 66px; }
        .psy-mobile-meta span:last-child { color: var(--muted); }
        .psy-mobile-bar .psy-btn { flex: 1; padding: 11px 8px; }
        .psy-mobile-bar .psy-submit { padding: 11px 16px; font-size: 12px; }
        .psy-option { padding: 14px; }
        .psy-table th, .psy-table td { padding-left: 3px; padding-right: 3px; font-size: 12px; }
        .psy-radio-cell { width: 52px; }
        .psy-hint { display: none; }
    }

    body.test-shell .content { padding: 0; background: var(--dash-surface); }
    body.test-shell .content > .container-fluid { padding: 20px var(--shell-pad) 32px; }
    @media (max-width: 600px) {
        body.test-shell .content > .container-fluid { padding: 16px var(--shell-pad) 24px; }
    }

    .psy-timeout-overlay {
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
    .psy-timeout-card {
        width: 100%;
        max-width: 400px;
        padding: 24px 22px;
        border: 1px solid var(--brand-line);
        border-top: 3px solid var(--brand);
        border-radius: 12px;
        background: #ffffff;
        text-align: center;
        box-shadow: 0 12px 28px rgba(36, 33, 30, 0.16);
    }
    .psy-timeout-spinner {
        width: 34px;
        height: 34px;
        margin: 0 auto 14px;
        border: 3px solid var(--brand-soft);
        border-top-color: var(--brand);
        border-radius: 50%;
        animation: psy-spin 0.8s linear infinite;
    }
    .psy-timeout-title { margin: 0; font-size: 17px; font-weight: 700; color: var(--ink); }
    .psy-timeout-copy { margin: 6px 0 0; font-size: 13px; color: var(--muted); line-height: 1.45; }
    @keyframes psy-spin { to { transform: rotate(360deg); } }
</style>

<div class="psy-shell">
    <header class="psy-header">
        <div class="psy-brand">
            <span class="psy-logo" aria-hidden="true">
                <x-ui.brand-mark />
            </span>
            <div class="psy-brand-text">
                <span class="psy-brand-name">PSIKOLOGITEST</span>
                <span class="psy-brand-sub">Sistem Penilaian Psikologi Perusahaan</span>
            </div>
        </div>
        <div class="psy-user">
            <div class="psy-user-text">
                <strong>{{ Auth::user()->name }}</strong>
                <small>{{ Auth::user()->email }}</small>
            </div>
            <span class="psy-avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span>
        </div>
    </header>

    <div class="psy-body">
        <aside class="psy-sidebar">
            <div class="psy-side-title">DAFTAR SUB-TES</div>
            @foreach($assignments as $item)
                @php
                    $isCurrent = $item->id === $currentAssignmentId;
                    $statusText = $isCurrent ? 'Aktif' : ($item->status === 'completed' ? 'Selesai' : 'Menunggu');
                @endphp
                <div class="psy-side-item {{ $isCurrent ? 'active' : '' }}">
                    <span class="psy-side-icon">{{ strtoupper(substr($item->test_type, 0, 1)) }}</span>
                    <span class="psy-side-name">{{ $item->label() }}</span>
                    <span class="psy-side-status">{{ $statusText }}</span>
                </div>
            @endforeach
            <a href="{{ route('test.index') }}" class="psy-side-back">&larr; Kembali ke daftar tes</a>
        </aside>

        <main class="psy-main">
            <div class="psy-progress-strip">
                <div class="psy-progress-top">
                    <span id="psyProgressText">0 / {{ $totalQuestions }} Soal Terisi</span>
                    <span id="psySaveBadge" class="psy-save">&#10003; Tersimpan</span>
                </div>
                <div class="psy-progress"><i id="psyProgressBar"></i></div>
            </div>

            <div class="psy-card">
                <div class="psy-q-label">SOAL NOMOR <span id="psyCurrent">1</span> / {{ $totalQuestions }}</div>
                <p class="psy-q-desc">
                    @if($isDisc)
                        Pilih satu pernyataan yang paling menggambarkan dan paling tidak menggambarkan diri Anda. P dan K tidak boleh sama.
                    @else
                        Pilih pernyataan yang paling sesuai dengan Anda. Jawaban tersimpan otomatis.
                    @endif
                </p>

                @foreach($questions as $index => $question)
                    @php
                        $number = (int) $question->question_number;
                        $saved = $result->answers[$number] ?? null;
                    @endphp
                    <div class="psy-question" data-index="{{ $index }}" data-number="{{ $number }}" @if($index > 0) style="display:none;" @endif>
                        @if($isDisc)
                            <table class="psy-table">
                                <thead>
                                    <tr>
                                        <th>Pernyataan</th>
                                        <th>Paling<br>(Most)</th>
                                        <th>Kurang<br>(Least)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach(($question->question_text ?? []) as $optionIndex => $text)
                                        @php $row = $optionIndex + 1; @endphp
                                        <tr>
                                            <td>{{ $text }}</td>
                                            <td class="psy-radio-cell">
                                                <label class="psy-radio-hit">
                                                    <input type="radio" class="psy-disc-input" name="psy-p-{{ $number }}"
                                                           value="{{ $row }}" data-number="{{ $number }}" data-field="p" data-row="{{ $row }}"
                                                           @if((int) ($saved['p'] ?? 0) === $row) checked @endif>
                                                </label>
                                            </td>
                                            <td class="psy-radio-cell">
                                                <label class="psy-radio-hit">
                                                    <input type="radio" class="psy-disc-input" name="psy-k-{{ $number }}"
                                                           value="{{ $row }}" data-number="{{ $number }}" data-field="k" data-row="{{ $row }}"
                                                           @if((int) ($saved['k'] ?? 0) === $row) checked @endif>
                                                </label>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        @else
                            <label class="psy-option {{ $saved === 'a' ? 'selected' : '' }}" data-number="{{ $number }}" data-value="a">
                                <input type="radio" class="psy-option-input" name="psy-answer-{{ $number }}" value="a"
                                       data-number="{{ $number }}" @if($saved === 'a') checked @endif>
                                <span class="psy-option-letter">A</span>
                                <span class="psy-option-text">{{ $question->option_a }}</span>
                            </label>
                            <label class="psy-option {{ $saved === 'b' ? 'selected' : '' }}" data-number="{{ $number }}" data-value="b">
                                <input type="radio" class="psy-option-input" name="psy-answer-{{ $number }}" value="b"
                                       data-number="{{ $number }}" @if($saved === 'b') checked @endif>
                                <span class="psy-option-letter">B</span>
                                <span class="psy-option-text">{{ $question->option_b }}</span>
                            </label>
                        @endif
                    </div>
                @endforeach

                <div class="psy-extra-row">
                    <button type="button" id="psyFlagButton" class="psy-flag">&#9873; Tandai untuk ditinjau</button>
                    <span class="psy-hint">
                        @if($isDisc)
                            Gunakan panel nomor untuk berpindah soal
                        @else
                            Keyboard: A / B untuk menjawab, &larr; / &rarr; untuk pindah soal
                        @endif
                    </span>
                </div>

                <div class="psy-nav-row">
                    <button type="button" id="psyPrev" class="psy-btn secondary">&larr; Sebelumnya</button>
                    <button type="button" id="psyNext" class="psy-btn primary">Berikutnya &rarr;</button>
                </div>

                <div class="psy-submit-card">
                    <p>Periksa kembali jawaban Anda, lalu kumpulkan di tombol ini.</p>
                    <button type="button" id="psychSubmitButton" class="psy-submit psych-submit">Kumpulkan Jawaban</button>
                    <small id="psyRemainingLabel">Memeriksa jawaban...</small>
                </div>
            </div>
        </main>

        <aside class="psy-navpanel" id="psyNavPanel">
            <div class="psy-nav-head">
                <span class="psy-nav-title">NAVIGASI SOAL</span>
                <button type="button" id="psyNavClose" class="psy-nav-close">Tutup &times;</button>
            </div>
            <div class="psy-timer">
                <span id="psyTimer">{{ gmdate('i:s', $remainingSeconds) }}</span>
                <small>SISA WAKTU</small>
            </div>
            <div class="psy-num-grid" id="psyNav"></div>
            <div class="psy-legend">
                <div><i class="psy-dot" style="background:#1F6F6B"></i>Sedang dibuka</div>
                <div><i class="psy-dot" style="background:#BFDCD7"></i>Sudah dijawab</div>
                <div><i class="psy-dot" style="background:#E6E0D8"></i>Belum dijawab</div>
                <div><i class="psy-dot" style="background:#f59e0b"></i>Ditandai untuk ditinjau</div>
            </div>
        </aside>
    </div>

    <div class="psy-mobile-bar">
        <div class="psy-mobile-meta">
            <span id="psyTimerMobile">{{ gmdate('i:s', $remainingSeconds) }}</span>
            <span id="psyMobileProgress">0 / {{ $totalQuestions }}</span>
        </div>
        <button type="button" id="psyNavToggle" class="psy-btn secondary">Daftar soal</button>
        <button type="button" id="psySubmitMobile" class="psy-submit psych-submit">Kumpulkan</button>
    </div>
    <div class="psy-backdrop" id="psyBackdrop"></div>
</div>

<div id="psyTimeoutOverlay" class="psy-timeout-overlay" role="status" aria-live="assertive" style="display: none;">
    <div class="psy-timeout-card">
        <div class="psy-timeout-spinner" aria-hidden="true"></div>
        <h2 class="psy-timeout-title">Waktu Pengerjaan Habis</h2>
        <p class="psy-timeout-copy">Sedang menyimpan jawaban Anda dan mengarahkan ke halaman status tes...</p>
    </div>
</div>

<!-- Dialog validasi / konfirmasi -->
<div id="psychDialog" class="modal" tabindex="-1" role="dialog" aria-modal="true"
     style="display: none; background-color: rgba(0, 0, 0, .55); z-index: 2000;">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content shadow-lg" style="border: 1px solid var(--color-border, #E6E0D8); border-top: 3px solid var(--color-primary, #1F6F6B); border-radius: 12px; overflow: hidden;">
            <div class="modal-header" style="background: #FFFFFF; border-bottom: 1px solid var(--color-border, #E6E0D8);">
                <h5 class="modal-title" id="psychDialogTitle" style="font-family: var(--font-heading, sans-serif); font-weight: 700; color: var(--color-ink, #24211E);">Perhatian</h5>
                <button type="button" class="close" id="psychDialogClose" aria-label="Tutup">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" id="psychDialogBody" style="color: var(--color-ink, #24211E); font-size: 14px;"></div>
            <div class="modal-footer" style="background: var(--color-surface, #FBFAF8); border-top: 1px solid var(--color-border, #E6E0D8);">
                <button type="button" class="btn btn-outline-secondary" id="psychDialogCancel">Tutup</button>
                <button type="button" class="btn btn-primary" id="psychDialogConfirm" style="background: var(--color-primary, #1F6F6B); border-color: var(--color-primary, #1F6F6B);">OK</button>
            </div>
        </div>
    </div>
</div>

<script>
(function () {
    const answers = @json(!empty($result->answers) ? $result->answers : new \stdClass());
    const questions = Array.from(document.querySelectorAll('.psy-question'));
    const isDisc = @json($isDisc);
    const flagKey = @json($flagStorageKey);
    const total = questions.length;
    let flags = [];
    try { flags = JSON.parse(localStorage.getItem(flagKey) || '[]'); } catch (error) { flags = []; }

    let index = 0;
    let remaining = {{ (int) $remainingSeconds }};
    const deadlineMs = Date.now() + (remaining * 1000);
    let timerId = null;
    let expired = false;
    let submitting = false;
    let dialogAction = null;

    const currentLabel = document.getElementById('psyCurrent');
    const progressText = document.getElementById('psyProgressText');
    const progressBar = document.getElementById('psyProgressBar');
    const saveBadge = document.getElementById('psySaveBadge');
    const timerLabel = document.getElementById('psyTimer');
    const timerMobile = document.getElementById('psyTimerMobile');
    const mobileProgress = document.getElementById('psyMobileProgress');
    const remainingLabel = document.getElementById('psyRemainingLabel');
    const prevButton = document.getElementById('psyPrev');
    const nextButton = document.getElementById('psyNext');
    const flagButton = document.getElementById('psyFlagButton');
    const navPanel = document.getElementById('psyNavPanel');
    const navGrid = document.getElementById('psyNav');
    const backdrop = document.getElementById('psyBackdrop');
    const submitButtons = Array.from(document.querySelectorAll('.psych-submit'));

    const dialog = document.getElementById('psychDialog');
    const timeoutOverlay = document.getElementById('psyTimeoutOverlay');
    const dialogTitle = document.getElementById('psychDialogTitle');
    const dialogBody = document.getElementById('psychDialogBody');
    const dialogCancel = document.getElementById('psychDialogCancel');
    const dialogConfirm = document.getElementById('psychDialogConfirm');

    function formatTime(seconds) {
        return String(Math.floor(seconds / 60)).padStart(2, '0') + ':' + String(seconds % 60).padStart(2, '0');
    }

    function setSaveState(state) {
        saveBadge.className = 'psy-save' + (state === 'saving' ? ' saving' : state === 'fail' ? ' fail' : '');
        if (state === 'saving') {
            saveBadge.textContent = 'Menyimpan…';
        } else if (state === 'fail') {
            saveBadge.textContent = '! Belum tersimpan';
        } else {
            const now = new Date();
            saveBadge.textContent = '\u2713 Tersimpan ' + String(now.getHours()).padStart(2, '0') + ':' + String(now.getMinutes()).padStart(2, '0');
        }
    }

    function isAnswered(value) {
        if (value === undefined || value === null || value === '') {
            return false;
        }
        if (typeof value === 'object') {
            return Boolean(value.p) && Boolean(value.k);
        }
        return true;
    }

    function currentNumber() {
        return Number(questions[index].dataset.number);
    }

    function answeredCount() {
        return Object.values(answers).filter(isAnswered).length;
    }

    function missingQuestions() {
        return questions
            .filter(function (question) { return !isAnswered(answers[question.dataset.number]); })
            .map(function (question) { return Number(question.dataset.number); });
    }

    function updateProgress() {
        const answered = answeredCount();
        const missing = total - answered;
        const percent = total ? Math.round((answered / total) * 100) : 0;

        progressText.textContent = answered + ' / ' + total + ' Soal Terisi';
        progressBar.style.width = percent + '%';
        mobileProgress.textContent = answered + ' / ' + total;
        remainingLabel.textContent = missing > 0
            ? missing + ' soal belum terisi'
            : 'Semua soal terisi, siap dikumpulkan';
        remainingLabel.classList.toggle('text-danger', missing > 0);
        remainingLabel.classList.toggle('text-success', missing === 0);
    }

    function buildNav() {
        questions.forEach(function (question, position) {
            const button = document.createElement('button');
            button.type = 'button';
            button.className = 'psy-num';
            button.dataset.index = position;
            button.dataset.number = question.dataset.number;
            button.textContent = question.dataset.number;
            navGrid.appendChild(button);
        });
    }

    function refreshNav() {
        Array.from(navGrid.children).forEach(function (button) {
            const position = Number(button.dataset.index);
            const number = button.dataset.number;
            let className = 'psy-num';

            if (position === index) {
                className += ' active';
            } else if (isAnswered(answers[number])) {
                className += ' done';
            }
            if (flags.map(String).includes(String(number))) {
                className += ' flagged';
            }

            button.className = className;
            button.title = flags.map(String).includes(String(number)) ? 'Nomor ' + number + ' — ditandai' : 'Nomor ' + number;
        });
    }

    function updateFlagButton() {
        const marked = flags.map(String).includes(String(currentNumber()));
        flagButton.classList.toggle('on', marked);
        flagButton.setAttribute('aria-pressed', marked ? 'true' : 'false');
        flagButton.innerHTML = marked ? '&#9873; DITANDAI — klik untuk hapus' : '&#9873; Tandai untuk ditinjau';
    }

    function show(position) {
        index = Math.max(0, Math.min(position, total - 1));

        questions.forEach(function (question, i) {
            question.style.display = i === index ? '' : 'none';
        });

        currentLabel.textContent = index + 1;
        prevButton.disabled = index === 0;
        nextButton.disabled = index === total - 1;
        refreshNav();
        updateFlagButton();
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    function openSheet() {
        navPanel.classList.add('open');
        backdrop.classList.add('open');
    }

    function closeSheet() {
        navPanel.classList.remove('open');
        backdrop.classList.remove('open');
    }

    function openDialog(title, body, confirmLabel, confirmClass, action, cancelLabel) {
        dialogTitle.textContent = title;
        dialogBody.innerHTML = '';
        if (typeof body === 'string') {
            dialogBody.innerHTML = body;
        } else {
            dialogBody.appendChild(body);
        }
        dialogCancel.textContent = cancelLabel || 'Tutup';
        dialogConfirm.textContent = confirmLabel;
        dialogConfirm.className = 'btn ' + confirmClass;
        dialogAction = action || null;
        dialog.style.display = 'block';
        document.body.classList.add('modal-open');
        dialogConfirm.focus();
    }

    function closeDialog() {
        dialog.style.display = 'none';
        document.body.classList.remove('modal-open');
        dialogAction = null;
    }

    function textBody(text) {
        const element = document.createElement('p');
        element.className = 'mb-0';
        element.textContent = text;
        return element;
    }

    function autosave() {
        if (submitting || expired) { return; }
        setSaveState('saving');

        fetch('{{ route('test.' . $testType . '.autosave', $assignment) }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: JSON.stringify({ answers: answers })
        })
        .then(function (response) {
            if (!response.ok) { throw new Error('HTTP ' + response.status); }
            return response.json();
        })
        .then(function (data) {
            if (data.completed) {
                setSaveState('ok');
                return;
            }
            setSaveState(data.success ? 'ok' : 'fail');
        })
        .catch(function () {
            setSaveState('fail');
        });
    }

    function selectOption(number, value) {
        if (submitting || expired) { return; }
        answers[number] = value;

        const question = questions.find(function (item) { return Number(item.dataset.number) === number; });
        if (question) {
            question.querySelectorAll('.psy-option').forEach(function (label) {
                label.classList.toggle('selected', label.dataset.value === value);
            });
        }

        updateProgress();
        refreshNav();
        autosave();
    }

    function selectDisc(number, field, row, input) {
        if (submitting || expired) { return; }
        const current = (answers[number] && typeof answers[number] === 'object') ? answers[number] : {};
        const otherField = field === 'p' ? 'k' : 'p';

        if (Number(current[otherField]) === row) {
            input.checked = false;
            openDialog(
                'Pilihan tidak valid',
                textBody('Pernyataan yang sama tidak boleh dipilih sebagai Paling sekaligus Kurang. Pilih baris lain.'),
                'Tutup',
                'btn-warning',
                null,
                'Tutup'
            );
            return;
        }

        current[field] = row;
        answers[number] = current;
        updateProgress();
        refreshNav();
        autosave();
    }

    document.querySelectorAll('.psy-option-input').forEach(function (input) {
        input.addEventListener('change', function (event) {
            selectOption(Number(event.target.dataset.number), event.target.value);
        });
    });

    document.querySelectorAll('.psy-disc-input').forEach(function (input) {
        input.addEventListener('change', function (event) {
            selectDisc(
                Number(event.target.dataset.number),
                event.target.dataset.field,
                Number(event.target.value),
                event.target
            );
        });
    });

    navGrid.addEventListener('click', function (event) {
        const button = event.target.closest('.psy-num');
        if (!button || !navGrid.contains(button)) { return; }
        show(Number(button.dataset.index));
        closeSheet();
    });

    prevButton.addEventListener('click', function () { show(index - 1); });
    nextButton.addEventListener('click', function () { show(index + 1); });

    flagButton.addEventListener('click', function () {
        const number = String(currentNumber());
        if (flags.map(String).includes(number)) {
            flags = flags.filter(function (item) { return String(item) !== number; });
        } else {
            flags.push(Number(number));
        }
        localStorage.setItem(flagKey, JSON.stringify(flags));
        refreshNav();
        updateFlagButton();
    });

    document.getElementById('psyNavToggle').addEventListener('click', openSheet);
    document.getElementById('psyNavClose').addEventListener('click', closeSheet);
    backdrop.addEventListener('click', closeSheet);

    function showTimeoutOverlay(visible) {
        if (timeoutOverlay) {
            timeoutOverlay.style.display = visible ? 'flex' : 'none';
        }
    }

    function submitAnswers() {
        if (submitting) { return; }

        submitting = true;
        submitButtons.forEach(function (button) { button.disabled = true; });
        closeDialog();
        setSaveState('saving');
        if (expired) {
            showTimeoutOverlay(true);
        }

        const minDisplay = expired
            ? new Promise(function (resolve) { setTimeout(resolve, 900); })
            : Promise.resolve();

        const submitRequest = fetch('{{ route('test.' . $testType . '.submit', $assignment) }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: JSON.stringify({ answers: answers })
        })
        .then(function (response) {
            return response.json().catch(function () {
                throw new Error('HTTP ' + response.status);
            }).then(function (data) {
                return { ok: response.ok, data: data };
            });
        });

        Promise.all([submitRequest, minDisplay])
        .then(function (results) {
            const result = results[0];
            const data = result.data || {};
            if (result.ok && data.success) {
                window.location.href = data.redirect;
                return;
            }

            showTimeoutOverlay(false);
            submitting = false;
            if (!expired) {
                submitButtons.forEach(function (button) { button.disabled = false; });
            }
            setSaveState('fail');
            openDialog(
                'Jawaban belum bisa dikumpulkan',
                textBody(data.message || 'Periksa kembali jawaban Anda.'),
                expired ? 'Coba Lagi' : 'Tutup',
                'btn-warning',
                expired ? submitAnswers : null,
                'Tutup'
            );
        })
        .catch(function () {
            showTimeoutOverlay(false);
            submitting = false;
            if (!expired) {
                submitButtons.forEach(function (button) { button.disabled = false; });
            }
            setSaveState('fail');
            openDialog(
                'Gagal menyimpan jawaban',
                textBody('Koneksi terputus. Jawaban tersimpan di browser, silakan coba lagi.'),
                'Coba Lagi',
                'btn-warning',
                submitAnswers,
                'Tutup'
            );
        });
    }

    function handleSubmitClick() {
        if (submitting) { return; }

        const missing = missingQuestions();

        if (missing.length > 0) {
            const badges = missing.slice(0, 24).map(function (number) {
                return '<span class="badge badge-danger mr-1 mb-1">' + number + '</span>';
            }).join('');

            openDialog(
                'Ada soal yang belum diisi',
                '<p class="mb-2">Semua soal wajib diisi sebelum dikumpulkan. Masih ada <strong>'
                    + missing.length + ' soal</strong> yang belum lengkap:</p><div>' + badges + '</div>'
                    + (missing.length > 24 ? '<p class="text-muted mt-2 mb-0">… dan soal lainnya.</p>' : ''),
                'Ke Soal ' + missing[0],
                'btn-primary',
                function () {
                    closeDialog();
                    const position = questions.findIndex(function (question) {
                        return Number(question.dataset.number) === missing[0];
                    });
                    show(position >= 0 ? position : missing[0] - 1);
                },
                'Periksa Lagi'
            );
            return;
        }

        openDialog(
            'Kumpulkan jawaban sekarang?',
            '<p class="mb-0">Semua <strong>' + total + ' soal</strong> sudah terisi. '
                + 'Setelah dikumpulkan, jawaban tidak dapat diubah. Yakin ingin melanjutkan?</p>',
            'Ya, Kumpulkan',
            'btn-success',
            submitAnswers,
            'Periksa Lagi'
        );
    }

    submitButtons.forEach(function (button) {
        button.addEventListener('click', handleSubmitClick);
    });

    dialogCancel.addEventListener('click', closeDialog);
    document.getElementById('psychDialogClose').addEventListener('click', closeDialog);
    dialogConfirm.addEventListener('click', function () {
        if (dialogAction) { dialogAction(); } else { closeDialog(); }
    });
    dialog.addEventListener('click', function (event) {
        if (event.target === dialog) { closeDialog(); }
    });

    document.addEventListener('keydown', function (event) {
        if (submitting || dialog.style.display === 'block') { return; }

        const tag = event.target.tagName;
        if (tag === 'INPUT' || tag === 'SELECT' || tag === 'TEXTAREA') { return; }

        if (event.key === 'ArrowRight') {
            event.preventDefault();
            show(index + 1);
            return;
        }
        if (event.key === 'ArrowLeft') {
            event.preventDefault();
            show(index - 1);
            return;
        }

        if (!isDisc && (event.key === 'a' || event.key === 'A')) {
            event.preventDefault();
            const number = currentNumber();
            const input = document.querySelector('.psy-option-input[data-number="' + number + '"][value="a"]');
            if (input) { input.checked = true; selectOption(number, 'a'); }
        }
        if (!isDisc && (event.key === 'b' || event.key === 'B')) {
            event.preventDefault();
            const number = currentNumber();
            const input = document.querySelector('.psy-option-input[data-number="' + number + '"][value="b"]');
            if (input) { input.checked = true; selectOption(number, 'b'); }
        }
    });

    window.addEventListener('offline', function () { setSaveState('fail'); });

    function disableAllInputs() {
        document.querySelectorAll('.psy-option-input, .psy-disc-input').forEach(function (input) {
            input.disabled = true;
        });
    }

    function tick() {
        remaining = Math.max(0, Math.ceil((deadlineMs - Date.now()) / 1000));
        const formatted = formatTime(remaining);
        timerLabel.textContent = formatted;
        timerMobile.textContent = formatted;

        if (remaining <= 0) {
            expired = true;
            if (timerId !== null) {
                clearInterval(timerId);
                timerId = null;
            }
            disableAllInputs();
            submitAnswers();
        }
    }

    buildNav();
    updateProgress();
    show(0);

    if (remaining > 0) {
        timerLabel.textContent = formatTime(remaining);
        timerMobile.textContent = formatTime(remaining);
        timerId = window.setInterval(tick, 1000);
    } else {
        tick();
    }
})();
</script>
