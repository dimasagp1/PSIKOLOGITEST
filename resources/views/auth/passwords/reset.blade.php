@extends('layouts.app')

@section('title', 'Buat Kata Sandi Baru')
@section('test_shell', '1')

@push('styles')
    @include('auth.partials.auth-styles')
@endpush

@section('content')
<div class="auth-shell">
    @include('auth.partials.topbar', ['mode' => 'reset'])

    <main class="auth-main">
        <div class="auth-card" style="max-width: 460px;">
            <p class="auth-kicker">Keamanan Akun</p>
            <h1 class="auth-title">Atur Ulang Kata Sandi</h1>
            <p class="auth-subtitle">Masukkan kata sandi baru untuk akun Anda agar dapat kembali mengakses portal.</p>

            @if ($errors->any())
                @php
                    $errorItems = [];
                    foreach ($errors->keys() as $key) {
                        $errorItems[$key] = $errors->first($key);
                    }
                @endphp
                <x-ui.alert-summary id="auth-error-summary" type="danger" title="Periksa kembali data Anda" :items="$errorItems" class="mb-3" />
            @endif

            <form method="POST" action="{{ route('password.update') }}">
                @csrf

                <input type="hidden" name="token" value="{{ $token }}">

                <div class="auth-field">
                    <label for="email" class="auth-label">Alamat Email</label>
                    <input id="email" type="email"
                           class="auth-input @error('email') is-invalid @enderror"
                           name="email" value="{{ $email ?? old('email') }}"
                           @error('email') aria-invalid="true" aria-describedby="email-error" @enderror
                           required autocomplete="email" autofocus>
                    @error('email')
                        <span id="email-error" class="auth-error" role="alert">{{ $message }}</span>
                    @enderror
                </div>

                <div class="auth-field">
                    <label for="password" class="auth-label">Kata Sandi Baru</label>
                    <div class="auth-pass-wrap">
                        <input id="password" type="password"
                               class="auth-input @error('password') is-invalid @enderror"
                               name="password" placeholder="Minimal 8 karakter"
                               @error('password') aria-invalid="true" aria-describedby="password-error" @enderror
                               required autocomplete="new-password">
                        <button type="button" class="auth-pass-toggle js-toggle-password"
                                data-target="password" aria-label="Tampilkan kata sandi" aria-pressed="false">
                            <i class="far fa-eye" aria-hidden="true"></i>
                        </button>
                    </div>
                    @error('password')
                        <span id="password-error" class="auth-error" role="alert">{{ $message }}</span>
                    @enderror
                </div>

                <div class="auth-field mb-4">
                    <label for="password-confirm" class="auth-label">Konfirmasi Kata Sandi</label>
                    <div class="auth-pass-wrap">
                        <input id="password-confirm" type="password"
                               class="auth-input"
                               name="password_confirmation" placeholder="Ulangi kata sandi baru"
                               required autocomplete="new-password">
                        <button type="button" class="auth-pass-toggle js-toggle-password"
                                data-target="password-confirm" aria-label="Tampilkan konfirmasi kata sandi" aria-pressed="false">
                            <i class="far fa-eye" aria-hidden="true"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" class="auth-submit">
                    <i class="fas fa-key" aria-hidden="true"></i>
                    <span>Simpan Kata Sandi Baru</span>
                </button>
            </form>
        </div>
    </main>
</div>
@endsection

@push('scripts')
    @include('auth.partials.scripts')
@endpush
