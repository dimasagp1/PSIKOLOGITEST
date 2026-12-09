@php
    $logoutFormId = $logoutFormId ?? 'logout-participant-form';
@endphp

<header class="p-topbar">
    <div class="p-topbar-inner">
        <a href="{{ route('home') }}" class="p-brand">
            <span class="p-brand-mark" aria-hidden="true">
                <x-ui.brand-mark />
            </span>
            <span class="p-brand-text">
                <span class="p-brand-name">PSIKOLOGITEST</span>
                <span class="p-brand-sub">Sistem Penilaian Psikologi Perusahaan</span>
            </span>
        </a>
        <nav class="p-nav" aria-label="Navigasi peserta">
            <a href="{{ route('home') }}" class="p-nav-link {{ request()->routeIs('home') ? 'is-active' : '' }}">
                <i class="fas fa-home" aria-hidden="true"></i>
                <span>Dashboard</span>
            </a>
            <a href="{{ route('test.index') }}" class="p-nav-link {{ request()->routeIs('test.index') ? 'is-active' : '' }}">
                <i class="fas fa-clipboard-list" aria-hidden="true"></i>
                <span>Daftar Tes</span>
            </a>
            <a href="{{ route('test.status') }}" class="p-nav-link {{ request()->routeIs('test.status') ? 'is-active' : '' }}">
                <i class="fas fa-tasks" aria-hidden="true"></i>
                <span>Status Tes</span>
            </a>
            <a href="{{ route('logout') }}" class="p-nav-link p-nav-link--logout"
               onclick="event.preventDefault(); document.getElementById('{{ $logoutFormId }}').submit();">
                <i class="fas fa-sign-out-alt" aria-hidden="true"></i>
                <span>Keluar</span>
            </a>
            <form id="{{ $logoutFormId }}" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
        </nav>
    </div>
</header>
