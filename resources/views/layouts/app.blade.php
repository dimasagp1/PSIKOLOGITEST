<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') - @yield('brand_suffix', 'PSIKOLOGITEST')</title>
    
    <!-- AdminLTE -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Fira+Code:wght@500;600;700&family=Lexend:wght@500;600;700&family=Source+Sans+3:wght@400;600;700&display=swap" rel="stylesheet">

    @include('partials.design-tokens')

    <style>

        /* Layout Dasar */
        .wrapper {
            min-height: 100vh;
        }
        body.test-shell .wrapper {
            height: 100vh;
            overflow: hidden;
        }

        /* Halaman tes: tanpa navbar admin, area scroll tetap aktif */
        body.test-shell .content-wrapper {
            margin: 0;
            height: 100vh;
            overflow-y: auto;
        }

        /* Tema terpadu Admin & HR PSIKOLOGITEST (Top Navbar Penuh & Lega) */
        body:not(.test-shell):not(.dashboard-shell):not(.test-list-shell):not(.test-status-shell) {
            background: var(--dash-surface);
            color: var(--dash-ink);
            font-family: 'Source Sans 3', system-ui, -apple-system, 'Segoe UI', sans-serif;
        }
        body:not(.test-shell):not(.dashboard-shell):not(.test-list-shell):not(.test-status-shell) .wrapper {
            height: auto;
            min-height: 100vh;
            overflow: visible;
        }
        body:not(.test-shell):not(.dashboard-shell):not(.test-list-shell):not(.test-status-shell) .main-header {
            position: sticky;
            top: 0;
            left: 0;
            right: 0;
            margin-left: 0 !important;
            z-index: 1030;
            border-bottom: 1px solid var(--dash-line);
            background: var(--dash-raised);
            box-shadow: 0 1px 3px rgba(36, 33, 30, 0.04);
            padding: 0;
        }
        body:not(.test-shell):not(.dashboard-shell):not(.test-list-shell):not(.test-status-shell) .content-wrapper {
            margin-left: 0 !important;
            margin-top: 0 !important;
            height: auto;
            min-height: calc(100vh - 61px);
            overflow-y: visible;
            background: var(--dash-surface);
        }
        body:not(.test-shell):not(.dashboard-shell):not(.test-list-shell):not(.test-status-shell) .content {
            padding: 22px clamp(16px, 2vw, 24px) 40px;
        }
        body:not(.test-shell):not(.dashboard-shell):not(.test-list-shell):not(.test-status-shell) .content > .container-fluid,
        body:not(.test-shell):not(.dashboard-shell):not(.test-list-shell):not(.test-status-shell) .content > .container-fluid > .container-fluid {
            max-width: 1320px;
            margin-left: auto;
            margin-right: auto;
            padding-left: 0 !important;
            padding-right: 0 !important;
        }
        body:not(.test-shell):not(.dashboard-shell):not(.test-list-shell):not(.test-status-shell) .content > .container-fluid > .admin-form-wrap {
            max-width: 900px !important;
            margin-left: auto;
            margin-right: auto;
        }
        body:not(.test-shell):not(.dashboard-shell):not(.test-list-shell):not(.test-status-shell) .content .row {
            margin-left: -8px;
            margin-right: -8px;
        }
        body:not(.test-shell):not(.dashboard-shell):not(.test-list-shell):not(.test-status-shell) .content .row > [class*="col-"] {
            padding-left: 8px;
            padding-right: 8px;
        }
        body:not(.test-shell):not(.dashboard-shell):not(.test-list-shell):not(.test-status-shell) .btn-primary {
            background-color: var(--dash-accent);
            border-color: var(--dash-accent);
        }
        body:not(.test-shell):not(.dashboard-shell):not(.test-list-shell):not(.test-status-shell) .btn-primary:hover,
        body:not(.test-shell):not(.dashboard-shell):not(.test-list-shell):not(.test-status-shell) .btn-primary:focus {
            background-color: var(--dash-accent-hover);
            border-color: var(--dash-accent-hover);
        }
        body:not(.test-shell):not(.dashboard-shell):not(.test-list-shell):not(.test-status-shell) .form-control:focus {
            border-color: var(--dash-accent);
            box-shadow: 0 0 0 0.18rem rgba(31, 111, 107, 0.16);
        }

        /* Top Navbar Admin & HR */
        .app-topbar-inner {
            max-width: 1320px;
            width: 100%;
            margin: 0 auto;
            padding: 0 clamp(16px, 2vw, 24px);
            min-height: 60px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
        }
        .app-brand {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            min-height: 44px;
            text-decoration: none;
            color: var(--color-ink);
        }
        .app-brand:hover { color: var(--color-ink); text-decoration: none; }
        .app-brand-mark {
            width: 34px;
            height: 34px;
            border-radius: 8px;
            background: var(--color-primary);
            color: #FFFFFF;
            display: grid;
            place-items: center;
            flex: none;
        }
        .app-brand-text {
            display: inline-flex;
            flex-direction: column;
            justify-content: center;
        }
        .app-brand-title {
            font-family: var(--font-heading);
            font-size: 14.5px;
            font-weight: 700;
            letter-spacing: 0.12em;
            color: var(--color-ink);
            line-height: 1.2;
        }
        .app-brand-sub {
            font-size: 11px;
            color: var(--color-muted);
            margin-top: 2px;
            line-height: 1.2;
        }
        .app-nav-toggle {
            display: none;
            align-items: center;
            justify-content: center;
            min-width: 44px;
            min-height: 44px;
            border: 1px solid var(--dash-line);
            border-radius: 8px;
            background: var(--dash-surface);
            color: var(--dash-ink);
            cursor: pointer;
            transition: background-color 0.15s ease, border-color 0.15s ease;
        }
        .app-nav-toggle:hover {
            background: var(--dash-accent-soft);
            border-color: var(--dash-accent-line);
            color: var(--dash-accent-strong);
        }
        .app-topbar-collapse {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex: 1 1 auto;
            gap: 14px;
        }
        @media (min-width: 992px) {
            .app-topbar-collapse.collapse:not(.show) {
                display: flex !important;
            }
        }
        .app-nav-links {
            display: flex;
            align-items: center;
            gap: 4px;
            list-style: none;
            margin: 0;
            padding: 0;
        }
        .app-nav-link {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            min-height: 40px;
            padding: 0 12px;
            border-radius: 8px;
            color: #57504A;
            font-size: 13.5px;
            font-weight: 600;
            text-decoration: none;
            white-space: nowrap;
            transition: background-color 0.15s ease, color 0.15s ease;
        }
        .app-nav-link:hover {
            background: var(--dash-surface);
            color: var(--dash-accent-strong);
            text-decoration: none;
        }
        .app-nav-link.is-active {
            background: var(--dash-accent-soft);
            color: var(--dash-accent-strong);
            box-shadow: inset 0 -2px 0 var(--dash-accent);
        }
        .app-nav-right {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-left: auto;
        }
        .app-nav-search {
            display: flex;
            align-items: center;
            position: relative;
        }
        .app-nav-search input {
            width: 190px;
            height: 36px;
            padding: 0 34px 0 12px;
            border: 1px solid var(--dash-line);
            border-radius: 8px;
            background: var(--dash-surface);
            color: var(--dash-ink);
            font-size: 13px;
            transition: width 0.2s ease, border-color 0.15s ease, background-color 0.15s ease;
        }
        .app-nav-search input:focus {
            width: 230px;
            background: #FFFFFF;
            border-color: var(--dash-accent);
            outline: none;
        }
        .app-nav-search button {
            position: absolute;
            right: 4px;
            top: 50%;
            transform: translateY(-50%);
            width: 28px;
            height: 28px;
            border: none;
            background: transparent;
            color: #57504A;
            border-radius: 6px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        .app-nav-search button:hover { color: var(--dash-accent-strong); }

        .app-user-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            min-height: 40px;
            padding: 4px 10px 4px 6px;
            border: 1px solid var(--dash-line);
            border-radius: 9px;
            background: var(--dash-raised);
            color: var(--dash-ink);
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            transition: border-color 0.15s ease, background-color 0.15s ease;
        }
        .app-user-btn:hover {
            border-color: var(--dash-accent-line);
            background: var(--dash-surface);
            color: var(--dash-ink);
            text-decoration: none;
        }
        .app-user-avatar {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: var(--dash-accent);
            color: #FFFFFF;
            font-size: 11px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .app-role-badge {
            padding: 2px 7px;
            border-radius: 5px;
            background: var(--color-primary-soft);
            border: 1px solid var(--color-primary-line);
            color: var(--color-primary-strong);
            font-family: var(--font-mono);
            font-size: 10.5px;
            font-weight: 700;
            letter-spacing: 0.04em;
            text-transform: uppercase;
        }
        .app-user-menu {
            min-width: 230px;
            padding: 6px 0;
            border: 1px solid var(--dash-line);
            border-radius: 10px;
            box-shadow: 0 8px 24px rgba(36, 33, 30, 0.1);
        }
        .app-user-menu-head {
            padding: 8px 14px 10px;
            border-bottom: 1px solid #EFEAE2;
        }
        .app-nav-link:focus-visible,
        .app-nav-toggle:focus-visible,
        .app-user-btn:focus-visible,
        .app-nav-search button:focus-visible {
            outline: 2px solid var(--dash-accent-strong);
            outline-offset: 2px;
        }

        @media (max-width: 991.98px) {
            .app-topbar-inner { min-height: 54px; padding: 6px 14px; }
            .app-nav-toggle {
                display: inline-flex;
                gap: 6px;
                padding: 0 12px;
                font-size: 13px;
                font-weight: 600;
            }
            .app-topbar-collapse {
                flex-basis: 100%;
                flex-direction: column;
                align-items: stretch;
                padding: 10px 0 12px;
                border-top: 1px solid var(--dash-line);
                gap: 10px;
            }
            .app-topbar-collapse.show,
            .app-topbar-collapse.collapsing { display: flex; }
            .app-nav-links {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 6px;
            }
            .app-nav-link {
                min-height: 42px;
                padding: 0 10px;
                font-size: 13px;
                border: 1px solid var(--dash-line);
                background: var(--dash-surface);
                justify-content: flex-start;
                overflow: hidden;
            }
            .app-nav-link span {
                overflow: hidden;
                text-overflow: ellipsis;
            }
            .app-nav-link.is-active {
                border-color: var(--dash-accent-line);
                box-shadow: none;
            }
            .app-nav-right {
                margin-left: 0;
                flex-direction: column;
                align-items: stretch;
                gap: 8px;
            }
            .app-nav-search input,
            .app-nav-search input:focus { width: 100%; height: 42px; font-size: 15px; }
            .app-nav-search button { width: 40px; height: 40px; }
            .app-mobile-account {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 10px;
                padding: 10px 12px;
                border: 1px solid var(--dash-line);
                border-radius: 9px;
                background: var(--dash-surface);
            }
            .app-mobile-account-info {
                display: flex;
                align-items: center;
                gap: 10px;
                min-width: 0;
            }
            .app-mobile-account-meta {
                min-width: 0;
            }
            .app-mobile-account-meta strong {
                display: flex;
                align-items: center;
                gap: 6px;
                font-size: 13px;
                color: var(--dash-ink);
            }
            .app-mobile-account-meta span {
                display: block;
                font-size: 11.5px;
                color: #57504A;
                overflow: hidden;
                text-overflow: ellipsis;
                white-space: nowrap;
            }
        }
        body:not(.test-shell):not(.dashboard-shell):not(.test-list-shell):not(.test-status-shell) .card {
            border: 1px solid var(--color-border);
            border-radius: var(--radius-card);
            box-shadow: 0 2px 8px rgba(36, 33, 30, 0.04);
        }
        body:not(.test-shell):not(.dashboard-shell):not(.test-list-shell):not(.test-status-shell) .card.admin-card-accent {
            border-top: 3px solid var(--color-primary);
        }
        body:not(.test-shell):not(.dashboard-shell):not(.test-list-shell):not(.test-status-shell) .card-title {
            font-family: var(--font-heading);
            color: var(--color-ink);
        }
        body:not(.test-shell):not(.dashboard-shell):not(.test-list-shell):not(.test-status-shell) .card-header {
            background: var(--color-card);
            border-bottom: 1px solid var(--color-border);
        }
        body:not(.test-shell):not(.dashboard-shell):not(.test-list-shell):not(.test-status-shell) .card-header.bg-primary,
        body:not(.test-shell):not(.dashboard-shell):not(.test-list-shell):not(.test-status-shell) .card-header.bg-success {
            background: var(--dash-accent) !important;
            border-bottom-color: var(--dash-accent);
        }
        .admin-page-head {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 12px 20px;
            flex-wrap: wrap;
            margin-bottom: 18px;
        }
        .admin-page-kicker {
            margin: 0 0 3px;
            color: var(--color-primary-strong);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }
        .admin-page-title {
            margin: 0;
            font-family: var(--font-heading);
            font-size: 23px;
            font-weight: 700;
            color: var(--color-ink);
            line-height: 1.2;
        }
        .admin-page-sub {
            margin: 4px 0 0;
            color: var(--color-muted);
            font-size: 13.5px;
        }
        .admin-page-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }
        .admin-kpi-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 18px;
        }
        .admin-kpi {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 16px 18px;
            border: 1px solid var(--color-border);
            border-top: 3px solid var(--color-border);
            border-radius: var(--radius-card);
            background: var(--color-card);
            color: var(--color-ink);
            text-decoration: none;
            transition: border-color 0.15s ease, transform 0.14s ease, box-shadow 0.15s ease;
        }
        .admin-kpi:hover {
            color: var(--color-ink);
            text-decoration: none;
            border-color: var(--color-primary-line);
            transform: translateY(-1px);
            box-shadow: 0 4px 14px rgba(36, 33, 30, 0.05);
        }
        .admin-kpi--accent { border-top-color: var(--color-primary); }
        .admin-kpi--warn { border-top-color: var(--color-warning); }
        .admin-kpi-label {
            color: var(--color-muted);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.06em;
            text-transform: uppercase;
        }
        .admin-kpi-value {
            margin: 6px 0 3px;
            font-family: var(--font-heading);
            font-variant-numeric: tabular-nums;
            font-size: 26px;
            font-weight: 700;
            color: var(--color-ink);
            line-height: 1.15;
        }
        .admin-kpi-foot {
            color: var(--dash-accent-strong);
            font-size: 12px;
            font-weight: 600;
        }
        @media (max-width: 991.98px) {
            .admin-kpi-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }
        @media (max-width: 575.98px) {
            .admin-kpi-grid { grid-template-columns: 1fr; }
        }

        /* Gaya Tabel Profesional Terpadu Admin & HR */
        body:not(.test-shell):not(.dashboard-shell):not(.test-list-shell):not(.test-status-shell) .card .table,
        body:not(.test-shell):not(.dashboard-shell):not(.test-list-shell):not(.test-status-shell) .modal .table {
            margin-bottom: 0;
            font-size: 13.5px;
            color: var(--dash-ink);
            font-variant-numeric: tabular-nums;
        }
        body:not(.test-shell):not(.dashboard-shell):not(.test-list-shell):not(.test-status-shell) .card .table thead th,
        body:not(.test-shell):not(.dashboard-shell):not(.test-list-shell):not(.test-status-shell) .modal .table thead th {
            background: #FBFAF8;
            color: #57504A;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            padding: 12px 18px;
            border-top: none;
            border-bottom: 1px solid var(--dash-line);
            white-space: nowrap;
            vertical-align: middle;
        }
        body:not(.test-shell):not(.dashboard-shell):not(.test-list-shell):not(.test-status-shell) .card .table tbody td,
        body:not(.test-shell):not(.dashboard-shell):not(.test-list-shell):not(.test-status-shell) .modal .table tbody td {
            padding: 13px 18px;
            border-top: 1px solid #EFEAE2;
            vertical-align: middle;
            line-height: 1.45;
        }
        body:not(.test-shell):not(.dashboard-shell):not(.test-list-shell):not(.test-status-shell) .card .table tbody tr:first-child td,
        body:not(.test-shell):not(.dashboard-shell):not(.test-list-shell):not(.test-status-shell) .modal .table tbody tr:first-child td {
            border-top: none;
        }
        body:not(.test-shell):not(.dashboard-shell):not(.test-list-shell):not(.test-status-shell) .card .table-hover tbody tr,
        body:not(.test-shell):not(.dashboard-shell):not(.test-list-shell):not(.test-status-shell) .modal .table-hover tbody tr {
            transition: background-color 0.14s ease;
        }
        body:not(.test-shell):not(.dashboard-shell):not(.test-list-shell):not(.test-status-shell) .card .table-hover tbody tr:hover,
        body:not(.test-shell):not(.dashboard-shell):not(.test-list-shell):not(.test-status-shell) .modal .table-hover tbody tr:hover {
            background-color: #F4F9F8;
        }
        .table-actions-group {
            display: inline-flex;
            align-items: center;
            justify-content: flex-end;
            flex-wrap: nowrap;
            gap: 6px;
        }
        .admin-pill {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 3px 9px;
            border-radius: 6px;
            font-size: 11.5px;
            font-weight: 600;
            line-height: 1.3;
            border: 1px solid transparent;
            white-space: nowrap;
        }
        .admin-pill--teal { background: #EAF4F2; border-color: #BFDCD7; color: #124F4B; }
        .admin-pill--green { background: #DCFCE7; border-color: #86EFAC; color: #14532D; }
        .admin-pill--amber { background: #FEF3C7; border-color: #FCD34D; color: #78350F; }
        .admin-pill--orange { background: #FFEDD5; border-color: #FDBA74; color: #7C2D12; }
        .admin-pill--red { background: #FEE2E2; border-color: #FCA5A5; color: #7F1D1D; }
        .admin-pill--neutral { background: #F3F4F6; border-color: #D1D5DB; color: #374151; }
        .admin-pill--sub { background: #FBFAF8; border-color: #E6E0D8; color: #57504A; }

        .admin-result-item {
            display: grid;
            grid-template-columns: 92px minmax(0, 1fr);
            align-items: baseline;
            gap: 12px;
        }
        @media (max-width: 767.98px) {
            body:not(.test-shell):not(.dashboard-shell):not(.test-list-shell):not(.test-status-shell) .content {
                padding: 16px 12px 28px;
            }
            .admin-page-head {
                flex-direction: column;
                align-items: stretch;
                gap: 12px;
                margin-bottom: 14px;
            }
            .admin-page-title { font-size: 20px; }
            .admin-page-actions {
                width: 100%;
                gap: 8px;
            }
            .admin-page-actions > a,
            .admin-page-actions > button,
            .admin-page-actions > .btn-group {
                min-height: 40px;
                flex: 1 1 auto;
                display: inline-flex;
                align-items: center;
                justify-content: center;
            }
            .admin-page-actions > .btn-group > button {
                width: 100%;
                min-height: 40px;
            }
            body:not(.test-shell):not(.dashboard-shell):not(.test-list-shell):not(.test-status-shell) .card-header {
                padding: 12px 14px;
                flex-wrap: wrap;
                gap: 8px;
            }
            body:not(.test-shell):not(.dashboard-shell):not(.test-list-shell):not(.test-status-shell) .card-body:not(.p-0) {
                padding: 14px;
            }
            body:not(.test-shell):not(.dashboard-shell):not(.test-list-shell):not(.test-status-shell) .card-body form .form-control,
            body:not(.test-shell):not(.dashboard-shell):not(.test-list-shell):not(.test-status-shell) .card-body form select {
                min-height: 42px;
                font-size: 15px;
            }
            body:not(.test-shell):not(.dashboard-shell):not(.test-list-shell):not(.test-status-shell) .card-body form .btn {
                min-height: 42px;
            }

            /* Kartu tabel responsif mobile (grid 2 kolom ringkas agar tidak memanjang) */
            .table-responsive:has(.mobile-card-table) {
                overflow-x: visible;
            }
            .mobile-card-table thead {
                display: none;
            }
            .mobile-card-table,
            .mobile-card-table tbody {
                display: block;
                width: 100%;
            }
            .mobile-card-table tbody tr {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 8px;
                padding: 12px;
                border-top: none !important;
                border-bottom: 8px solid var(--dash-surface);
                background: var(--dash-raised);
            }
            .mobile-card-table tbody tr:last-child {
                border-bottom: none;
            }
            .mobile-card-table tbody td {
                display: flex !important;
                flex-direction: column;
                align-items: flex-start !important;
                gap: 3px;
                width: 100% !important;
                padding: 7px 9px !important;
                border: 1px solid #EFEAE2 !important;
                border-radius: 7px;
                background: #FBFAF8;
                text-align: left !important;
                white-space: normal !important;
                min-width: 0;
            }
            .mobile-card-table tbody td[data-label]::before {
                content: attr(data-label);
                font-size: 10px;
                font-weight: 700;
                letter-spacing: 0.05em;
                text-transform: uppercase;
                color: #57504A;
                line-height: 1.2;
            }
            .mobile-card-table tbody td.mobile-cell-head {
                grid-column: 1 / -1;
                flex-direction: row;
                align-items: center !important;
                justify-content: space-between;
                flex-wrap: wrap;
                gap: 6px;
                padding: 0 0 4px 0 !important;
                border: none !important;
                background: transparent !important;
            }
            .mobile-card-table tbody td.mobile-cell-full {
                grid-column: 1 / -1;
            }
            .mobile-card-table tbody td.mobile-hide-cell {
                display: none !important;
            }
            .mobile-card-table tbody td.mobile-cell-actions {
                grid-column: 1 / -1;
                padding: 4px 0 0 0 !important;
                border: none !important;
                background: transparent !important;
            }
            .mobile-card-table tbody td.mobile-cell-head::before,
            .mobile-card-table tbody td.mobile-cell-actions::before {
                display: none;
            }
            .mobile-card-table .table-actions-group {
                width: 100%;
                justify-content: stretch;
                flex-wrap: wrap;
                gap: 8px;
            }
            .mobile-card-table .table-actions-group > a,
            .mobile-card-table .table-actions-group > button,
            .mobile-card-table .table-actions-group > .btn-group {
                flex: 1 1 calc(50% - 4px);
                min-height: 38px;
                display: inline-flex;
                align-items: center;
                justify-content: center;
            }
            .mobile-card-table .table-actions-group > .btn-group > button {
                width: 100%;
                min-height: 38px;
            }
            .admin-result-item {
                grid-template-columns: 82px minmax(0, 1fr);
                gap: 8px;
            }
        }
    </style>
    
    @stack('styles')
</head>
<body class="hold-transition sidebar-mini @hasSection('test_shell') test-shell @endif @hasSection('dashboard_shell') dashboard-shell @endif @hasSection('test_list_shell') test-list-shell @endif @hasSection('test_status_shell') test-status-shell @endif">
<div class="wrapper">

    @auth
    @hasSection('test_shell')
        {{-- Halaman tes memakai shell sendiri --}}
    @else
    <!-- Top Navbar Terpadu (Lega Tanpa Sidebar) -->
    @php
        $authUser = Auth::user();
        $isStaff = $authUser->isAdmin() || $authUser->isHR();
        $initials = collect(preg_split('/\s+/', trim($authUser->name)))
            ->filter()
            ->take(2)
            ->map(fn ($part) => strtoupper(substr($part, 0, 1)))
            ->implode('') ?: 'U';
    @endphp
    <nav class="main-header navbar navbar-light" aria-label="Navigasi utama">
        <div class="app-topbar-inner">
            <a href="{{ $isStaff ? route('admin.dashboard') : route('home') }}" class="app-brand">
                <span class="app-brand-mark" aria-hidden="true">
                    <x-ui.brand-mark />
                </span>
                <span class="app-brand-text">
                    <span class="app-brand-title">PSIKOLOGITEST</span>
                    <span class="app-brand-sub">
                        @if($authUser->isAdmin())
                            Panel Admin &middot; Penilaian Perusahaan
                        @elseif($authUser->isHR())
                            Panel HR &middot; Penilaian Perusahaan
                        @else
                            Sistem Penilaian Psikologi
                        @endif
                    </span>
                </span>
            </a>

            <button class="app-nav-toggle" type="button" data-toggle="collapse" data-target="#appTopbarCollapse"
                    aria-controls="appTopbarCollapse" aria-expanded="false" aria-label="Buka atau tutup navigasi">
                <i class="fas fa-bars" aria-hidden="true"></i>
                <span>Menu</span>
            </button>

            <div class="collapse app-topbar-collapse" id="appTopbarCollapse">
                <ul class="app-nav-links">
                    @if($isStaff)
                        <li>
                            <a href="{{ route('admin.dashboard') }}" class="app-nav-link {{ request()->routeIs('admin.dashboard') ? 'is-active' : '' }}">
                                <i class="fas fa-tachometer-alt" aria-hidden="true"></i>
                                <span>Dashboard</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.users') }}" class="app-nav-link {{ request()->routeIs('admin.users', 'admin.users.create', 'admin.users.edit', 'admin.users.assignments') ? 'is-active' : '' }}">
                                <i class="fas fa-users" aria-hidden="true"></i>
                                <span>{{ $authUser->isAdmin() ? 'Manajemen User' : 'Kandidat & Penugasan' }}</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.test-results') }}" class="app-nav-link {{ request()->routeIs('admin.test-results', 'admin.results.*', 'admin.psychological-results.*', 'admin.users.results') ? 'is-active' : '' }}">
                                <i class="fas fa-clipboard-check" aria-hidden="true"></i>
                                <span>Hasil &amp; Skoring</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.analytics') }}" class="app-nav-link {{ request()->routeIs('admin.analytics') ? 'is-active' : '' }}">
                                <i class="fas fa-chart-line" aria-hidden="true"></i>
                                <span>Analitik Tes</span>
                            </a>
                        </li>
                    @else
                        <li>
                            <a href="{{ route('home') }}" class="app-nav-link {{ request()->routeIs('home') ? 'is-active' : '' }}">
                                <i class="fas fa-home" aria-hidden="true"></i>
                                <span>Dashboard</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('test.index') }}" class="app-nav-link {{ request()->routeIs('test.index') ? 'is-active' : '' }}">
                                <i class="fas fa-edit" aria-hidden="true"></i>
                                <span>Daftar Tes</span>
                            </a>
                        </li>
                        @if($authUser->has_taken_test)
                            <li>
                                <a href="{{ route('test.status') }}" class="app-nav-link {{ request()->routeIs('test.status') ? 'is-active' : '' }}">
                                    <i class="fas fa-info-circle" aria-hidden="true"></i>
                                    <span>Status Tes</span>
                                </a>
                            </li>
                        @endif
                    @endif
                </ul>

                <div class="app-nav-right">
                    @if($isStaff)
                        <form action="{{ route('admin.test-results') }}" method="GET" class="app-nav-search" role="search">
                            <input type="search" name="search" value="{{ request()->routeIs('admin.test-results') ? request('search') : '' }}"
                                   placeholder="Cari hasil kandidat..." aria-label="Cari hasil kandidat">
                            <button type="submit" aria-label="Cari">
                                <i class="fas fa-search" aria-hidden="true"></i>
                            </button>
                        </form>
                    @endif

                    <div class="dropdown d-none d-lg-block">
                        <a class="app-user-btn dropdown-toggle" href="#" role="button" id="userNavMenu" data-toggle="dropdown" aria-expanded="false">
                            <span class="app-user-avatar" aria-hidden="true">{{ $initials }}</span>
                            <span>{{ $authUser->name }}</span>
                            @if($isStaff)
                                <span class="app-role-badge">{{ strtoupper($authUser->role) }}</span>
                            @endif
                        </a>
                        <div class="dropdown-menu dropdown-menu-right app-user-menu" aria-labelledby="userNavMenu">
                            <div class="app-user-menu-head">
                                <div style="font-weight: 600; font-size: 13px; color: var(--dash-ink);">{{ $authUser->name }}</div>
                                <div style="font-size: 12px; color: #57504A; word-break: break-word;">{{ $authUser->email }}</div>
                            </div>
                            <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="dropdown-item py-2 text-danger" style="font-weight: 600; font-size: 13px;">
                                <i class="fas fa-sign-out-alt mr-2" aria-hidden="true"></i> Keluar
                            </a>
                        </div>
                    </div>

                    <div class="app-mobile-account d-flex d-lg-none">
                        <div class="app-mobile-account-info">
                            <span class="app-user-avatar" aria-hidden="true">{{ $initials }}</span>
                            <div class="app-mobile-account-meta">
                                <strong>
                                    <span>{{ $authUser->name }}</span>
                                    @if($isStaff)
                                        <span class="app-role-badge">{{ strtoupper($authUser->role) }}</span>
                                    @endif
                                </strong>
                                <span>{{ $authUser->email }}</span>
                            </div>
                        </div>
                        <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                           class="btn btn-sm btn-outline-danger text-nowrap" style="min-height: 38px; display: inline-flex; align-items: center;">
                            <i class="fas fa-sign-out-alt mr-1" aria-hidden="true"></i> Keluar
                        </a>
                    </div>

                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                        @csrf
                    </form>
                </div>
            </div>
        </div>
    </nav>
    @endif
    @endauth

    <!-- Content Wrapper -->
    <div class="content-wrapper" @hasSection('test_shell') style="margin: 0; height: 100vh; overflow-y: auto;" @endif>
        <!-- Main content -->
        <section class="content">
            <div class="container-fluid">
                @yield('content')
            </div>
        </section>
    </div>

</div>

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- Bootstrap 4 -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.bundle.min.js"></script>
<!-- AdminLTE -->
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>

@stack('scripts')
</body>
</html>
