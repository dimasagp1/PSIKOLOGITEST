{{-- Shared styles for the DUMMY-1 scoring panels (HR / psikolog). --}}
<style>
    .scoring-shell {
        --brand: #1F6F6B;
        --brand-dark: #124F4B;
        --brand-soft: #EAF4F2;
        --brand-line: #BFDCD7;
        --ink: #24211E;
        --muted: #6E665F;
        --line: #E6E0D8;
        --surface: #FBFAF8;
        --raised: #FFFFFF;
        background: var(--raised);
        border: 1px solid var(--line);
        border-top: 3px solid var(--brand);
        border-radius: 12px;
        padding: 18px 20px 22px;
        color: var(--ink);
        font-family: 'Source Sans 3', system-ui, -apple-system, 'Segoe UI', sans-serif;
    }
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
        font-family: ui-monospace, SFMono-Regular, Consolas, monospace;
        font-size: 11px;
        white-space: nowrap;
    }
    .scoring-title { margin: 0; font-size: 20px; font-weight: 600; line-height: 1.2; }
    .scoring-subtitle { margin: 4px 0 0; color: var(--muted); font-size: 12px; }
    .scoring-head { display: flex; align-items: flex-start; justify-content: space-between; gap: 16px; flex-wrap: wrap; margin-bottom: 16px; }
    .scoring-meta { color: var(--muted); font-size: 11px; text-align: right; line-height: 1.5; }
    .scoring-meta strong { display: block; color: var(--ink); font-size: 12px; font-weight: 600; }
    .scoring-section { border-top: 1px solid var(--line); margin-top: 18px; padding-top: 16px; }
    .scoring-section h3 { margin: 0 0 10px; color: var(--brand-dark); font-size: 14px; font-weight: 600; }
    .scoring-section p.scoring-help { margin: 0 0 12px; color: var(--muted); font-size: 12px; line-height: 1.5; }
    .scoring-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(190px, 1fr)); gap: 10px; }
    .scoring-card { border: 1px solid var(--line); border-radius: 8px; background: var(--surface); padding: 12px 14px; }
    .scoring-card h4 { margin: 0; color: var(--muted); font-size: 11px; font-weight: 600; letter-spacing: .04em; text-transform: uppercase; }
    .scoring-card .scoring-value { margin-top: 4px; color: var(--brand-dark); font-size: 22px; font-weight: 600; line-height: 1.15; }
    .scoring-card .scoring-caption { margin: 5px 0 0; color: var(--muted); font-size: 11px; line-height: 1.45; }
    .scoring-chips { display: flex; flex-wrap: wrap; gap: 6px; }
    .scoring-chip { display: inline-flex; align-items: baseline; gap: 5px; padding: 4px 8px; border: 1px solid var(--brand-line); border-radius: 6px; background: var(--brand-soft); color: var(--brand-dark); font-size: 12px; }
    .scoring-chip b { font-weight: 600; }
    .scoring-chip.alt { border-color: #F1D7C0; background: #FFF7ED; color: #9A4A15; }
    .scoring-table-wrap { overflow-x: auto; }
    .scoring-table { width: 100%; border-collapse: collapse; font-size: 12px; }
    .scoring-table th { padding: 8px; border-bottom: 1px solid var(--line); color: var(--muted); font-size: 10px; font-weight: 600; letter-spacing: .06em; text-align: left; text-transform: uppercase; }
    .scoring-table td { padding: 9px 8px; border-bottom: 1px solid var(--line); vertical-align: middle; }
    .scoring-table tr:last-child td { border-bottom: none; }
    .scoring-table td.scoring-num { width: 56px; color: var(--brand-dark); font-weight: 600; text-align: right; }
    .scoring-table td.scoring-code { width: 54px; color: var(--brand-dark); font-weight: 600; }
    .scoring-bar { height: 7px; border-radius: 99px; background: var(--line); overflow: hidden; min-width: 80px; }
    .scoring-bar span { display: block; height: 100%; border-radius: 99px; background: var(--brand); }
    .scoring-bars { display: grid; gap: 12px; }
    .scoring-bar-set h4 { margin: 0 0 8px; color: var(--brand-dark); font-size: 12px; font-weight: 600; }
    .scoring-bar-row { display: grid; grid-template-columns: 30px minmax(90px, 1fr) 52px; gap: 10px; align-items: center; font-size: 12px; margin-bottom: 7px; }
    .scoring-bar-row b { color: var(--brand-dark); font-weight: 600; }
    .scoring-bar-row em { color: var(--muted); font-style: normal; text-align: right; white-space: nowrap; }
    .scoring-note { margin: 14px 0 0; padding: 10px 12px; border-left: 2px solid var(--brand-line); border-radius: 0 6px 6px 0; background: var(--surface); color: var(--muted); font-size: 12px; line-height: 1.55; }
    .scoring-style { display: inline-flex; align-items: baseline; gap: 8px; padding: 8px 12px; border: 1px solid var(--brand-line); border-radius: 8px; background: var(--brand-soft); color: var(--brand-dark); }
    .scoring-style span { font-size: 11px; text-transform: uppercase; letter-spacing: .06em; }
    .scoring-style strong { font-size: 16px; }
    .scoring-series { display: flex; align-items: flex-end; gap: 2px; height: 88px; padding: 8px; border: 1px solid var(--line); border-radius: 8px; background: var(--surface); overflow-x: auto; }
    .scoring-series i { display: block; flex: 1 0 5px; min-width: 5px; border-radius: 2px 2px 0 0; background: var(--line); }
    .scoring-series i.on { background: var(--brand); }
    .scoring-legend { display: flex; flex-wrap: wrap; gap: 12px; margin-top: 6px; color: var(--muted); font-size: 11px; }
    .scoring-legend span { display: inline-flex; align-items: center; gap: 5px; }
    .scoring-legend i { width: 9px; height: 9px; border-radius: 2px; background: var(--line); }
    .scoring-legend i.on { background: var(--brand); }
    .scoring-actions { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 18px; }
    .scoring-action { display: inline-flex; align-items: center; justify-content: center; min-height: 44px; padding: 0 14px; border: 1px solid var(--line); border-radius: 6px; background: var(--raised); color: var(--ink); font-size: 12px; font-weight: 600; text-decoration: none; }
    .scoring-action:hover { border-color: var(--brand-line); background: var(--brand-soft); color: var(--brand-dark); text-decoration: none; }
    .scoring-action.primary { border-color: var(--brand); background: var(--brand); color: #fff; }
    .scoring-action.primary:hover { background: var(--brand-dark); border-color: var(--brand-dark); color: #fff; }

    @media (max-width: 600px) {
        .scoring-shell { padding: 16px 14px 18px; }
        .scoring-meta { text-align: left; }
        .scoring-grid { grid-template-columns: 1fr; }
        .scoring-bar-row { grid-template-columns: 26px minmax(70px, 1fr) 48px; }
    }
</style>
