<style>
    body.test-shell {
        background: var(--color-surface);
        color: var(--color-ink);
        font-family: var(--font-body);
    }
    body.test-shell .content-wrapper {
        background: var(--color-surface);
        height: auto;
        min-height: 100vh;
        overflow: visible;
    }
    body.test-shell .content {
        padding: 0;
    }
    body.test-shell .content > .container-fluid {
        padding: 0;
    }

    @keyframes authEnter {
        from { opacity: 0; transform: translateY(8px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .auth-shell {
        min-height: 100vh;
        display: flex;
        flex-direction: column;
    }
    .auth-topbar {
        position: sticky;
        top: 0;
        z-index: 40;
        background: var(--color-card);
        border-bottom: 1px solid var(--color-border);
    }
    .auth-topbar-inner {
        max-width: 1160px;
        margin: 0 auto;
        padding: 10px clamp(16px, 3vw, 24px);
        min-height: 58px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
    }
    .auth-brand {
        display: inline-flex;
        align-items: center;
        gap: 11px;
        min-height: 44px;
        color: var(--color-ink);
        text-decoration: none;
    }
    .auth-brand:hover { color: var(--color-ink); text-decoration: none; }
    .auth-brand-mark {
        width: 36px;
        height: 36px;
        border-radius: 9px;
        background: var(--color-primary);
        color: #FFFFFF;
        display: grid;
        place-items: center;
        flex: none;
    }
    .auth-brand-text {
        display: flex;
        flex-direction: column;
        justify-content: center;
    }
    .auth-brand-title {
        font-family: var(--font-heading);
        font-size: 15px;
        font-weight: 700;
        letter-spacing: 0.12em;
        line-height: 1.2;
    }
    .auth-brand-sub {
        font-size: 11.5px;
        color: var(--color-muted);
    }
    .auth-top-links {
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .auth-nav-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        min-height: 44px;
        padding: 0 15px;
        border: 1px solid var(--color-border);
        border-radius: var(--radius-control);
        background: var(--color-card);
        color: var(--color-ink);
        font-size: 13.5px;
        font-weight: 600;
        text-decoration: none;
        transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease;
    }
    .auth-nav-btn:hover {
        background: var(--color-primary-soft);
        border-color: var(--color-primary-line);
        color: var(--color-primary-strong);
        text-decoration: none;
    }
    .auth-nav-btn--primary {
        background: var(--color-primary);
        border-color: var(--color-primary);
        color: #FFFFFF;
    }
    .auth-nav-btn--primary:hover {
        background: var(--color-primary-hover);
        border-color: var(--color-primary-hover);
        color: #FFFFFF;
    }

    /* Main Split Container */
    .auth-main {
        flex: 1 1 auto;
        width: 100%;
        max-width: 1160px;
        margin: 0 auto;
        padding: clamp(24px, 4.5vw, 48px) clamp(16px, 3vw, 24px);
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .auth-layout {
        width: 100%;
        display: grid;
        gap: clamp(24px, 4vw, 44px);
        align-items: start;
        animation: authEnter 0.28s cubic-bezier(.22, 1, .36, 1) both;
    }
    .auth-layout--login {
        max-width: 960px;
        grid-template-columns: minmax(0, 1fr) minmax(0, 440px);
        align-items: center;
    }
    .auth-layout--register {
        max-width: 1080px;
        grid-template-columns: minmax(0, 340px) minmax(0, 1fr);
    }

    /* Side Information Panel */
    .auth-aside {
        background: var(--color-card);
        border: 1px solid var(--color-border);
        border-radius: var(--radius-card);
        padding: 24px 22px;
    }
    .auth-layout--register .auth-aside {
        position: sticky;
        top: 84px;
    }
    .auth-aside-kicker {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 10px;
        border-radius: 6px;
        background: var(--color-primary-soft);
        border: 1px solid var(--color-primary-line);
        color: var(--color-primary-strong);
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        margin-bottom: 12px;
    }
    .auth-aside h2 {
        margin: 0 0 8px;
        font-family: var(--font-heading);
        font-size: clamp(20px, 2.2vw, 24px);
        font-weight: 700;
        line-height: 1.24;
        color: var(--color-ink);
    }
    .auth-aside-desc {
        margin: 0 0 18px;
        font-size: 14px;
        color: var(--color-muted);
        line-height: 1.55;
    }
    .auth-guide-list {
        list-style: none;
        margin: 0;
        padding: 0;
        display: grid;
        gap: 10px;
    }
    .auth-guide-item {
        display: grid;
        grid-template-columns: 30px minmax(0, 1fr);
        gap: 10px;
        align-items: start;
        padding: 10px 12px;
        border: 1px solid var(--color-border);
        border-radius: var(--radius-control);
        background: var(--color-surface);
    }
    .auth-guide-num {
        width: 30px;
        height: 30px;
        border-radius: 7px;
        background: var(--color-card);
        border: 1px solid var(--color-primary-line);
        color: var(--color-primary-strong);
        font-family: var(--font-mono);
        font-variant-numeric: tabular-nums;
        font-size: 11px;
        font-weight: 700;
        display: grid;
        place-items: center;
    }
    .auth-guide-item strong {
        display: block;
        font-family: var(--font-heading);
        font-size: 13px;
        color: var(--color-ink);
        line-height: 1.3;
    }
    .auth-guide-item div > span {
        display: block;
        font-size: 12.5px;
        color: var(--color-muted);
        margin-top: 2px;
        line-height: 1.4;
    }
    .auth-aside-note {
        margin: 16px 0 0;
        padding-top: 12px;
        border-top: 1px solid var(--color-border);
        font-size: 12.5px;
        color: var(--color-muted);
        display: flex;
        align-items: flex-start;
        gap: 8px;
        line-height: 1.45;
    }
    .auth-aside-note i {
        color: var(--color-primary);
        margin-top: 3px;
    }

    /* Form Card */
    .auth-card {
        width: 100%;
        background: var(--color-card);
        border: 1px solid var(--color-border);
        border-top: 3px solid var(--color-primary);
        border-radius: var(--radius-card);
        padding: clamp(22px, 3.5vw, 30px);
        box-shadow: 0 8px 28px rgba(36, 33, 30, 0.05);
    }

    .auth-kicker {
        margin: 0 0 5px;
        color: var(--color-primary-strong);
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.08em;
        text-transform: uppercase;
    }
    .auth-title {
        margin: 0 0 4px;
        font-family: var(--font-heading);
        font-size: 23px;
        font-weight: 700;
        color: var(--color-ink);
        line-height: 1.22;
    }
    .auth-subtitle {
        margin: 0 0 20px;
        font-size: 14px;
        color: var(--color-muted);
        line-height: 1.45;
    }

    .auth-section-title {
        margin: 18px 0 10px;
        padding-top: 14px;
        border-top: 1px solid #EFEAE2;
        font-family: var(--font-heading);
        font-size: 11.5px;
        font-weight: 700;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        color: var(--color-primary-strong);
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .auth-section-num {
        font-family: var(--font-mono);
        font-variant-numeric: tabular-nums;
        font-size: 11px;
        padding: 2px 6px;
        border-radius: 5px;
        background: var(--color-primary-soft);
        border: 1px solid var(--color-primary-line);
        color: var(--color-primary-strong);
    }
    .auth-section-title:first-of-type {
        margin-top: 0;
        padding-top: 0;
        border-top: none;
    }

    .auth-grid-2 {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px;
    }
    .auth-field {
        margin-bottom: 14px;
    }
    .auth-grid-2 .auth-field {
        margin-bottom: 0;
    }
    .auth-label {
        display: block;
        margin-bottom: 5px;
        font-size: 13px;
        font-weight: 600;
        color: var(--color-ink);
    }
    .auth-label span.req { color: #B91C1C; }
    .auth-input,
    .auth-textarea {
        display: block;
        width: 100%;
        min-height: 44px;
        padding: 9px 12px;
        border: 1px solid #D5CEC4;
        border-radius: var(--radius-control);
        background: var(--color-card);
        color: var(--color-ink);
        font-size: 15px;
        line-height: 1.4;
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }
    .auth-textarea {
        min-height: 82px;
        resize: vertical;
    }
    .auth-input:focus,
    .auth-textarea:focus {
        border-color: var(--color-primary);
        box-shadow: 0 0 0 3px rgba(31, 111, 107, 0.14);
        outline: none;
    }
    .auth-input.is-invalid,
    .auth-textarea.is-invalid {
        border-color: var(--color-destructive);
    }

    .auth-pass-wrap {
        position: relative;
    }
    .auth-pass-wrap .auth-input {
        padding-right: 46px;
    }
    .auth-pass-toggle {
        position: absolute;
        right: 2px;
        top: 50%;
        transform: translateY(-50%);
        width: 40px;
        height: 40px;
        border: none;
        border-radius: 6px;
        background: transparent;
        color: var(--color-muted);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
    }
    .auth-pass-toggle:hover {
        color: var(--color-primary-strong);
        background: var(--color-primary-soft);
    }

    .auth-error {
        display: block;
        margin-top: 5px;
        font-size: 12.5px;
        font-weight: 600;
        color: #B91C1C;
    }

    .auth-row-between {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 18px;
    }
    .auth-check {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        min-height: 40px;
        font-size: 13.5px;
        color: var(--color-ink);
        cursor: pointer;
        margin: 0;
    }
    .auth-check input[type="checkbox"] {
        width: 17px;
        height: 17px;
        accent-color: var(--color-primary);
        cursor: pointer;
    }
    .auth-link {
        color: var(--color-primary-strong);
        font-size: 13.5px;
        font-weight: 600;
        text-decoration: none;
    }
    .auth-link:hover {
        color: var(--color-primary);
        text-decoration: underline;
    }

    .auth-submit {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        width: 100%;
        min-height: 46px;
        padding: 0 20px;
        border: 1px solid var(--color-primary);
        border-radius: var(--radius-control);
        background: var(--color-primary);
        color: #FFFFFF;
        font-size: 15px;
        font-weight: 600;
        cursor: pointer;
        transition: background-color 0.16s ease, transform 0.14s ease;
    }
    .auth-submit:hover {
        background: var(--color-primary-hover);
        border-color: var(--color-primary-hover);
        transform: translateY(-1px);
    }
    .auth-submit:active { transform: translateY(0); }

    .auth-foot {
        margin-top: 18px;
        padding-top: 16px;
        border-top: 1px solid #EFEAE2;
        text-align: center;
        font-size: 13.5px;
        color: var(--color-muted);
    }

    .auth-nav-btn:focus-visible,
    .auth-pass-toggle:focus-visible,
    .auth-link:focus-visible,
    .auth-submit:focus-visible {
        outline: 2px solid var(--color-primary-strong);
        outline-offset: 2px;
    }

    @media (max-width: 959.98px) {
        .auth-layout--login,
        .auth-layout--register {
            grid-template-columns: 1fr;
            max-width: 680px;
        }
        .auth-layout--login {
            max-width: 460px;
        }
        .auth-aside {
            order: 2;
            position: static !important;
        }
        .auth-card {
            order: 1;
        }
    }

    @media (max-width: 639.98px) {
        .auth-grid-2 { grid-template-columns: 1fr; gap: 12px; }
        .auth-main { padding: 18px 12px 28px; align-items: flex-start; }
        .auth-card { padding: 20px 16px; }
        .auth-aside { padding: 18px 16px; }
        .auth-top-links { width: 100%; }
        .auth-top-links .auth-nav-btn { flex: 1 1 auto; }
    }
    @media (prefers-reduced-motion: reduce) {
        .auth-layout { animation: none; }
        .auth-submit, .auth-nav-btn { transition: none; transform: none; }
    }
</style>
