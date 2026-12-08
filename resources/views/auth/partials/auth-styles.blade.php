<style>
    body.test-shell {
        background: #FBFAF8;
        color: #24211E;
        font-family: 'Source Sans 3', system-ui, -apple-system, 'Segoe UI', sans-serif;
    }
    body.test-shell .content-wrapper {
        background: #FBFAF8;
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
        background: #FFFFFF;
        border-bottom: 1px solid #E6E0D8;
    }
    .auth-topbar-inner {
        max-width: 1120px;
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
        flex-direction: column;
        justify-content: center;
        min-height: 44px;
        color: #24211E;
        text-decoration: none;
    }
    .auth-brand:hover { color: #24211E; text-decoration: none; }
    .auth-brand-title {
        font-size: 14px;
        font-weight: 700;
        letter-spacing: 0.14em;
        line-height: 1.2;
    }
    .auth-brand-sub {
        font-size: 11px;
        color: #57504A;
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
        min-height: 40px;
        padding: 0 14px;
        border: 1px solid #E6E0D8;
        border-radius: 8px;
        background: #FFFFFF;
        color: #24211E;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        transition: background-color 0.15s ease, border-color 0.15s ease;
    }
    .auth-nav-btn:hover {
        background: #EAF4F2;
        border-color: #BFDCD7;
        color: #124F4B;
        text-decoration: none;
    }

    .auth-main {
        flex: 1 1 auto;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: clamp(24px, 5vw, 48px) 16px;
    }
    .auth-card {
        width: 100%;
        background: #FFFFFF;
        border: 1px solid #E6E0D8;
        border-top: 3px solid #1F6F6B;
        border-radius: 12px;
        padding: clamp(22px, 4vw, 32px);
        box-shadow: 0 8px 28px rgba(36, 33, 30, 0.05);
        animation: authEnter 0.3s cubic-bezier(.22, 1, .36, 1) both;
    }
    .auth-card--login { max-width: 440px; }
    .auth-card--register { max-width: 680px; }

    .auth-kicker {
        margin: 0 0 6px;
        color: #124F4B;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.08em;
        text-transform: uppercase;
    }
    .auth-title {
        margin: 0 0 4px;
        font-size: 24px;
        font-weight: 700;
        color: #24211E;
        line-height: 1.2;
    }
    .auth-subtitle {
        margin: 0 0 22px;
        font-size: 14px;
        color: #57504A;
        line-height: 1.45;
    }

    .auth-section-title {
        margin: 18px 0 10px;
        padding-top: 14px;
        border-top: 1px solid #EFEAE2;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        color: #124F4B;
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
        color: #24211E;
    }
    .auth-label span.req { color: #B91C1C; }
    .auth-input,
    .auth-textarea {
        display: block;
        width: 100%;
        min-height: 44px;
        padding: 9px 12px;
        border: 1px solid #D5CEC4;
        border-radius: 8px;
        background: #FFFFFF;
        color: #24211E;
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
        border-color: #1F6F6B;
        box-shadow: 0 0 0 3px rgba(31, 111, 107, 0.14);
        outline: none;
    }
    .auth-input.is-invalid,
    .auth-textarea.is-invalid {
        border-color: #DC2626;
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
        color: #57504A;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
    }
    .auth-pass-toggle:hover {
        color: #124F4B;
        background: #EAF4F2;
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
        min-height: 36px;
        font-size: 13.5px;
        color: #24211E;
        cursor: pointer;
        margin: 0;
    }
    .auth-check input[type="checkbox"] {
        width: 17px;
        height: 17px;
        accent-color: #1F6F6B;
        cursor: pointer;
    }
    .auth-link {
        color: #124F4B;
        font-size: 13.5px;
        font-weight: 600;
        text-decoration: none;
    }
    .auth-link:hover {
        color: #1F6F6B;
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
        border: 1px solid #1F6F6B;
        border-radius: 8px;
        background: #1F6F6B;
        color: #FFFFFF;
        font-size: 15px;
        font-weight: 600;
        cursor: pointer;
        transition: background-color 0.16s ease, transform 0.14s ease;
    }
    .auth-submit:hover {
        background: #175A57;
        border-color: #175A57;
        transform: translateY(-1px);
    }
    .auth-submit:active { transform: translateY(0); }

    .auth-foot {
        margin-top: 18px;
        padding-top: 16px;
        border-top: 1px solid #EFEAE2;
        text-align: center;
        font-size: 13.5px;
        color: #57504A;
    }

    .auth-nav-btn:focus-visible,
    .auth-pass-toggle:focus-visible,
    .auth-link:focus-visible,
    .auth-submit:focus-visible {
        outline: 2px solid #124F4B;
        outline-offset: 2px;
    }

    @media (max-width: 639.98px) {
        .auth-grid-2 { grid-template-columns: 1fr; gap: 12px; }
        .auth-main { padding: 18px 12px 28px; align-items: flex-start; }
        .auth-card { padding: 20px 16px; }
    }
    @media (prefers-reduced-motion: reduce) {
        .auth-card { animation: none; }
        .auth-submit, .auth-nav-btn { transition: none; }
    }
</style>
