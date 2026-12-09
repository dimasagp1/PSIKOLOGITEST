@extends('layouts.app')

@section('title', 'Konfirmasi Kata Sandi')
@section('test_shell', '1')

@push('styles')
    @include('auth.partials.auth-styles')
@endpush

@section('content')
<div class="auth-shell">
    @include('auth.partials.topbar', ['mode' => 'confirm'])

    <main class="auth-main">
        <div class="auth-card" style="max-width: 460px;">
            <p class="auth-kicker">Verifikasi Keamanan</p>
            <h1 class="auth-title">Konfirmasi Kata Sandi</h1>
            <p class="auth-subtitle">Silakan masukkan kembali kata sandi Anda sebelum melanjutkan tindakan ini.</p>

            @if ($errors->any())
                <x-ui.alert-summary id="auth-error-summary" type="danger" title="Konfirmasi gagal" :items="['password' => $errors->first('password')]" class="mb-3" />
            @endif

            <form method="POST" action="{{ route('password.confirm') }}">
                @csrf

                <div class="auth-field">
                    <label for="password" class="auth-label">Kata Sandi</label>
                    <div class="auth-pass-wrap">
                        <input id="password" type="password"
                               class="auth-input @error('password') is-invalid @enderror"
                               name="password" placeholder="Masukkan kata sandi"
                               @error('password') aria-invalid="true" aria-describedby="password-error" @enderror
                               required autocomplete="current-password" autofocus>
                        <button type="button" class="auth-pass-toggle js-toggle-password"
                                data-target="password" aria-label="Tampilkan kata sandi" aria-pressed="false">
                            <i class="far fa-eye" aria-hidden="true"></i>
                        </button>
                    </div>
                    @error('password')
                        <span id="password-error" class="auth-error" role="alert">{{ $message }}</span>
                    @enderror
                </div>

                @if (Route::has('password.request'))
                    <div class="auth-row-between">
                        <span class="small text-muted">Butuh bantuan pemulihan?</span>
                        <a class="auth-link" href="{{ route('password.request') }}">Lupa kata sandi?</a>
                    </div>
                @endif

                <button type="submit" class="auth-submit">
                    <i class="fas fa-check-circle" aria-hidden="true"></i>
                    <span>Konfirmasi Kata Sandi</span>
                </button>
            </form>
        </div>
    </main>
</div>
@endsection

@push('scripts')
    @include('auth.partials.scripts')
@endpush
