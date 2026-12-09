{{-- Shared card styles for completed test status (psychological tests and Kraepelin). --}}
@include('test.partials.participant-shell-styles')
<style>
    body.test-shell .content-wrapper { background: var(--color-surface, #FBFAF8); }
    body.test-shell .content { padding: 0; }
    body.test-shell .content > .container-fluid { padding: 0; }

    .psy-done {
        --brand: var(--color-primary, #1F6F6B);
        --brand-dark: var(--color-primary-strong, #124F4B);
        --brand-soft: var(--color-primary-soft, #EAF4F2);
        --brand-line: var(--color-primary-line, #BFDCD7);
        --ink: var(--color-ink, #24211E);
        --muted: var(--color-muted, #57504A);
        --line: var(--color-border, #E6E0D8);
        --surface: var(--color-surface, #FBFAF8);
        --raised: var(--color-card, #FFFFFF);
        max-width: 920px;
        margin: 0 auto;
        background: var(--raised);
        border: 1px solid var(--line);
        border-top: 3px solid var(--color-success, #059669);
        border-radius: var(--radius-card, 12px);
        overflow: hidden;
        box-shadow: 0 6px 20px rgba(36, 33, 30, .05);
        color: var(--ink);
        font-family: var(--font-body, 'Source Sans 3', system-ui, -apple-system, 'Segoe UI', sans-serif);
    }
    .psy-done * { box-sizing: border-box; }
    .psy-done-header {
        padding: 18px 22px;
        border-bottom: 1px solid var(--line);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
    }
    .psy-done-title { display: flex; align-items: center; gap: 12px; }
    .psy-done-check {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        background: var(--color-success-soft, #ECFDF5);
        border: 1px solid #A7F3D0;
        color: var(--color-success, #059669);
        display: grid;
        place-items: center;
        font-size: 16px;
        flex: none;
    }
    .psy-done-title h1, .psy-done-title h2 {
        margin: 0;
        font-family: var(--font-heading, 'Lexend', sans-serif);
        font-size: 20px;
        font-weight: 700;
        line-height: 1.2;
        color: var(--ink);
    }
    .psy-done-title p { margin: 4px 0 0; font-size: 13px; color: var(--muted); font-weight: 600; }
    .psy-done-meta {
        text-align: right;
        font-family: var(--font-mono, monospace);
        font-variant-numeric: tabular-nums;
        font-size: 11.5px;
        color: var(--muted);
    }
    .psy-done-meta strong { display: block; color: var(--ink); font-size: 12.5px; margin-bottom: 3px; }

    .psy-done-body { padding: 20px 22px 24px; }
    .psy-done-alert {
        background: var(--brand-soft);
        border: 1px solid var(--brand-line);
        border-left: 4px solid var(--brand);
        color: var(--brand-dark);
        border-radius: var(--radius-control, 8px);
        padding: 12px 14px;
        font-size: 13px;
        line-height: 1.5;
        margin-bottom: 18px;
    }
    .psy-done-alert strong { display: block; margin-bottom: 2px; font-family: var(--font-heading, sans-serif); }

    .psy-done-stats { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 10px; margin-bottom: 20px; }
    .psy-done-stat {
        background: var(--surface);
        border: 1px solid var(--line);
        border-radius: var(--radius-control, 8px);
        padding: 12px 14px;
    }
    .psy-done-stat span {
        display: block;
        font-size: 10.5px;
        font-weight: 700;
        letter-spacing: .07em;
        text-transform: uppercase;
        color: var(--muted);
    }
    .psy-done-stat strong {
        display: block;
        font-size: 14px;
        margin-top: 4px;
        font-weight: 700;
        color: var(--ink);
    }
    .psy-done-stat strong.is-data {
        font-family: var(--font-mono, monospace);
        font-variant-numeric: tabular-nums;
    }

    .psy-done-actions { display: flex; gap: 10px; flex-wrap: wrap; padding-top: 16px; border-top: 1px solid var(--line); }
    .psy-done-actions form { margin: 0; }

    @media (max-width: 767.98px) {
        .psy-done-header, .psy-done-body { padding: 16px; }
        .psy-done-meta { text-align: left; }
        .psy-done-stats { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .psy-done-actions .p-btn,
        .psy-done-actions form { width: 100%; }
    }
    @media (max-width: 479.98px) {
        .psy-done-stats { grid-template-columns: 1fr; }
    }
</style>
