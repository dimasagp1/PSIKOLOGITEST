<style>
    .dashboard-shell,
    .test-list-shell,
    .test-status-shell {
        background: var(--color-surface);
        color: var(--color-ink);
        font-family: var(--font-body);
    }
    .dashboard-shell .main-header,
    .dashboard-shell .main-sidebar,
    .test-list-shell .main-header,
    .test-list-shell .main-sidebar,
    .test-status-shell .main-header,
    .test-status-shell .main-sidebar {
        display: none !important;
    }
    .dashboard-shell .wrapper,
    .test-list-shell .wrapper,
    .test-status-shell .wrapper {
        height: auto;
        overflow: visible;
    }
    .dashboard-shell .content-wrapper,
    .test-list-shell .content-wrapper,
    .test-status-shell .content-wrapper {
        margin: 0 !important;
        height: auto;
        overflow: visible;
        background: var(--color-surface);
    }
    .dashboard-shell .content,
    .test-list-shell .content,
    .test-status-shell .content {
        padding: 0;
    }
    body.dashboard-shell .content > .container-fluid,
    body.test-list-shell .content > .container-fluid,
    body.test-status-shell .content > .container-fluid {
        padding: 0;
    }

    .p-shell a:focus-visible,
    .p-shell button:focus-visible {
        outline: 2px solid var(--color-primary-strong);
        outline-offset: 2px;
    }

    /* Sticky Topbar Peserta */
    .p-topbar {
        position: sticky;
        top: 0;
        z-index: 40;
        background: var(--color-card);
        border-bottom: 1px solid var(--color-border);
    }
    .p-topbar-inner {
        max-width: var(--shell-max);
        margin: 0 auto;
        padding: 8px var(--shell-pad);
        min-height: 58px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px 16px;
        flex-wrap: wrap;
    }
    .p-brand {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        min-height: 44px;
        color: var(--color-ink);
        text-decoration: none;
    }
    .p-brand:hover { color: var(--color-ink); text-decoration: none; }
    .p-brand-mark {
        width: 34px;
        height: 34px;
        border-radius: 8px;
        background: var(--color-primary);
        color: #FFFFFF;
        display: grid;
        place-items: center;
        flex: none;
    }
    .p-brand-text {
        display: flex;
        flex-direction: column;
        justify-content: center;
    }
    .p-brand-name {
        font-family: var(--font-heading);
        font-size: 14px;
        font-weight: 700;
        letter-spacing: 0.12em;
        line-height: 1.2;
    }
    .p-brand-sub {
        color: var(--color-muted);
        font-size: 11px;
        letter-spacing: 0.01em;
    }
    .p-nav {
        display: flex;
        align-items: center;
        gap: 4px;
        flex-wrap: wrap;
    }
    .p-nav-link {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        min-height: 44px;
        padding: 0 12px;
        border-radius: var(--radius-control);
        color: var(--color-muted);
        font-size: 13.5px;
        font-weight: 600;
        text-decoration: none;
        transition: background-color 0.15s ease, color 0.15s ease;
    }
    .p-nav-link:hover {
        background: var(--color-primary-soft);
        color: var(--color-primary-strong);
        text-decoration: none;
    }
    .p-nav-link.is-active {
        background: var(--color-primary-soft);
        color: var(--color-primary-strong);
    }
    .p-nav-link--logout {
        color: var(--color-muted);
    }
    .p-nav-link--logout:hover {
        background: var(--color-destructive-soft);
        color: #991B1B;
    }

    /* Main Container & Typography */
    .p-main {
        max-width: var(--shell-max);
        margin: 0 auto;
        padding: 22px var(--shell-pad) 40px;
    }
    .p-head {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 12px 24px;
        flex-wrap: wrap;
    }
    .p-kicker {
        margin: 0 0 4px;
        color: var(--color-primary-strong);
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.08em;
        text-transform: uppercase;
    }
    .p-main h1 {
        margin: 0;
        font-family: var(--font-heading);
        font-size: clamp(21px, 2.5vw, 25px);
        font-weight: 700;
        letter-spacing: -0.01em;
        line-height: 1.18;
        color: var(--color-ink);
    }
    .p-subtitle {
        margin: 4px 0 0;
        color: var(--color-muted);
        font-size: 13.5px;
    }
    .p-head-pill {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 6px 12px;
        border: 1px solid var(--color-border);
        border-radius: var(--radius-pill);
        background: var(--color-card);
        color: var(--color-muted);
        font-size: 12px;
        font-weight: 600;
    }
    .p-head-pill strong {
        font-family: var(--font-mono);
        font-variant-numeric: tabular-nums;
        color: var(--color-ink);
    }

    .p-section { margin-top: 20px; }
    .p-section-label {
        display: flex;
        align-items: center;
        gap: 8px;
        margin: 0 0 10px;
        color: var(--color-muted);
        font-family: var(--font-heading);
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.08em;
        text-transform: uppercase;
    }
    .p-count {
        padding: 1px 8px;
        border-radius: var(--radius-pill);
        background: var(--color-primary-soft);
        border: 1px solid var(--color-primary-line);
        color: var(--color-primary-strong);
        font-family: var(--font-mono);
        font-variant-numeric: tabular-nums;
        font-size: 11px;
        letter-spacing: 0;
    }

    /* Buttons */
    .p-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        min-height: 44px;
        padding: 0 18px;
        border: 1px solid var(--color-primary-line);
        border-radius: var(--radius-control);
        background: var(--color-card);
        color: var(--color-primary-strong);
        font-size: 13.5px;
        font-weight: 600;
        text-decoration: none;
        white-space: nowrap;
        cursor: pointer;
        transition: background-color 0.15s ease, border-color 0.15s ease, transform 0.14s ease;
    }
    .p-btn:hover {
        background: var(--color-primary-soft);
        border-color: var(--color-primary);
        color: var(--color-primary-strong);
        text-decoration: none;
    }
    .p-btn--primary {
        background: var(--color-primary);
        border-color: var(--color-primary);
        color: #FFFFFF;
    }
    .p-btn--primary:hover {
        background: var(--color-primary-hover);
        border-color: var(--color-primary-hover);
        color: #FFFFFF;
        transform: translateY(-1px);
    }
    .p-btn--quiet {
        border-color: var(--color-border);
        background: var(--color-card);
        color: var(--color-muted);
        font-size: 13px;
    }
    .p-btn--quiet:hover {
        background: var(--color-surface);
        border-color: var(--color-muted);
        color: var(--color-ink);
    }
    .p-btn:disabled {
        background: var(--color-surface);
        border-color: var(--color-border);
        color: var(--color-muted);
        cursor: not-allowed;
        transform: none;
    }

    /* Semantic Badges */
    .p-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        flex: none;
        padding: 3px 9px;
        border: 1px solid var(--color-border);
        border-radius: var(--radius-pill);
        background: var(--color-surface);
        color: var(--color-muted);
        font-size: 11px;
        font-weight: 600;
        white-space: nowrap;
    }
    .p-badge-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: var(--color-muted);
        flex: none;
    }
    .p-badge--active {
        background: var(--color-primary);
        border-color: var(--color-primary);
        color: #FFFFFF;
    }
    .p-badge--active .p-badge-dot { background: #FFFFFF; }
    .p-badge--ready {
        background: var(--color-primary-soft);
        border-color: var(--color-primary-line);
        color: var(--color-primary-strong);
    }
    .p-badge--ready .p-badge-dot { background: var(--color-primary); }
    .p-badge--done {
        background: var(--color-success-soft);
        border-color: #A7F3D0;
        color: #065F46;
    }
    .p-badge--done .p-badge-dot { background: var(--color-success); }
    .p-badge--locked {
        background: var(--color-surface);
        border-color: var(--color-border);
        color: var(--color-muted);
    }

    .p-footer {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        margin-top: 24px;
        padding-top: 16px;
        border-top: 1px solid var(--color-border);
    }

    @media (max-width: 640px) {
        .p-topbar-inner { gap: 6px; padding-top: 6px; padding-bottom: 6px; }
        .p-nav { width: 100%; gap: 2px; }
        .p-nav-link { padding: 0 10px; font-size: 13px; }
        .p-main { padding-top: 16px; }
        .p-footer .p-btn { width: 100%; }
    }
</style>
