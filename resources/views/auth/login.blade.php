@extends('layouts.app')

@section('title', 'Masuk')
@section('test_shell', '1')

@push('styles')
    @include('auth.partials.auth-styles')
@endpush

@section('content')
<div class="auth-shell">
    <header class="auth-topbar">
        <div class="auth-topbar-inner">
            <a href="{{ url('/') }}" class="auth-brand">
                <span class="auth-brand-title">PSIKOLOGITEST</span>
                <span class="auth-brand-sub">Sistem Penilaian Psikologi</span>
            </a>
            <div class="auth-top-links">
                <a href="{{ url('/') }}" class="auth-nav-btn">
                    <i class="fas fa-arrow-left" aria-hidden="true"></i>
                    <span>Beranda</span>
                </a>
                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="auth-nav-btn">
                        <i class="fas fa-user-plus" aria-hidden="true"></i>
                        <span>Daftar</span>
                    </a>
                @endif
            </div>
        </div>
    </header>

    <main class="auth-main">
        <div class="auth-card auth-card--login">
            <p class="auth-kicker">Portal Masuk Akun</p>
            <h1 class="auth-title">Masuk ke PSIKOLOGITEST</h1>
            <p class="auth-subtitle">Gunakan email dan kata sandi yang terdaftar untuk melanjutkan.</p>

            @if(session('status'))
                <div class="alert alert-success mb-3" role="alert">{{ session('status') }}</div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="auth-field">
                    <label for="email" class="auth-label">Alamat Email</label>
                    <input id="email" type="email"
                           class="auth-input @error('email') is-invalid @enderror"
                           name="email" value="{{ old('email') }}"
                           placeholder="nama@email.com"
                           required autocomplete="email" autofocus>
                    @error('email')
                        <span class="auth-error" role="alert">{{ $message }}</span>
                    @enderror
                </div>

                <div class="auth-field">
                    <label for="password" class="auth-label">Kata Sandi</label>
                    <div class="auth-pass-wrap">
                        <input id="password" type="password"
                               class="auth-input @error('password') is-invalid @enderror"
                               name="password" placeholder="Masukkan kata sandi"
                               required autocomplete="current-password">
                        <button type="button" class="auth-pass-toggle js-toggle-password"
                                data-target="password" aria-label="Tampilkan kata sandi">
                            <i class="far fa-eye" aria-hidden="true"></i>
                        </button>
                    </div>
                    @error('password')
                        <span class="auth-error" role="alert">{{ $message }}</span>
                    @enderror
                </div>

                <div class="auth-row-between">
                    <label class="auth-check" for="remember">
                        <input type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                        <span>Ingat saya</span>
                    </label>

                    @if (Route::has('password.request'))
                        <a class="auth-link" href="{{ route('password.request') }}">Lupa kata sandi?</a>
                    @endif
                </div>

                <button type="submit" class="auth-submit">
                    <i class="fas fa-sign-in-alt" aria-hidden="true"></i>
                    <span>Masuk</span>
                </button>
            </form>

            @if (Route::has('register'))
                <div class="auth-foot">
                    Belum punya akun?
                    <a class="auth-link ml-1" href="{{ route('register') }}">Daftar sekarang</a>
                </div>
            @endif
        </div>
    </main>
</div>
@endsection

@push('scripts')
<script>
document.querySelectorAll('.js-toggle-password').forEach(function (btn) {
    btn.addEventListener('click', function () {
        const input = document.getElementById(this.dataset.target);
        if (!input) return;
        const isHidden = input.type === 'password';
        input.type = isHidden ? 'text' : 'password';
        this.setAttribute('aria-label', isHidden ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
        const icon = this.querySelector('i');
        if (icon) {
            icon.classList.toggle('fa-eye', !isHidden);
            icon.classList.toggle('fa-eye-slash', isHidden);
        }
    });
});
</script>
@endpush
