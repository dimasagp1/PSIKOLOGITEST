@extends('layouts.app')

@section('title', 'Lupa Kata Sandi')
@section('test_shell', '1')

@push('styles')
    @include('auth.partials.auth-styles')
@endpush

@section('content')
<div class="auth-shell">
    @include('auth.partials.topbar', ['mode' => 'email'])

    <main class="auth-main">
        <div class="auth-card" style="max-width: 460px;">
            <p class="auth-kicker">Pemulihan Akun</p>
            <h1 class="auth-title">Reset Kata Sandi</h1>
            <p class="auth-subtitle">Masukkan alamat email akun Anda untuk menerima tautan pengaturan ulang kata sandi.</p>

            @if (session('status'))
                <x-ui.alert-summary type="info" class="mb-3">
                    {{ session('status') }}
                </x-ui.alert-summary>
            @endif

            @if ($errors->any())
                <x-ui.alert-summary id="auth-error-summary" type="danger" title="Periksa alamat email Anda" :items="['email' => $errors->first('email')]" class="mb-3" />
            @endif

            <form method="POST" action="{{ route('password.email') }}">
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

                <button type="submit" class="auth-submit">
                    <i class="fas fa-paper-plane" aria-hidden="true"></i>
                    <span>Kirim Tautan Reset</span>
                </button>
            </form>

            @if (Route::has('login'))
                <div class="auth-foot">
                    Ingat kata sandi Anda?
                    <a class="auth-link ml-1" href="{{ route('login') }}">Kembali ke halaman masuk</a>
                </div>
            @endif
        </div>
    </main>
</div>
@endsection

@push('scripts')
    @include('auth.partials.scripts')
@endpush
