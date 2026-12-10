<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>PSIKOLOGITEST &mdash; Sistem Penilaian Psikologi Perusahaan</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Fira+Code:wght@500;600;700&family=Lexend:wght@500;600;700&family=Source+Sans+3:wght@400;600;700&display=swap" rel="stylesheet">
    @include('partials.design-tokens')
    <style>
        :root {
            --max: 1160px;
        }
        *, *::before, *::after { box-sizing: border-box; }
        body {
            margin: 0;
            background: var(--color-surface);
            color: var(--color-ink);
            font-family: var(--font-body);
            line-height: 1.55;
            -webkit-font-smoothing: antialiased;
        }
        a:focus-visible, button:focus-visible {
            outline: 2px solid var(--color-primary-strong);
            outline-offset: 2px;
        }

        @keyframes wFadeUp {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Topbar */
        .w-nav {
            position: sticky;
            top: 0;
            z-index: 50;
            background: var(--color-card);
            border-bottom: 1px solid var(--color-border);
        }
        .w-nav-inner {
            max-width: var(--max);
            margin: 0 auto;
            padding: 10px clamp(16px, 3vw, 24px);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
        }
        .w-brand {
            display: inline-flex;
            align-items: center;
            gap: 11px;
            text-decoration: none;
            color: var(--color-ink);
            min-height: 44px;
        }
        .w-brand-mark {
            width: 36px;
            height: 36px;
            border-radius: 9px;
            background: var(--color-primary);
            color: #FFFFFF;
            display: grid;
            place-items: center;
            flex: none;
        }
        .w-brand-text {
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .w-brand-title {
            font-family: var(--font-heading);
            font-size: 15px;
            font-weight: 700;
            letter-spacing: 0.12em;
            line-height: 1.2;
        }
        .w-brand-sub {
            font-size: 11.5px;
            color: var(--color-muted);
        }
        .w-nav-actions {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        /* Buttons */
        .w-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            min-height: 44px;
            padding: 0 18px;
            border-radius: var(--radius-control);
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            border: 1px solid var(--color-border);
            background: var(--color-card);
            color: var(--color-ink);
            cursor: pointer;
            transition: background-color 0.16s ease, border-color 0.16s ease, color 0.16s ease, transform 0.14s ease;
        }
        .w-btn:hover {
            background: var(--color-primary-soft);
            border-color: var(--color-primary-line);
            color: var(--color-primary-strong);
            transform: translateY(-1px);
        }
        .w-btn-primary {
            background: var(--color-primary);
            border-color: var(--color-primary);
            color: #FFFFFF;
        }
        .w-btn-primary:hover {
            background: var(--color-primary-hover);
            border-color: var(--color-primary-hover);
            color: #FFFFFF;
        }

        /* Hero */
        .w-hero {
            max-width: var(--max);
            margin: 0 auto;
            padding: clamp(30px, 5.5vw, 64px) clamp(16px, 3vw, 24px) clamp(32px, 5vw, 56px);
            display: grid;
            grid-template-columns: minmax(0, 1.08fr) minmax(0, 0.92fr);
            gap: clamp(24px, 4vw, 48px);
            align-items: center;
            animation: wFadeUp 0.3s cubic-bezier(.22, 1, .36, 1) both;
        }
        .w-kicker {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 4px 11px;
            border-radius: 6px;
            background: var(--color-primary-soft);
            border: 1px solid var(--color-primary-line);
            color: var(--color-primary-strong);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            margin-bottom: 14px;
        }
        .w-hero h1 {
            margin: 0 0 14px;
            font-family: var(--font-heading);
            font-size: clamp(27px, 3.8vw, 40px);
            font-weight: 700;
            line-height: 1.16;
            letter-spacing: -0.015em;
            color: var(--color-ink);
        }
        .w-hero p.w-lead {
            margin: 0 0 24px;
            font-size: clamp(15px, 1.7vw, 17px);
            color: var(--color-muted);
            max-width: 540px;
        }
        .w-cta-row {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }
        .w-specs {
            margin-top: 26px;
            padding-top: 18px;
            border-top: 1px solid var(--color-border);
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 12px;
        }
        .w-spec-item strong {
            display: block;
            font-family: var(--font-mono);
            font-variant-numeric: tabular-nums;
            font-size: 14px;
            font-weight: 700;
            color: var(--color-primary-strong);
        }
        .w-spec-item span {
            display: block;
            font-size: 12.5px;
            color: var(--color-muted);
            margin-top: 2px;
        }

        /* Hero Right Preview Card */
        .w-preview {
            background: var(--color-card);
            border: 1px solid var(--color-border);
            border-top: 3px solid var(--color-primary);
            border-radius: var(--radius-card);
            padding: 18px 20px;
            box-shadow: 0 8px 24px rgba(36, 33, 30, 0.05);
        }
        .w-preview-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            padding-bottom: 12px;
            margin-bottom: 12px;
            border-bottom: 1px solid var(--color-border);
        }
        .w-preview-head strong {
            font-family: var(--font-heading);
            font-size: 14.5px;
            color: var(--color-ink);
        }
        .w-preview-badge {
            font-family: var(--font-mono);
            font-variant-numeric: tabular-nums;
            font-size: 11px;
            font-weight: 600;
            color: var(--color-primary-strong);
            background: var(--color-primary-soft);
            border: 1px solid var(--color-primary-line);
            padding: 3px 9px;
            border-radius: 6px;
        }
        .w-mod-list {
            display: grid;
            gap: 9px;
        }
        .w-mod-item {
            display: grid;
            grid-template-columns: 30px minmax(0, 1fr) auto;
            align-items: start;
            gap: 11px;
            padding: 11px 12px;
            border: 1px solid var(--color-border);
            border-radius: var(--radius-control);
            background: var(--color-surface);
        }
        .w-mod-num {
            width: 30px;
            height: 30px;
            border-radius: 7px;
            background: var(--color-card);
            border: 1px solid var(--color-primary-line);
            color: var(--color-primary-strong);
            font-family: var(--font-mono);
            font-variant-numeric: tabular-nums;
            font-size: 11.5px;
            font-weight: 700;
            display: grid;
            place-items: center;
        }
        .w-mod-item strong {
            display: block;
            font-family: var(--font-heading);
            font-size: 13.5px;
            color: var(--color-ink);
            line-height: 1.3;
        }
        .w-mod-item small {
            display: block;
            font-size: 12.5px;
            color: var(--color-muted);
            margin-top: 2px;
            line-height: 1.4;
        }
        .w-mod-meta {
            flex-shrink: 0;
            text-align: right;
            font-family: var(--font-mono);
            font-variant-numeric: tabular-nums;
            font-size: 11px;
            font-weight: 600;
            color: var(--color-primary-strong);
            background: var(--color-primary-soft);
            padding: 3px 8px;
            border-radius: 6px;
            white-space: nowrap;
        }
        .w-preview-foot {
            margin: 12px 0 0;
            padding-top: 10px;
            border-top: 1px solid var(--color-border);
            font-size: 12px;
            color: var(--color-muted);
            display: flex;
            align-items: center;
            gap: 7px;
        }

        /* Sections */
        .w-section {
            border-top: 1px solid var(--color-border);
            background: var(--color-card);
        }
        .w-section--surface {
            background: var(--color-surface);
        }
        .w-section-inner {
            max-width: var(--max);
            margin: 0 auto;
            padding: clamp(32px, 5vw, 50px) clamp(16px, 3vw, 24px);
        }
        .w-section-head {
            margin-bottom: 22px;
            max-width: 680px;
        }
        .w-section-kicker {
            margin: 0 0 6px;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: var(--color-primary-strong);
        }
        .w-section-head h2 {
            margin: 0 0 6px;
            font-family: var(--font-heading);
            font-size: clamp(20px, 2.5vw, 25px);
            font-weight: 700;
            color: var(--color-ink);
        }
        .w-section-head p {
            margin: 0;
            font-size: 14.5px;
            color: var(--color-muted);
        }

        /* Workflow Steps */
        .w-step-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
        }
        .w-step-card {
            padding: 18px 20px;
            border: 1px solid var(--color-border);
            border-radius: 10px;
            background: var(--color-surface);
        }
        .w-step-tag {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 3px 9px;
            border-radius: 6px;
            background: var(--color-primary-soft);
            border: 1px solid var(--color-primary-line);
            color: var(--color-primary-strong);
            font-family: var(--font-mono);
            font-variant-numeric: tabular-nums;
            font-size: 11px;
            font-weight: 700;
            margin-bottom: 12px;
        }
        .w-step-card h3 {
            margin: 0 0 6px;
            font-family: var(--font-heading);
            font-size: 15.5px;
            font-weight: 700;
            color: var(--color-ink);
        }
        .w-step-card p {
            margin: 0;
            font-size: 13.5px;
            color: var(--color-muted);
        }

        /* Features */
        .w-feat-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
        }
        .w-feat-card {
            padding: 18px 20px;
            border: 1px solid var(--color-border);
            border-radius: 10px;
            background: var(--color-card);
        }
        .w-feat-icon {
            width: 38px;
            height: 38px;
            border-radius: 8px;
            background: var(--color-primary-soft);
            border: 1px solid var(--color-primary-line);
            color: var(--color-primary-strong);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            margin-bottom: 12px;
        }
        .w-feat-card h3 {
            margin: 0 0 6px;
            font-family: var(--font-heading);
            font-size: 15.5px;
            font-weight: 700;
            color: var(--color-ink);
        }
        .w-feat-card p {
            margin: 0;
            font-size: 13.5px;
            color: var(--color-muted);
        }

        /* Footer */
        .w-footer {
            border-top: 1px solid var(--color-border);
            background: var(--color-card);
            padding: 18px clamp(16px, 3vw, 24px);
            font-size: 13px;
            color: var(--color-muted);
        }
        .w-footer-inner {
            max-width: var(--max);
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
        }
        .w-footer-links {
            display: flex;
            align-items: center;
            gap: 16px;
        }
        .w-footer-links a {
            color: var(--color-primary-strong);
            font-weight: 600;
            text-decoration: none;
        }
        .w-footer-links a:hover {
            text-decoration: underline;
        }

        @media (max-width: 900px) {
            .w-hero { grid-template-columns: 1fr; }
        }
        @media (max-width: 767.98px) {
            .w-step-grid,
            .w-feat-grid,
            .w-specs { grid-template-columns: 1fr; }
            .w-nav-actions { width: 100%; }
            .w-nav-actions .w-btn { flex: 1 1 auto; }
            .w-cta-row .w-btn { flex: 1 1 100%; }
            .w-mod-item { grid-template-columns: 28px minmax(0, 1fr); }
            .w-mod-meta {
                grid-column: 2;
                justify-self: start;
                margin-top: 4px;
            }
            .w-footer-inner {
                flex-direction: column;
                text-align: center;
            }
        }
        @media (prefers-reduced-motion: reduce) {
            .w-hero { animation: none; }
            .w-btn { transition: none; transform: none; }
        }
    </style>
</head>
<body>
    @php
        $availableTests = collect(config('tests', []))
            ->filter(fn ($item) => !empty($item['available']))
            ->values();
    @endphp

    <header class="w-nav">
        <div class="w-nav-inner">
            <a href="{{ url('/') }}" class="w-brand">
                <span class="w-brand-mark" aria-hidden="true">
                    <x-ui.brand-mark />
                </span>
                <span class="w-brand-text">
                    <span class="w-brand-title">PSIKOLOGITEST</span>
                    <span class="w-brand-sub">Sistem Penilaian Psikologi Perusahaan</span>
                </span>
            </a>

            @if (Route::has('login'))
                <nav class="w-nav-actions" aria-label="Akses akun">
                    @auth
                        @php
                            $dashUrl = (Auth::user()->isAdmin() || Auth::user()->isHR())
                                ? route('admin.dashboard')
                                : url('/home');
                        @endphp
                        <a href="{{ $dashUrl }}" class="w-btn w-btn-primary">
                            <i class="fas fa-tachometer-alt" aria-hidden="true"></i>
                            <span>Dashboard</span>
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="w-btn">
                            <i class="fas fa-sign-in-alt" aria-hidden="true"></i>
                            <span>Masuk</span>
                        </a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="w-btn w-btn-primary">
                                <i class="fas fa-user-plus" aria-hidden="true"></i>
                                <span>Daftar</span>
                            </a>
                        @endif
                    @endauth
                </nav>
            @endif
        </div>
    </header>

    <main>
        <section class="w-hero">
            <div>
                <span class="w-kicker">
                    <i class="fas fa-building" aria-hidden="true"></i>
                    <span>Portal Asesmen Psikologi Kerja</span>
                </span>
                <h1>Evaluasi Potensi &amp; Profil Kerja Secara Terukur</h1>
                <p class="w-lead">
                    Sistem asesmen psikologi perusahaan untuk mengukur kecepatan kerja, ketelitian, profil perilaku,
                    kebutuhan peran, dan gaya kepemimpinan dalam satu alur evaluasi yang objektif.
                </p>

                @if (Route::has('login'))
                    <div class="w-cta-row">
                        @auth
                            <a href="{{ (Auth::user()->isAdmin() || Auth::user()->isHR()) ? route('admin.dashboard') : url('/home') }}" class="w-btn w-btn-primary">
                                <i class="fas fa-arrow-right" aria-hidden="true"></i>
                                <span>Lanjutkan ke Dashboard</span>
                            </a>
                        @else
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="w-btn w-btn-primary">
                                    <i class="fas fa-user-plus" aria-hidden="true"></i>
                                    <span>Buat Akun Baru</span>
                                </a>
                            @endif
                            <a href="{{ route('login') }}" class="w-btn">
                                <i class="fas fa-sign-in-alt" aria-hidden="true"></i>
                                <span>Masuk ke Akun</span>
                            </a>
                        @endauth
                    </div>
                @endif

                <div class="w-specs" aria-label="Ringkasan standar sistem">
                    <div class="w-spec-item">
                        <strong>{{ $availableTests->count() }} Alat Tes</strong>
                        <span>Kraepelin, MSDT, PAPI, DISC</span>
                    </div>
                    <div class="w-spec-item">
                        <strong>Autosave</strong>
                        <span>Jawaban tersimpan otomatis</span>
                    </div>
                    <div class="w-spec-item">
                        <strong>Urutan Terjadwal</strong>
                        <span>Sesuai penugasan HR</span>
                    </div>
                </div>
            </div>

            <aside class="w-preview" aria-label="Daftar modul alat tes">
                <div class="w-preview-head">
                    <strong>Katalog Alat Tes</strong>
                    <span class="w-preview-badge">{{ $availableTests->count() }} Modul Aktif</span>
                </div>
                <div class="w-mod-list">
                    @foreach ($availableTests as $index => $test)
                        <div class="w-mod-item">
                            <span class="w-mod-num" aria-hidden="true">{{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}</span>
                            <div>
                                <strong>{{ $test['label'] ?? '-' }}</strong>
                                <small>{{ $test['description'] ?? '' }}</small>
                            </div>
                            <div class="w-mod-meta">
                                {{ !empty($test['column_count']) ? $test['column_count'] . ' kolom' : ($test['question_count'] ?? 0) . ' item' }} &middot; {{ $test['duration_minutes'] ?? 0 }} mnt
                            </div>
                        </div>
                    @endforeach
                </div>
                <p class="w-preview-foot">
                    <i class="fas fa-list-ol" aria-hidden="true"></i>
                    <span>Urutan dan akses tiap tes mengikuti penugasan HR pada akun peserta.</span>
                </p>
            </aside>
        </section>

        <section class="w-section" aria-label="Alur pelaksanaan asesmen">
            <div class="w-section-inner">
                <div class="w-section-head">
                    <p class="w-section-kicker">Alur Kerja</p>
                    <h2>Tahapan Pelaksanaan Asesmen</h2>
                    <p>Dirancang agar peserta dapat mengerjakan dengan tenang dan tim HR memperoleh data evaluasi yang konsisten.</p>
                </div>

                <div class="w-step-grid">
                    <div class="w-step-card">
                        <span class="w-step-tag">TAHAP 01</span>
                        <h3>Aktivasi &amp; Masuk Akun</h3>
                        <p>Peserta mendaftar atau masuk menggunakan akun resmi untuk melihat daftar modul tes yang telah dijadwalkan.</p>
                    </div>
                    <div class="w-step-card">
                        <span class="w-step-tag">TAHAP 02</span>
                        <h3>Pengerjaan Sesuai Urutan</h3>
                        <p>Tes dikerjakan berurutan sesuai pengaturan HR dengan timer terpusat dan penyimpanan jawaban otomatis.</p>
                    </div>
                    <div class="w-step-card">
                        <span class="w-step-tag">TAHAP 03</span>
                        <h3>Skoring &amp; Evaluasi HR</h3>
                        <p>Hasil dihitung otomatis menjadi profil Kraepelin, DISC, PAPI Kostick, dan MSDT beserta laporan siap ekspor.</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="w-section w-section--surface" aria-label="Keunggulan sistem">
            <div class="w-section-inner">
                <div class="w-section-head">
                    <p class="w-section-kicker">Standar Sistem</p>
                    <h2>Terstruktur untuk Kebutuhan Perusahaan</h2>
                    <p>Mendukung asesmen rekrutmen maupun evaluasi internal dengan pencatatan yang rapi dan dapat diaudit.</p>
                </div>

                <div class="w-feat-grid">
                    <div class="w-feat-card">
                        <div class="w-feat-icon"><i class="fas fa-clock" aria-hidden="true"></i></div>
                        <h3>Timer &amp; Autosave Akurat</h3>
                        <p>Batas waktu dikontrol langsung di server dengan penyimpanan jawaban berkala selama sesi pengerjaan berjalan.</p>
                    </div>
                    <div class="w-feat-card">
                        <div class="w-feat-icon"><i class="fas fa-calculator" aria-hidden="true"></i></div>
                        <h3>Skoring Psikometri Terstandar</h3>
                        <p>Menghitung indikator Kraepelin (Panker, Tianker, Janker, Hanker), DISC, PAPI Kostick, dan MSDT secara konsisten.</p>
                    </div>
                    <div class="w-feat-card">
                        <div class="w-feat-icon"><i class="fas fa-file-alt" aria-hidden="true"></i></div>
                        <h3>Analitik &amp; Laporan PDF</h3>
                        <p>Dilengkapi ringkasan profil lintas tes, catatan evaluator HR, ekspor data CSV, serta laporan PDF siap cetak.</p>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer class="w-footer">
        <div class="w-footer-inner">
            <span>&copy; {{ date('Y') }} PSIKOLOGITEST &mdash; Sistem Penilaian Psikologi Kerja.</span>
            @if (Route::has('login'))
                <div class="w-footer-links">
                    @auth
                        <a href="{{ (Auth::user()->isAdmin() || Auth::user()->isHR()) ? route('admin.dashboard') : url('/home') }}">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}">Masuk</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}">Daftar</a>
                        @endif
                    @endauth
                </div>
            @endif
        </div>
    </footer>
</body>
</html>
