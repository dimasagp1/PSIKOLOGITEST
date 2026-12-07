{{-- Shared card styles for completed test results (psychological tests and Kraepelin). --}}
<style>
    .psy-done {
        --brand: var(--dash-accent, #1F6F6B);
        --brand-dark: var(--dash-accent-strong, #124F4B);
        --brand-soft: var(--dash-accent-soft, #EAF4F2);
        --brand-line: var(--dash-accent-line, #BFDCD7);
        --ink: var(--dash-ink, #24211E);
        --muted: var(--dash-muted, #6E665F);
        --line: var(--dash-line, #E6E0D8);
        --surface: var(--dash-surface, #FBFAF8);
        --raised: var(--dash-raised, #FFFFFF);
        max-width: 960px;
        margin: 0 auto;
        background: var(--raised);
        border: 1px solid var(--line);
        border-top: 3px solid var(--brand);
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 1px 2px rgba(36, 33, 30, .04);
        color: var(--ink);
        font-family: 'Source Sans 3', system-ui, -apple-system, 'Segoe UI', sans-serif;
    }
    .psy-done * { box-sizing: border-box; }
    .psy-done-header { padding: 18px 22px; border-bottom: 1px solid var(--line); display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap; }
    .psy-done-title { display: flex; align-items: center; gap: 12px; }
    .psy-done-check { width: 38px; height: 38px; border-radius: 9px; background: var(--brand); color: #fff; display: grid; place-items: center; font-size: 18px; flex: none; }
    .psy-done-title h1, .psy-done-title h2 { margin: 0; font-size: 20px; font-weight: 600; line-height: 1.2; }
    .psy-done-title p { margin: 4px 0 0; font-size: 12px; color: var(--muted); }
    .psy-done-meta { text-align: right; font-size: 11px; color: var(--muted); }
    .psy-done-meta strong { display: block; color: var(--ink); font-size: 12px; margin-bottom: 3px; }

    .psy-done-body { padding: 20px 22px 24px; }
    .psy-done-alert { background: #FBF7EC; border: 1px solid #E9D9B8; color: #6E5322; border-radius: 8px; padding: 12px 14px; font-size: 12px; line-height: 1.55; margin-bottom: 16px; }
    .psy-done-alert strong { display: block; margin-bottom: 3px; color: #4F3A12; }

    .psy-done-stats { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 8px; margin-bottom: 18px; }
    .psy-done-stat { background: var(--surface); border: 1px solid var(--line); border-radius: 8px; padding: 12px; }
    .psy-done-stat span { display: block; font-size: 10px; font-weight: 600; letter-spacing: .08em; text-transform: uppercase; color: var(--muted); }
    .psy-done-stat strong { display: block; font-size: 14px; margin-top: 4px; font-weight: 600; }

    .psy-done-section { border-top: 1px solid var(--line); padding-top: 18px; margin-top: 4px; }
    .psy-done-section h2, .psy-done-section h3 { margin: 0 0 12px; color: var(--brand-dark); font-size: 14px; font-weight: 600; }
    .psy-done-section h2 small { color: var(--muted); font-weight: 400; font-size: 11px; margin-left: 6px; }

    .psy-done-scores { display: flex; flex-wrap: wrap; gap: 6px; }
    .psy-done-score { background: var(--brand-soft); border: 1px solid var(--brand-line); color: var(--brand-dark); border-radius: 6px; padding: 4px 8px; font-size: 13px; }
    .psy-done-score b { margin-right: 4px; font-weight: 600; }
    .psy-done-empty { background: var(--surface); border: 1px solid var(--line); border-radius: 8px; padding: 12px 14px; color: var(--muted); font-size: 12px; }
    .psy-done-note { margin: 16px 0 0; }

    .psy-done-bars { display: grid; gap: 11px; max-width: 520px; }
    .psy-done-bar-row { display: grid; grid-template-columns: 24px 1fr 44px; gap: 12px; align-items: center; font-size: 12px; }
    .psy-done-bar-row b { color: var(--brand-dark); }
    .psy-done-bar { height: 8px; background: var(--line); border-radius: 99px; overflow: hidden; }
    .psy-done-bar i { display: block; height: 100%; background: var(--brand); border-radius: 99px; }
    .psy-done-bar-row em { font-style: normal; text-align: right; color: var(--muted); }

    details.psy-done-review { border-top: 1px solid var(--line); margin-top: 18px; padding-top: 14px; }
    details.psy-done-review summary { cursor: pointer; font-weight: 600; font-size: 13px; list-style: none; display: flex; justify-content: space-between; align-items: center; min-height: 44px; }
    details.psy-done-review summary:focus-visible { outline: 2px solid var(--brand-dark); outline-offset: 3px; }
    details.psy-done-review summary::-webkit-details-marker { display: none; }
    details.psy-done-review summary::after { content: "+"; color: var(--brand); font-size: 17px; }
    details.psy-done-review[open] summary::after { content: "\2212"; }
    .psy-done-review-body { padding-top: 14px; }
    .psy-done-table { width: 100%; border-collapse: collapse; font-size: 12px; }
    .psy-done-table th { text-align: left; color: var(--muted); font-size: 10px; letter-spacing: .08em; text-transform: uppercase; padding: 10px 8px; border-bottom: 1px solid var(--line); }
    .psy-done-table td { padding: 11px 8px; border-bottom: 1px solid var(--line); vertical-align: top; }
    .psy-done-table tr:last-child td { border-bottom: none; }
    .psy-done-badge { background: var(--brand-soft); color: var(--brand-dark); border-radius: 6px; padding: 3px 8px; font-weight: 600; white-space: nowrap; }
    .psy-done-badge.alt { background: #FFF7ED; color: #C2410C; }

    .psy-done-actions { display: flex; gap: 8px; flex-wrap: wrap; margin-top: 22px; }
    .psy-done-action { display: inline-flex; align-items: center; justify-content: center; min-height: 44px; border-radius: 6px; padding: 0 16px; font-size: 12px; font-weight: 600; text-decoration: none; border: 1px solid var(--line); background: var(--raised); color: var(--ink); }
    .psy-done-action:hover { background: var(--brand-soft); border-color: var(--brand-line); color: var(--brand-dark); }
    .psy-done-action.primary { background: var(--brand); border-color: var(--brand); color: #fff; }
    .psy-done-action.primary:hover { background: var(--brand-dark); border-color: var(--brand-dark); }

    @media (max-width: 700px) {
        .psy-done-header, .psy-done-body { padding: 16px; }
        .psy-done-meta { text-align: left; }
        .psy-done-stats { grid-template-columns: 1fr; }
    }

    /* Shell peserta untuk halaman status tes */
    body.test-shell .content-wrapper { background: var(--dash-surface, #FBFAF8); }
    body.test-shell .content { padding: 0; }
    body.test-shell .content > .container-fluid { padding: 0; }

    .psy-page {
        min-height: 100vh;
        background: var(--dash-surface, #FBFAF8);
        color: var(--dash-ink, #24211E);
        font-family: 'Source Sans 3', system-ui, -apple-system, 'Segoe UI', sans-serif;
    }
    .psy-page * { box-sizing: border-box; }
    .psy-page a:focus-visible,
    .psy-page button:focus-visible { outline: 2px solid var(--dash-accent-strong, #124F4B); outline-offset: 3px; }

    .psy-topbar { border-bottom: 1px solid var(--dash-line, #E6E0D8); background: var(--dash-raised, #FFFFFF); }
    .psy-topbar-inner {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
        min-height: 56px;
        max-width: var(--shell-max, 1200px);
        margin: 0 auto;
        padding: 0 var(--shell-pad, 24px);
    }
    .psy-brand {
        display: flex;
        flex-direction: column;
        justify-content: center;
        min-height: 44px;
        color: var(--dash-ink, #24211E);
        text-decoration: none;
    }
    .psy-brand-name { font-size: 14px; font-weight: 600; letter-spacing: .14em; }
    .psy-brand-sub { color: var(--dash-muted, #6E665F); font-size: 11px; letter-spacing: .02em; }
    .psy-nav { display: flex; align-items: center; gap: 4px; flex-wrap: wrap; }
    .psy-nav-link {
        display: inline-flex;
        align-items: center;
        min-height: 44px;
        padding: 0 12px;
        border-radius: 6px;
        color: var(--dash-muted, #6E665F);
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
    }
    .psy-nav-link:hover { background: var(--dash-accent-soft, #EAF4F2); color: var(--dash-accent-strong, #124F4B); }
    .psy-nav-link.is-active { background: var(--dash-accent-soft, #EAF4F2); color: var(--dash-accent-strong, #124F4B); }

    .psy-main { max-width: var(--shell-max, 1200px); margin: 0 auto; padding: 20px var(--shell-pad, 24px) 32px; }

    @media (max-width: 600px) {
        .psy-topbar-inner { gap: 8px; min-height: 0; }
        .psy-brand { display: inline-flex; align-items: center; }
        .psy-nav { width: 100%; gap: 0; }
        .psy-nav-link { padding: 0 10px; }
        .psy-main { padding-top: 16px; }
    }
</style>
