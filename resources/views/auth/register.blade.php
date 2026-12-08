@extends('layouts.app')

@section('title', 'Daftar Akun')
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
                @if (Route::has('login'))
                    <a href="{{ route('login') }}" class="auth-nav-btn">
                        <i class="fas fa-sign-in-alt" aria-hidden="true"></i>
                        <span>Masuk</span>
                    </a>
                @endif
            </div>
        </div>
    </header>

    <main class="auth-main">
        <div class="auth-card auth-card--register">
            <p class="auth-kicker">Pendaftaran Akun</p>
            <h1 class="auth-title">Buat Akun Baru</h1>
            <p class="auth-subtitle">Lengkapi data diri di bawah ini untuk mengikuti rangkaian tes psikologi.</p>

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <p class="auth-section-title">Data Akun &amp; Kontak</p>
                <div class="auth-grid-2 mb-3">
                    <div class="auth-field">
                        <label for="name" class="auth-label">Nama Lengkap <span class="req">*</span></label>
                        <input id="name" type="text"
                               class="auth-input @error('name') is-invalid @enderror"
                               name="name" value="{{ old('name') }}"
                               placeholder="Nama sesuai KTP"
                               required autocomplete="name" autofocus>
                        @error('name')
                            <span class="auth-error" role="alert">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="auth-field">
                        <label for="email" class="auth-label">Alamat Email <span class="req">*</span></label>
                        <input id="email" type="email"
                               class="auth-input @error('email') is-invalid @enderror"
                               name="email" value="{{ old('email') }}"
                               placeholder="nama@email.com"
                               required autocomplete="email">
                        @error('email')
                            <span class="auth-error" role="alert">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="auth-field">
                        <label for="phone" class="auth-label">Nomor Telepon</label>
                        <input id="phone" type="text"
                               class="auth-input @error('phone') is-invalid @enderror"
                               name="phone" value="{{ old('phone') }}"
                               placeholder="08xxxxxxxxxx"
                               autocomplete="tel">
                        @error('phone')
                            <span class="auth-error" role="alert">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="auth-field">
                        <label for="date_of_birth" class="auth-label">Tanggal Lahir</label>
                        <input id="date_of_birth" type="date"
                               class="auth-input @error('date_of_birth') is-invalid @enderror"
                               name="date_of_birth" value="{{ old('date_of_birth') }}">
                        @error('date_of_birth')
                            <span class="auth-error" role="alert">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <p class="auth-section-title">Latar Belakang &amp; Domisili</p>
                <div class="auth-grid-2 mb-3">
                    <div class="auth-field">
                        <label for="education" class="auth-label">Pendidikan Terakhir</label>
                        <input id="education" type="text"
                               class="auth-input @error('education') is-invalid @enderror"
                               name="education" value="{{ old('education') }}"
                               placeholder="Contoh: S1 Psikologi">
                        @error('education')
                            <span class="auth-error" role="alert">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="auth-field">
                        <label for="department" class="auth-label">Departemen / Posisi</label>
                        <input id="department" type="text"
                               class="auth-input @error('department') is-invalid @enderror"
                               name="department" value="{{ old('department') }}"
                               placeholder="Contoh: Staff Operasional">
                        @error('department')
                            <span class="auth-error" role="alert">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="auth-field">
                    <label for="address" class="auth-label">Alamat</label>
                    <textarea id="address"
                              class="auth-textarea @error('address') is-invalid @enderror"
                              name="address" rows="2"
                              placeholder="Alamat domisili saat ini">{{ old('address') }}</textarea>
                    @error('address')
                        <span class="auth-error" role="alert">{{ $message }}</span>
                    @enderror
                </div>

                <p class="auth-section-title">Keamanan Akun</p>
                <div class="auth-grid-2 mb-4">
                    <div class="auth-field">
                        <label for="password" class="auth-label">Kata Sandi <span class="req">*</span></label>
                        <div class="auth-pass-wrap">
                            <input id="password" type="password"
                                   class="auth-input @error('password') is-invalid @enderror"
                                   name="password" placeholder="Minimal 8 karakter"
                                   required autocomplete="new-password">
                            <button type="button" class="auth-pass-toggle js-toggle-password"
                                    data-target="password" aria-label="Tampilkan kata sandi">
                                <i class="far fa-eye" aria-hidden="true"></i>
                            </button>
                        </div>
                        @error('password')
                            <span class="auth-error" role="alert">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="auth-field">
                        <label for="password-confirm" class="auth-label">Konfirmasi Kata Sandi <span class="req">*</span></label>
                        <div class="auth-pass-wrap">
                            <input id="password-confirm" type="password"
                                   class="auth-input"
                                   name="password_confirmation" placeholder="Ulangi kata sandi"
                                   required autocomplete="new-password">
                            <button type="button" class="auth-pass-toggle js-toggle-password"
                                    data-target="password-confirm" aria-label="Tampilkan konfirmasi kata sandi">
                                <i class="far fa-eye" aria-hidden="true"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <button type="submit" class="auth-submit">
                    <i class="fas fa-user-plus" aria-hidden="true"></i>
                    <span>Daftar Sekarang</span>
                </button>
            </form>

            @if (Route::has('login'))
                <div class="auth-foot">
                    Sudah memiliki akun?
                    <a class="auth-link ml-1" href="{{ route('login') }}">Masuk di sini</a>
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
