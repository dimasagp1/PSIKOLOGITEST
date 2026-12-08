<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>PSIKOLOGITEST &mdash; Sistem Penilaian Psikologi Terpadu</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Source+Sans+3:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --brand: #1F6F6B;
            --brand-hover: #175A57;
            --brand-dark: #124F4B;
            --brand-soft: #EAF4F2;
            --brand-line: #BFDCD7;
            --ink: #24211E;
            --muted: #57504A;
            --line: #E6E0D8;
            --surface: #FBFAF8;
            --raised: #FFFFFF;
            --max: 1160px;
        }
        *, *::before, *::after { box-sizing: border-box; }
        body {
            margin: 0;
            background: var(--surface);
            color: var(--ink);
            font-family: 'Source Sans 3', system-ui, -apple-system, 'Segoe UI', sans-serif;
            line-height: 1.55;
            -webkit-font-smoothing: antialiased;
        }
        a:focus-visible, button:focus-visible {
            outline: 2px solid var(--brand-dark);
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
            background: var(--raised);
            border-bottom: 1px solid var(--line);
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
            flex-direction: column;
            text-decoration: none;
            color: var(--ink);
            min-height: 44px;
            justify-content: center;
        }
        .w-brand-title {
            font-size: 15px;
            font-weight: 700;
            letter-spacing: 0.14em;
            line-height: 1.2;
        }
        .w-brand-sub {
            font-size: 11.5px;
            color: var(--muted);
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
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            border: 1px solid var(--line);
            background: var(--raised);
            color: var(--ink);
            transition: background-color 0.16s ease, border-color 0.16s ease, transform 0.14s ease;
        }
        .w-btn:hover {
            background: var(--brand-soft);
            border-color: var(--brand-line);
            color: var(--brand-dark);
            transform: translateY(-1px);
        }
        .w-btn-primary {
            background: var(--brand);
            border-color: var(--brand);
            color: #FFFFFF;
        }
        .w-btn-primary:hover {
            background: var(--brand-hover);
            border-color: var(--brand-hover);
            color: #FFFFFF;
        }

        /* Hero */
        .w-hero {
            max-width: var(--max);
            margin: 0 auto;
            padding: clamp(32px, 6vw, 68px) clamp(16px, 3vw, 24px) clamp(32px, 5vw, 56px);
            display: grid;
            grid-template-columns: minmax(0, 1.1fr) minmax(0, 0.9fr);
            gap: clamp(24px, 4vw, 48px);
            align-items: center;
            animation: wFadeUp 0.35s cubic-bezier(.22, 1, .36, 1) both;
        }
        .w-kicker {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 6px;
            background: var(--brand-soft);
            border: 1px solid var(--brand-line);
            color: var(--brand-dark);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            margin-bottom: 14px;
        }
        .w-hero h1 {
            margin: 0 0 14px;
            font-size: clamp(28px, 4vw, 42px);
            font-weight: 700;
            line-height: 1.15;
            letter-spacing: -0.01em;
            color: var(--ink);
        }
        .w-hero p.w-lead {
            margin: 0 0 24px;
            font-size: clamp(15px, 1.8vw, 17.5px);
            color: var(--muted);
            max-width: 540px;
        }
        .w-cta-row {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        /* Preview Card */
        .w-preview {
            background: var(--raised);
            border: 1px solid var(--line);
            border-top: 3px solid var(--brand);
            border-radius: 12px;
            padding: 18px 20px;
            box-shadow: 0 6px 24px rgba(36, 33, 30, 0.05);
        }
        .w-preview-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            padding-bottom: 12px;
            margin-bottom: 12px;
            border-bottom: 1px solid var(--line);
        }
        .w-preview-head strong {
            font-size: 14px;
            color: var(--ink);
        }
        .w-preview-head span {
            font-size: 11.5px;
            font-weight: 600;
            color: var(--brand-dark);
            background: var(--brand-soft);
            padding: 3px 8px;
            border-radius: 6px;
        }
        .w-mod-list {
            display: grid;
            gap: 10px;
        }
        .w-mod-item {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
            padding: 11px 12px;
            border: 1px solid var(--line);
            border-radius: 8px;
            background: var(--surface);
        }
        .w-mod-item strong {
            display: block;
            font-size: 14px;
            color: var(--ink);
        }
        .w-mod-item small {
            display: block;
            font-size: 12.5px;
            color: var(--muted);
            margin-top: 2px;
        }
        .w-mod-meta {
            flex-shrink: 0;
            text-align: right;
            font-size: 11.5px;
            font-weight: 600;
            color: var(--brand-dark);
            white-space: nowrap;
        }

        /* Features */
        .w-section {
            border-top: 1px solid var(--line);
            background: var(--raised);
        }
        .w-section-inner {
            max-width: var(--max);
            margin: 0 auto;
            padding: clamp(32px, 5vw, 52px) clamp(16px, 3vw, 24px);
        }
        .w-section-head {
            margin-bottom: 24px;
        }
        .w-section-head h2 {
            margin: 0 0 6px;
            font-size: clamp(20px, 2.5vw, 26px);
            font-weight: 700;
        }
        .w-section-head p {
            margin: 0;
            font-size: 14.5px;
            color: var(--muted);
        }
        .w-feat-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
        }
        .w-feat-card {
            padding: 18px 20px;
            border: 1px solid var(--line);
            border-radius: 10px;
            background: var(--surface);
        }
        .w-feat-icon {
            width: 38px;
            height: 38px;
            border-radius: 8px;
            background: var(--brand-soft);
            border: 1px solid var(--brand-line);
            color: var(--brand-dark);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            margin-bottom: 12px;
        }
        .w-feat-card h3 {
            margin: 0 0 6px;
            font-size: 16px;
            font-weight: 700;
        }
        .w-feat-card p {
            margin: 0;
            font-size: 13.5px;
            color: var(--muted);
        }

        /* Footer */
        .w-footer {
            border-top: 1px solid var(--line);
            background: var(--surface);
            padding: 20px clamp(16px, 3vw, 24px);
            text-align: center;
            font-size: 13px;
            color: var(--muted);
        }

        @media (max-width: 900px) {
            .w-hero { grid-template-columns: 1fr; }
        }
        @media (max-width: 767.98px) {
            .w-feat-grid { grid-template-columns: 1fr; }
            .w-nav-actions { width: 100%; }
            .w-nav-actions .w-btn { flex: 1 1 auto; }
            .w-cta-row .w-btn { flex: 1 1 100%; }
        }
        @media (prefers-reduced-motion: reduce) {
            .w-hero { animation: none; }
            .w-btn { transition: none; }
        }
    </style>
</head>
<body>
    <header class="w-nav">
        <div class="w-nav-inner">
            <a href="{{ url('/') }}" class="w-brand">
                <span class="w-brand-title">PSIKOLOGITEST</span>
                <span class="w-brand-sub">Sistem Penilaian Psikologi</span>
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
                <span class="w-kicker">Portal Asesmen Psikologi</span>
                <h1>Evaluasi Potensi &amp; Profil Kerja Secara Terukur</h1>
                <p class="w-lead">
                    Platform tes psikologi daring untuk mengukur kecepatan kerja, ketelitian, profil perilaku,
                    kebutuhan peran, dan gaya kepemimpinan dalam satu alur yang terstruktur.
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
                                    <span>Mulai Daftar</span>
                                </a>
                            @endif
                            <a href="{{ route('login') }}" class="w-btn">
                                <i class="fas fa-sign-in-alt" aria-hidden="true"></i>
                                <span>Sudah Punya Akun? Masuk</span>
                            </a>
                        @endauth
                    </div>
                @endif
            </div>

            <aside class="w-preview" aria-label="Daftar modul alat tes">
                <div class="w-preview-head">
                    <strong>Alat Tes Tersedia</strong>
                    <span>4 Modul Aktif</span>
                </div>
                <div class="w-mod-list">
                    <div class="w-mod-item">
                        <div>
                            <strong>Tes Kraepelin</strong>
                            <small>Mengukur kecepatan, ketelitian, konsistensi, &amp; ketahanan kerja.</small>
                        </div>
                        <div class="w-mod-meta">50 soal &middot; 12 mnt</div>
                    </div>
                    <div class="w-mod-item">
                        <div>
                            <strong>DISC</strong>
                            <small>Memetakan kecenderungan perilaku D, I, S, dan C.</small>
                        </div>
                        <div class="w-mod-meta">24 item &middot; 15 mnt</div>
                    </div>
                    <div class="w-mod-item">
                        <div>
                            <strong>PAPI Kostick</strong>
                            <small>Mengukur 20 aspek peran kerja (Role) dan kebutuhan (Need).</small>
                        </div>
                        <div class="w-mod-meta">90 pasang &middot; 30 mnt</div>
                    </div>
                    <div class="w-mod-item">
                        <div>
                            <strong>MSDT</strong>
                            <small>Mengidentifikasi orientasi tugas, relasi, dan gaya kepemimpinan.</small>
                        </div>
                        <div class="w-mod-meta">64 pasang &middot; 30 mnt</div>
                    </div>
                </div>
            </aside>
        </section>

        <section class="w-section" aria-label="Keunggulan sistem">
            <div class="w-section-inner">
                <div class="w-section-head">
                    <h2>Alur Asesmen yang Rapi untuk Peserta &amp; HR</h2>
                    <p>Dirancang agar peserta dapat mengerjakan dengan tenang dan HR memperoleh analisis objektif secara langsung.</p>
                </div>

                <div class="w-feat-grid">
                    <div class="w-feat-card">
                        <div class="w-feat-icon"><i class="fas fa-clock" aria-hidden="true"></i></div>
                        <h3>Timer &amp; Autosave Otomatis</h3>
                        <p>Batas waktu berjalan akurat di server dengan penyimpanan jawaban otomatis selama tes berlangsung.</p>
                    </div>
                    <div class="w-feat-card">
                        <div class="w-feat-icon"><i class="fas fa-calculator" aria-hidden="true"></i></div>
                        <h3>Skoring Terstandar</h3>
                        <p>Menghitung komponen Kraepelin (Panker, Tianker, Janker, Hanker), DISC, PAPI Kostick, hingga MSDT secara otomatis.</p>
                    </div>
                    <div class="w-feat-card">
                        <div class="w-feat-icon"><i class="fas fa-chart-line" aria-hidden="true"></i></div>
                        <h3>Analitik &amp; Laporan HR</h3>
                        <p>Dilengkapi ringkasan profil lintas tes, peringkat performa, ekspor CSV, serta laporan PDF siap cetak.</p>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer class="w-footer">
        &copy; {{ date('Y') }} PSIKOLOGITEST &mdash; Sistem Penilaian Psikologi Kerja.
    </footer>
</body>
</html>
