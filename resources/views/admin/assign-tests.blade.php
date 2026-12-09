@extends('layouts.app')

@section('title', 'Penugasan Tes - ' . $user->name)

@section('content')
<div class="container-fluid admin-form-wrap">
    <div class="admin-page-head">
        <div>
            <p class="admin-page-kicker">PSIKOLOGITEST &middot; Penugasan Tes</p>
            <h1 class="admin-page-title">Atur Tes: {{ $user->name }}</h1>
            <p class="admin-page-sub">{{ $user->email }} &middot; Pilih sub-tes yang perlu dikerjakan kandidat ini.</p>
        </div>
        <div class="admin-page-actions">
            <a href="{{ route('admin.users.results', $user) }}" class="btn btn-sm btn-outline-secondary">
                <i class="fas fa-id-card mr-1"></i> Rekap Hasil
            </a>
            <a href="{{ route('admin.users') }}" class="btn btn-sm btn-outline-secondary">
                &larr; Kembali ke {{ Auth::user()->isAdmin() ? 'Daftar User' : 'Daftar Kandidat' }}
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card admin-card-accent">
                <div class="card-header">
                    <h3 class="card-title mb-0" style="font-size: 15px; font-weight: 600;">
                        <i class="fas fa-tasks mr-2" style="color: var(--dash-accent);"></i>Daftar Penugasan Sub-Tes
                    </h3>
                </div>
                <form action="{{ route('admin.users.assignments.store', $user) }}" method="POST">
                    @csrf
                    <div class="card-body">
                        @if(session('success'))
                            <div class="alert alert-success">{{ session('success') }}</div>
                        @endif

                        @error('tests.*')
                            <div class="alert alert-danger">{{ $message }}</div>
                        @enderror

                        <x-ui.alert-summary type="info" class="mb-3">
                            Centang tes yang boleh dikerjakan oleh peserta dan atur nomor <strong>Urutan</strong> (1 = dikerjakan pertama).
                            Peserta wajib menyelesaikan tes urutan lebih kecil terlebih dahulu. Tes yang tidak dicentang akan dibatalkan, kecuali yang sedang berjalan atau sudah selesai.
                        </x-ui.alert-summary>

                        <div class="list-group">
                            @foreach($tests as $type => $test)
                                @php
                                    $assignment = $assignments->get($type);
                                    $isCompleted = $assignment && $assignment->status === 'completed';
                                    $isInProgress = $assignment && $assignment->status === 'in_progress';
                                    $isAvailable = !empty($test['available']);
                                    $checked = $assignment && $assignment->status !== 'cancelled';
                                    $disabled = !$isAvailable || $isCompleted || $isInProgress;
                                    $orderValue = old("urutan.{$type}", $assignment->urutan ?? $loop->iteration);
                                @endphp
                                <div class="list-group-item d-flex justify-content-between align-items-center flex-wrap @if($disabled) bg-light @endif" style="gap: 12px;">
                                    <label class="form-check mb-0 flex-grow-1" style="cursor: {{ $disabled ? 'default' : 'pointer' }}; min-width: 220px;">
                                        <input class="form-check-input" type="checkbox"
                                               name="tests[]" value="{{ $type }}"
                                               @if($checked) checked @endif
                                               @if($disabled) disabled @endif>
                                        <span class="form-check-label">
                                            <strong>{{ $test['label'] }}</strong>
                                            <small class="d-block text-muted">{{ $test['description'] }}</small>
                                            <small class="d-block text-muted font-data">
                                                <i class="fas fa-clock mr-1"></i>{{ $test['duration_minutes'] }} menit
                                                @if($assignment && $assignment->source === 'auto')
                                                    &middot; <span class="text-info"><i class="fas fa-magic mr-1"></i>Otomatis saat daftar</span>
                                                @endif
                                            </small>
                                            @if(!empty($test['note']))
                                                <small class="d-block text-warning">{{ $test['note'] }}</small>
                                            @endif
                                        </span>
                                    </label>

                                    <div class="d-flex align-items-center flex-wrap" style="gap: 10px;">
                                        <div class="d-flex align-items-center" style="gap: 6px;">
                                            <label for="urutan_{{ $type }}" class="small font-weight-bold text-muted mb-0 text-nowrap">Urutan</label>
                                            <input type="number"
                                                   id="urutan_{{ $type }}"
                                                   name="urutan[{{ $type }}]"
                                                   value="{{ $orderValue }}"
                                                   min="1"
                                                   max="99"
                                                   class="form-control form-control-sm text-center font-data"
                                                   style="width: 68px; min-height: 36px;"
                                                   @if(!$isAvailable) disabled @endif>
                                        </div>

                                        @if($isCompleted)
                                            <span class="admin-pill admin-pill--green">Selesai</span>
                                        @elseif($isInProgress)
                                            <span class="admin-pill admin-pill--amber">Berlangsung</span>
                                        @elseif($assignment)
                                            <span class="admin-pill admin-pill--teal">Ditugaskan</span>
                                        @elseif(!$isAvailable)
                                            <span class="admin-pill admin-pill--neutral">Belum tersedia</span>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="card-footer d-flex flex-wrap" style="gap: 8px;">
                        <button type="submit" class="btn btn-primary" style="min-height: 42px;">
                            <i class="fas fa-save mr-1"></i>Simpan Penugasan
                        </button>
                        <a href="{{ route('admin.users') }}" class="btn btn-outline-secondary d-inline-flex align-items-center" style="min-height: 42px;">Kembali</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
