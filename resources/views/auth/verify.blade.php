@extends('layouts.app')

@section('title', 'Verifikasi Email')
@section('test_shell', '1')

@push('styles')
    @include('auth.partials.auth-styles')
@endpush

@section('content')
<div class="auth-shell">
    @include('auth.partials.topbar', ['mode' => 'verify'])

    <main class="auth-main">
        <div class="auth-card" style="max-width: 500px;">
            <p class="auth-kicker">Aktivasi Akun</p>
            <h1 class="auth-title">Verifikasi Alamat Email</h1>
            <p class="auth-subtitle">Periksa kotak masuk email Anda untuk membuka tautan verifikasi akun sebelum melanjutkan.</p>

            @if (session('resent'))
                <x-ui.alert-summary type="info" class="mb-3">
                    Tautan verifikasi baru telah dikirim ke alamat email Anda.
                </x-ui.alert-summary>
            @endif

            <p style="font-size: 14px; color: var(--color-muted); line-height: 1.55; margin-bottom: 18px;">
                Jika Anda belum menerima email verifikasi dalam beberapa menit, periksa folder spam atau klik tombol di bawah untuk mengirim ulang tautan.
            </p>

            <form method="POST" action="{{ route('verification.resend') }}">
                @csrf
                <button type="submit" class="auth-submit">
                    <i class="fas fa-envelope" aria-hidden="true"></i>
                    <span>Kirim Ulang Tautan Verifikasi</span>
                </button>
            </form>
        </div>
    </main>
</div>
@endsection
