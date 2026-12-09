<header class="auth-topbar">
    <div class="auth-topbar-inner">
        <a href="{{ url('/') }}" class="auth-brand">
            <span class="auth-brand-mark" aria-hidden="true">
                <x-ui.brand-mark />
            </span>
            <span class="auth-brand-text">
                <span class="auth-brand-title">PSIKOLOGITEST</span>
                <span class="auth-brand-sub">Sistem Penilaian Psikologi Perusahaan</span>
            </span>
        </a>
        <div class="auth-top-links">
            <a href="{{ url('/') }}" class="auth-nav-btn">
                <i class="fas fa-arrow-left" aria-hidden="true"></i>
                <span>Beranda</span>
            </a>
            @if ($mode === 'login' && Route::has('register'))
                <a href="{{ route('register') }}" class="auth-nav-btn auth-nav-btn--primary">
                    <i class="fas fa-user-plus" aria-hidden="true"></i>
                    <span>Daftar</span>
                </a>
            @elseif (in_array($mode, ['register', 'email', 'reset'], true) && Route::has('login'))
                <a href="{{ route('login') }}" class="auth-nav-btn">
                    <i class="fas fa-sign-in-alt" aria-hidden="true"></i>
                    <span>Masuk</span>
                </a>
            @elseif (Auth::check())
                <a href="{{ (Auth::user()->isAdmin() || Auth::user()->isHR()) ? route('admin.dashboard') : route('home') }}" class="auth-nav-btn">
                    <i class="fas fa-tachometer-alt" aria-hidden="true"></i>
                    <span>Dashboard</span>
                </a>
            @endif
        </div>
    </div>
</header>
