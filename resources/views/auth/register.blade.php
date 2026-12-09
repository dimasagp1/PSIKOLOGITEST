@extends('layouts.app')

@section('title', 'Daftar Akun')
@section('test_shell', '1')

@push('styles')
    @include('auth.partials.auth-styles')
@endpush

@section('content')
<div class="auth-shell">
    @include('auth.partials.topbar', ['mode' => 'register'])

    <main class="auth-main">
        <div class="auth-layout auth-layout--register">
            <aside class="auth-aside" aria-label="Panduan pendaftaran akun">
                <span class="auth-aside-kicker">
                    <i class="fas fa-clipboard-list" aria-hidden="true"></i>
                    <span>Panduan Registrasi</span>
                </span>
                <h2>Registrasi Akun Asesmen</h2>
                <p class="auth-aside-desc">
                    Buat akun pribadi untuk mengakses rangkaian tes psikologi kerja sesuai jadwal dan penugasan dari HR.
                </p>

                <ul class="auth-guide-list">
                    <li class="auth-guide-item">
                        <span class="auth-guide-num" aria-hidden="true">01</span>
                        <div>
                            <strong>Data Akun &amp; Kontak</strong>
                            <span>Gunakan nama lengkap sesuai identitas dan email aktif yang mudah dihubungi.</span>
                        </div>
                    </li>
                    <li class="auth-guide-item">
                        <span class="auth-guide-num" aria-hidden="true">02</span>
                        <div>
                            <strong>Latar Belakang &amp; Domisili</strong>
                            <span>Isi pendidikan, departemen/posisi, serta alamat untuk kelengkapan profil evaluasi.</span>
                        </div>
                    </li>
                    <li class="auth-guide-item">
                        <span class="auth-guide-num" aria-hidden="true">03</span>
                        <div>
                            <strong>Keamanan Akun</strong>
                            <span>Buat kata sandi minimal 8 karakter agar akun siap digunakan saat sesi tes.</span>
                        </div>
                    </li>
                </ul>

                <p class="auth-aside-note">
                    <i class="fas fa-shield-alt" aria-hidden="true"></i>
                    <span>Kolom bertanda bintang (<strong style="color: #B91C1C;">*</strong>) wajib diisi sebelum mendaftar.</span>
                </p>
            </aside>

            <div class="auth-card">
                <p class="auth-kicker">Pendaftaran Akun</p>
                <h1 class="auth-title">Buat Akun Baru</h1>
                <p class="auth-subtitle">Lengkapi data diri di bawah ini untuk mengikuti rangkaian tes psikologi.</p>

                @if($errors->any())
                    @php
                        $errorItems = [];
                        foreach ($errors->keys() as $key) {
                            $errorItems[$key] = $errors->first($key);
                        }
                    @endphp
                    <x-ui.alert-summary id="auth-error-summary" type="danger" title="Mohon lengkapi atau perbaiki data berikut" :items="$errorItems" class="mb-3" />
                @endif

                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <p class="auth-section-title">
                        <span class="auth-section-num" aria-hidden="true">01</span>
                        <span>Data Akun &amp; Kontak</span>
                    </p>
                    <div class="auth-grid-2 mb-3">
                        <div class="auth-field">
                            <label for="name" class="auth-label">Nama Lengkap <span class="req">*</span></label>
                            <input id="name" type="text"
                                   class="auth-input @error('name') is-invalid @enderror"
                                   name="name" value="{{ old('name') }}"
                                   placeholder="Nama sesuai KTP"
                                   @error('name') aria-invalid="true" aria-describedby="name-error" @enderror
                                   required autocomplete="name" autofocus>
                            @error('name')
                                <span id="name-error" class="auth-error" role="alert">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="auth-field">
                            <label for="email" class="auth-label">Alamat Email <span class="req">*</span></label>
                            <input id="email" type="email"
                                   class="auth-input @error('email') is-invalid @enderror"
                                   name="email" value="{{ old('email') }}"
                                   placeholder="nama@email.com"
                                   @error('email') aria-invalid="true" aria-describedby="email-error" @enderror
                                   required autocomplete="email">
                            @error('email')
                                <span id="email-error" class="auth-error" role="alert">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="auth-field">
                            <label for="phone" class="auth-label">Nomor Telepon</label>
                            <input id="phone" type="text"
                                   class="auth-input @error('phone') is-invalid @enderror"
                                   name="phone" value="{{ old('phone') }}"
                                   placeholder="08xxxxxxxxxx"
                                   @error('phone') aria-invalid="true" aria-describedby="phone-error" @enderror
                                   autocomplete="tel">
                            @error('phone')
                                <span id="phone-error" class="auth-error" role="alert">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="auth-field">
                            <label for="date_of_birth" class="auth-label">Tanggal Lahir</label>
                            <input id="date_of_birth" type="date"
                                   class="auth-input @error('date_of_birth') is-invalid @enderror"
                                   name="date_of_birth" value="{{ old('date_of_birth') }}"
                                   @error('date_of_birth') aria-invalid="true" aria-describedby="date_of_birth-error" @enderror>
                            @error('date_of_birth')
                                <span id="date_of_birth-error" class="auth-error" role="alert">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <p class="auth-section-title">
                        <span class="auth-section-num" aria-hidden="true">02</span>
                        <span>Latar Belakang &amp; Domisili</span>
                    </p>
                    <div class="auth-grid-2 mb-3">
                        <div class="auth-field">
                            <label for="education" class="auth-label">Pendidikan Terakhir</label>
                            <input id="education" type="text"
                                   class="auth-input @error('education') is-invalid @enderror"
                                   name="education" value="{{ old('education') }}"
                                   placeholder="Contoh: S1 Psikologi"
                                   @error('education') aria-invalid="true" aria-describedby="education-error" @enderror>
                            @error('education')
                                <span id="education-error" class="auth-error" role="alert">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="auth-field">
                            <label for="department" class="auth-label">Departemen / Posisi</label>
                            <input id="department" type="text"
                                   class="auth-input @error('department') is-invalid @enderror"
                                   name="department" value="{{ old('department') }}"
                                   placeholder="Contoh: Staff Operasional"
                                   @error('department') aria-invalid="true" aria-describedby="department-error" @enderror>
                            @error('department')
                                <span id="department-error" class="auth-error" role="alert">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="auth-field">
                        <label for="address" class="auth-label">Alamat</label>
                        <textarea id="address"
                                  class="auth-textarea @error('address') is-invalid @enderror"
                                  name="address" rows="2"
                                  @error('address') aria-invalid="true" aria-describedby="address-error" @enderror
                                  placeholder="Alamat domisili saat ini">{{ old('address') }}</textarea>
                        @error('address')
                            <span id="address-error" class="auth-error" role="alert">{{ $message }}</span>
                        @enderror
                    </div>

                    <p class="auth-section-title">
                        <span class="auth-section-num" aria-hidden="true">03</span>
                        <span>Keamanan Akun</span>
                    </p>
                    <div class="auth-grid-2 mb-4">
                        <div class="auth-field">
                            <label for="password" class="auth-label">Kata Sandi <span class="req">*</span></label>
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

                        <div class="auth-field">
                            <label for="password-confirm" class="auth-label">Konfirmasi Kata Sandi <span class="req">*</span></label>
                            <div class="auth-pass-wrap">
                                <input id="password-confirm" type="password"
                                       class="auth-input"
                                       name="password_confirmation" placeholder="Ulangi kata sandi"
                                       required autocomplete="new-password">
                                <button type="button" class="auth-pass-toggle js-toggle-password"
                                        data-target="password-confirm" aria-label="Tampilkan konfirmasi kata sandi" aria-pressed="false">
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
        </div>
    </main>
</div>
@endsection

@push('scripts')
    @include('auth.partials.scripts')
@endpush
