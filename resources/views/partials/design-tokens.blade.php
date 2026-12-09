{{-- Design System Tokens — PSIKOLOGITEST Corporate (Opsi B: Corporate Teal + Warm Neutral) --}}
<style>
    :root {
        /* Palette */
        --color-primary: #1F6F6B;
        --color-primary-hover: #175A57;
        --color-primary-strong: #124F4B;
        --color-primary-soft: #EAF4F2;
        --color-primary-line: #BFDCD7;

        --color-surface: #FBFAF8;
        --color-card: #FFFFFF;
        --color-ink: #24211E;
        --color-muted: #57504A;
        --color-muted-soft: #6E665F;
        --color-border: #E6E0D8;

        /* Semantic Status */
        --color-success: #059669;
        --color-success-soft: #ECFDF5;
        --color-warning: #D97706;
        --color-warning-soft: #FFFBEB;
        --color-destructive: #DC2626;
        --color-destructive-soft: #FEF2F2;

        /* Typography */
        --font-heading: 'Lexend', 'Source Sans 3', system-ui, -apple-system, 'Segoe UI', sans-serif;
        --font-body: 'Source Sans 3', system-ui, -apple-system, 'Segoe UI', sans-serif;
        --font-mono: 'Fira Code', ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;

        /* Radii & Spacing */
        --radius-control: 8px;
        --radius-card: 12px;
        --radius-pill: 999px;
        --space-1: 4px;
        --space-2: 8px;
        --space-3: 12px;
        --space-4: 16px;
        --space-5: 24px;
        --space-6: 32px;

        /* Layout & Focus */
        --shell-max: 1200px;
        --shell-pad: clamp(16px, 2vw, 24px);
        --focus-ring: 2px solid var(--color-primary-strong);

        /* Alias Kompatibilitas Token Lama */
        --dash-accent: var(--color-primary);
        --dash-accent-hover: var(--color-primary-hover);
        --dash-accent-strong: var(--color-primary-strong);
        --dash-accent-soft: var(--color-primary-soft);
        --dash-accent-line: var(--color-primary-line);
        --dash-ink: var(--color-ink);
        --dash-muted: var(--color-muted-soft);
        --dash-line: var(--color-border);
        --dash-surface: var(--color-surface);
        --dash-raised: var(--color-card);

        --brand: var(--color-primary);
        --brand-hover: var(--color-primary-hover);
        --brand-dark: var(--color-primary-strong);
        --brand-soft: var(--color-primary-soft);
        --brand-line: var(--color-primary-line);
        --ink: var(--color-ink);
        --muted: var(--color-muted);
        --line: var(--color-border);
        --surface: var(--color-surface);
        --raised: var(--color-card);
    }

    /* Tipografi Terstandar */
    h1, h2, h3,
    .admin-page-title,
    .app-brand-title,
    .w-brand-title,
    .w-hero h1,
    .auth-title {
        font-family: var(--font-heading);
    }

    .font-data,
    #total-timer,
    #question-timer,
    .psy-timer {
        font-family: var(--font-mono);
        font-variant-numeric: tabular-nums;
    }

    /* Aksesibilitas Fokus Keyboard & Reduced Motion */
    :focus-visible {
        outline: var(--focus-ring);
        outline-offset: 2px;
    }

    @media (prefers-reduced-motion: reduce) {
        *, *::before, *::after {
            animation-duration: 0.01ms !important;
            animation-iteration-count: 1 !important;
            transition-duration: 0.01ms !important;
            scroll-behavior: auto !important;
        }
    }
</style>
