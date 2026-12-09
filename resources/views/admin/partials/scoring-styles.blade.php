{{-- Shared styles for scoring panels (HR / psikolog). --}}
<style>
    @keyframes scoringShellEnter {
        from { opacity: 0; transform: translateY(8px); }
        to { opacity: 1; transform: translateY(0); }
    }
    @keyframes scoringBarGrow {
        from { transform: scaleX(0); }
        to { transform: scaleX(1); }
    }
    @keyframes scoringSeriesRise {
        from { transform: scaleY(0.15); opacity: 0.4; }
        to { transform: scaleY(1); opacity: 1; }
    }

    .scoring-page-stack { display: grid; gap: 16px; }
    .scoring-kicker {
        margin: 0 0 4px;
        color: #57504A;
        font-size: 11px;
        font-weight: 600;
        letter-spacing: .08em;
        text-transform: uppercase;
    }

    .scoring-shell {
        --brand: var(--color-primary, #1F6F6B);
        --brand-dark: var(--color-primary-strong, #124F4B);
        --brand-soft: var(--color-primary-soft, #EAF4F2);
        --brand-line: var(--color-primary-line, #BFDCD7);
        --ink: var(--color-ink, #24211E);
        --muted: var(--color-muted, #57504A);
        --line: var(--color-border, #E6E0D8);
        --surface: var(--color-surface, #FBFAF8);
        --raised: var(--color-card, #FFFFFF);
        background: var(--raised);
        border: 1px solid var(--line);
        border-top: 3px solid var(--brand);
        border-radius: var(--radius-card, 12px);
        padding: 18px 20px 22px;
        color: var(--ink);
        font-family: var(--font-body, 'Source Sans 3', system-ui, -apple-system, 'Segoe UI', sans-serif);
        animation: scoringShellEnter .28s cubic-bezier(.22, 1, .36, 1) both;
    }
    .scoring-page-stack > .scoring-shell:nth-of-type(2) { animation-delay: .04s; }
    .scoring-page-stack > .scoring-shell:nth-of-type(3) { animation-delay: .08s; }
    .scoring-page-stack > .scoring-shell:nth-of-type(4) { animation-delay: .12s; }
    .scoring-shell * { box-sizing: border-box; }

    .scoring-banner {
        display: flex;
        align-items: flex-start;
        gap: 8px;
        flex-wrap: wrap;
        margin-bottom: 16px;
        padding: 10px 12px;
        border: 1px solid #E9D9B8;
        border-radius: 8px;
        background: #FBF7EC;
        color: #6E5322;
        font-size: 12px;
        line-height: 1.5;
    }
    .scoring-banner strong { color: #4F3A12; }
    .scoring-banner .scoring-version {
        margin-left: auto;
        font-family: var(--font-mono, ui-monospace, SFMono-Regular, Consolas, monospace);
        font-size: 11px;
        white-space: nowrap;
    }
    .scoring-title { margin: 0; font-family: var(--font-heading, sans-serif); font-size: 20px; font-weight: 700; line-height: 1.2; color: var(--ink); }
    .scoring-subtitle { margin: 4px 0 0; color: var(--muted); font-size: 12.5px; }
    .scoring-head { display: flex; align-items: flex-start; justify-content: space-between; gap: 16px; flex-wrap: wrap; margin-bottom: 16px; }
    .scoring-meta { color: var(--muted); font-size: 11px; text-align: right; line-height: 1.5; }
    .scoring-meta strong { display: block; color: var(--ink); font-size: 12px; font-weight: 600; }
    .scoring-section { border-top: 1px solid var(--line); margin-top: 18px; padding-top: 16px; }
    .scoring-section h3 { margin: 0 0 10px; font-family: var(--font-heading, sans-serif); color: var(--brand-dark); font-size: 14.5px; font-weight: 700; }
    .scoring-section p.scoring-help { margin: 0 0 12px; color: var(--muted); font-size: 12px; line-height: 1.5; }
    .scoring-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(190px, 1fr)); gap: 10px; }
    .scoring-grid-2 { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 14px; }

    .scoring-card {
        border: 1px solid var(--line);
        border-radius: 8px;
        background: var(--surface);
        padding: 12px 14px;
        transition: transform .18s ease, border-color .18s ease, box-shadow .18s ease;
    }
    .scoring-card:hover {
        transform: translateY(-1px);
        border-color: var(--brand-line);
        box-shadow: 0 4px 12px rgba(31, 111, 107, .06);
    }
    .scoring-card h4 { margin: 0; color: var(--muted); font-size: 11px; font-weight: 600; letter-spacing: .04em; text-transform: uppercase; }
    .scoring-card .scoring-value { margin-top: 4px; color: var(--brand-dark); font-family: var(--font-mono, monospace); font-variant-numeric: tabular-nums; font-size: 21px; font-weight: 700; line-height: 1.15; }
    .scoring-card .scoring-caption { margin: 5px 0 0; color: var(--muted); font-size: 11px; line-height: 1.45; }

    .scoring-chips { display: flex; flex-wrap: wrap; gap: 6px; }
    .scoring-chip {
        display: inline-flex;
        align-items: baseline;
        gap: 5px;
        padding: 4px 9px;
        border: 1px solid var(--brand-line);
        border-radius: 6px;
        background: var(--brand-soft);
        color: var(--brand-dark);
        font-size: 12px;
        transition: border-color .16s ease, background-color .16s ease;
    }
    .scoring-chip b { font-weight: 600; }
    .scoring-chip.alt { border-color: #F1D7C0; background: #FFF7ED; color: #7C2D12; }

    .scoring-table-wrap { overflow-x: auto; border: 1px solid var(--line); border-radius: 8px; background: var(--raised); }
    .scoring-table { width: 100%; border-collapse: collapse; font-size: 13px; font-variant-numeric: tabular-nums; }
    .scoring-table th {
        padding: 10px 12px;
        background: var(--surface);
        border-bottom: 1px solid var(--line);
        color: var(--muted);
        font-size: 11px;
        font-weight: 700;
        letter-spacing: .06em;
        text-align: left;
        text-transform: uppercase;
        white-space: nowrap;
    }
    .scoring-table td { padding: 10px 12px; border-bottom: 1px solid #EFEAE2; vertical-align: middle; line-height: 1.45; }
    .scoring-table tbody tr { transition: background-color .14s ease; }
    .scoring-table tbody tr:hover { background: #F4F9F8; }
    .scoring-table tr:last-child td { border-bottom: none; }
    .scoring-table td.scoring-num { width: 64px; color: var(--brand-dark); font-family: var(--font-mono, monospace); font-variant-numeric: tabular-nums; font-weight: 600; text-align: right; }
    .scoring-table td.scoring-code { width: 58px; color: var(--brand-dark); font-family: var(--font-mono, monospace); font-weight: 700; }

    .scoring-bar { height: 7px; border-radius: 99px; background: var(--line); overflow: hidden; min-width: 80px; }
    .scoring-bar span {
        display: block;
        height: 100%;
        border-radius: 99px;
        background: var(--brand);
        transform-origin: left center;
        animation: scoringBarGrow .45s cubic-bezier(.22, 1, .36, 1) .08s both;
    }
    .scoring-bars { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 14px; }
    .scoring-bar-set {
        padding: 12px 14px;
        border: 1px solid var(--line);
        border-radius: 8px;
        background: var(--surface);
    }
    .scoring-bar-set h4 { margin: 0 0 10px; color: var(--brand-dark); font-size: 12px; font-weight: 600; }
    .scoring-bar-row { display: grid; grid-template-columns: 30px minmax(90px, 1fr) 52px; gap: 10px; align-items: center; font-size: 12px; margin-bottom: 8px; }
    .scoring-bar-row:last-child { margin-bottom: 0; }
    .scoring-bar-row b { color: var(--brand-dark); font-family: var(--font-mono, monospace); font-weight: 700; }
    .scoring-bar-row em { color: var(--muted); font-family: var(--font-mono, monospace); font-variant-numeric: tabular-nums; font-style: normal; text-align: right; white-space: nowrap; }

    .scoring-note { margin: 14px 0 0; padding: 10px 12px; border-left: 3px solid var(--brand-line); border-radius: 0 6px 6px 0; background: var(--surface); color: var(--muted); font-size: 12px; line-height: 1.55; }
    .scoring-style { display: inline-flex; align-items: baseline; gap: 8px; padding: 8px 12px; border: 1px solid var(--brand-line); border-radius: 8px; background: var(--brand-soft); color: var(--brand-dark); }
    .scoring-style span { font-size: 11px; text-transform: uppercase; letter-spacing: .06em; }
    .scoring-style strong { font-size: 16px; }

    .scoring-series { display: flex; align-items: flex-end; gap: 2px; height: 88px; padding: 8px; border: 1px solid var(--line); border-radius: 8px; background: var(--surface); overflow-x: auto; }
    .scoring-series i {
        display: block;
        flex: 1 0 5px;
        min-width: 5px;
        border-radius: 2px 2px 0 0;
        background: var(--line);
        transform-origin: bottom center;
        animation: scoringSeriesRise .38s cubic-bezier(.22, 1, .36, 1) .1s both;
        transition: transform .15s ease, opacity .15s ease;
    }
    .scoring-series i:hover { transform: scaleY(1.06); opacity: 0.88; }
    .scoring-series i.on { background: var(--brand); }
    .scoring-legend { display: flex; flex-wrap: wrap; gap: 12px; margin-top: 6px; color: var(--muted); font-size: 11px; }
    .scoring-legend span { display: inline-flex; align-items: center; gap: 5px; }
    .scoring-legend i { width: 9px; height: 9px; border-radius: 2px; background: var(--line); }
    .scoring-legend i.on { background: var(--brand); }

    .scoring-actions { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 18px; }
    .scoring-head-actions { display: flex; flex-wrap: wrap; gap: 8px; align-items: center; }
    .scoring-action {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        min-height: 44px;
        padding: 0 14px;
        border: 1px solid var(--line);
        border-radius: 8px;
        background: var(--raised);
        color: var(--ink);
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
        transition: background-color .16s ease, border-color .16s ease, color .16s ease, transform .14s ease;
    }
    .scoring-action:hover {
        border-color: var(--brand-line);
        background: var(--brand-soft);
        color: var(--brand-dark);
        text-decoration: none;
        transform: translateY(-1px);
    }
    .scoring-action:active { transform: translateY(0); }
    .scoring-action.primary { border-color: var(--brand); background: var(--brand); color: #fff; }
    .scoring-action.primary:hover { background: var(--brand-dark); border-color: var(--brand-dark); color: #fff; }
    .scoring-action:focus-visible,
    .scoring-summary-toggle:focus-visible,
    .scoring-textarea:focus-visible {
        outline: 2px solid var(--brand-dark);
        outline-offset: 2px;
    }

    .scoring-summary-toggle {
        cursor: pointer;
        min-height: 44px;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 0 12px;
        border: 1px solid var(--line);
        border-radius: 8px;
        background: var(--surface);
        color: var(--brand-dark);
        font-size: 13px;
        font-weight: 600;
        list-style: none;
        transition: background-color .16s ease, border-color .16s ease;
    }
    .scoring-summary-toggle::-webkit-details-marker { display: none; }
    .scoring-summary-toggle:hover { background: var(--brand-soft); border-color: var(--brand-line); }
    .scoring-summary-toggle .scoring-chevron { transition: transform .2s ease; }
    details[open] .scoring-summary-toggle .scoring-chevron { transform: rotate(90deg); }

    .scoring-textarea {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid #D5CEC4;
        border-radius: 8px;
        background: #FFFFFF;
        color: #24211E;
        font-size: 14px;
        line-height: 1.5;
        transition: border-color .16s ease, box-shadow .16s ease;
    }
    .scoring-textarea:focus { border-color: var(--brand); box-shadow: 0 0 0 3px rgba(31, 111, 107, .12); outline: none; }

    @media (max-width: 600px) {
        .scoring-shell { padding: 16px 14px 18px; }
        .scoring-meta { text-align: left; }
        .scoring-grid, .scoring-grid-2, .scoring-bars { grid-template-columns: 1fr; }
        .scoring-bar-row { grid-template-columns: 26px minmax(70px, 1fr) 48px; }
    }

    @media (prefers-reduced-motion: reduce) {
        .scoring-shell,
        .scoring-bar span,
        .scoring-series i {
            animation: none !important;
        }
        .scoring-card,
        .scoring-action,
        .scoring-series i,
        .scoring-summary-toggle .scoring-chevron {
            transition: none !important;
        }
    }
</style>
