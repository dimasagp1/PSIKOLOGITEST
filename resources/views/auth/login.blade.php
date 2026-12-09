@extends('layouts.app')

@section('title', 'Masuk')
@section('test_shell', '1')

@push('styles')
    @include('auth.partials.auth-styles')
@endpush

@section('content')
<div class="auth-shell">
    @include('auth.partials.topbar', ['mode' => 'login'])

    <main class="auth-main">
        <div class="auth-layout auth-layout--login">
            <aside class="auth-aside" aria-label="Informasi akses asesmen">
                <span class="auth-aside-kicker">
                    <i class="fas fa-building" aria-hidden="true"></i>
                    <span>Akses Sistem Perusahaan</span>
                </span>
                <h2>Portal Asesmen Psikologi Kerja</h2>
                <p class="auth-aside-desc">
                    Masuk ke akun Anda untuk melihat daftar penugasan tes, melanjutkan sesi yang sedang berjalan, atau memantau status pengerjaan.
                </p>

                <ul class="auth-guide-list">
                    <li class="auth-guide-item">
                        <span class="auth-guide-num" aria-hidden="true">01</span>
                        <div>
                            <strong>Urutan Tes Terjadwal</strong>
                            <span>Modul tes terbuka berurutan sesuai pengaturan HR pada akun Anda.</span>
                        </div>
                    </li>
                    <li class="auth-guide-item">
                        <span class="auth-guide-num" aria-hidden="true">02</span>
                        <div>
                            <strong>Autosave &amp; Timer Aman</strong>
                            <span>Progres jawaban tersimpan otomatis selama koneksi aktif hingga batas waktu selesai.</span>
                        </div>
                    </li>
                    <li class="auth-guide-item">
                        <span class="auth-guide-num" aria-hidden="true">03</span>
                        <div>
                            <strong>Status Langsung Terpantau</strong>
                            <span>Riwayat pengerjaan langsung tercatat setelah setiap modul dikumpulkan.</span>
                        </div>
                    </li>
                </ul>

                <p class="auth-aside-note">
                    <i class="fas fa-info-circle" aria-hidden="true"></i>
                    <span>Jika mengalami kendala masuk atau lupa kata sandi, gunakan tautan pemulihan atau hubungi tim HR.</span>
                </p>
            </aside>

            <div class="auth-card">
                <p class="auth-kicker">Portal Masuk Akun</p>
                <h1 class="auth-title">Masuk ke PSIKOLOGITEST</h1>
                <p class="auth-subtitle">Gunakan email dan kata sandi yang terdaftar untuk melanjutkan.</p>

                @if(session('status'))
                    <x-ui.alert-summary type="info" class="mb-3">
                        {{ session('status') }}
                    </x-ui.alert-summary>
                @endif

                @if($errors->any())
                    @php
                        $errorItems = [];
                        foreach ($errors->keys() as $key) {
                            $errorItems[$key] = $errors->first($key);
                        }
                    @endphp
                    <x-ui.alert-summary id="auth-error-summary" type="danger" title="Periksa kembali data masuk Anda" :items="$errorItems" class="mb-3" />
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="auth-field">
                        <label for="email" class="auth-label">Alamat Email</label>
                        <input id="email" type="email"
                               class="auth-input @error('email') is-invalid @enderror"
                               name="email" value="{{ old('email') }}"
                               placeholder="nama@perusahaan.com"
                               @error('email') aria-invalid="true" aria-describedby="email-error" @enderror
                               required autocomplete="email" autofocus>
                        @error('email')
                            <span id="email-error" class="auth-error" role="alert">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="auth-field">
                        <label for="password" class="auth-label">Kata Sandi</label>
                        <div class="auth-pass-wrap">
                            <input id="password" type="password"
                                   class="auth-input @error('password') is-invalid @enderror"
                                   name="password" placeholder="Masukkan kata sandi"
                                   @error('password') aria-invalid="true" aria-describedby="password-error" @enderror
                                   required autocomplete="current-password">
                            <button type="button" class="auth-pass-toggle js-toggle-password"
                                    data-target="password" aria-label="Tampilkan kata sandi" aria-pressed="false">
                                <i class="far fa-eye" aria-hidden="true"></i>
                            </button>
                        </div>
                        @error('password')
                            <span id="password-error" class="auth-error" role="alert">{{ $message }}</span>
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
        </div>
    </main>
</div>
@endsection

@push('scripts')
    @include('auth.partials.scripts')
@endpush
