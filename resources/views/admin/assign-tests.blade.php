@extends('layouts.app')

@section('title', 'Penugasan Tes - ' . $user->name)

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <div class="card">
                <div class="card-header bg-primary">
                    <h3 class="card-title text-white mb-0">
                        <i class="fas fa-tasks mr-2"></i>Penugasan Tes: {{ $user->name }}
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

                        <div class="alert alert-info">
                            <i class="fas fa-info-circle mr-1"></i>
                            Centang tes yang boleh dikerjakan oleh user ini. Tes yang tidak dicentang
                            akan dibatalkan, kecuali yang sudah selesai (riwayat tetap disimpan).
                        </div>

                        <div class="list-group">
                            @foreach($tests as $type => $test)
                                @php
                                    $assignment = $assignments->get($type);
                                    $isCompleted = $assignment && $assignment->status === 'completed';
                                    $isAvailable = !empty($test['available']);
                                    $checked = $assignment && $assignment->status !== 'cancelled';
                                    $disabled = !$isAvailable || $isCompleted
                                        || ($assignment && $assignment->status === 'in_progress');
                                @endphp
                                <label class="list-group-item d-flex justify-content-between align-items-start @if($disabled) text-muted @endif">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox"
                                               name="tests[]" value="{{ $type }}"
                                               @if($checked) checked @endif
                                               @if($disabled) disabled @endif>
                                        <span class="form-check-label">
                                            <strong>{{ $test['label'] }}</strong>
                                            <small class="d-block text-muted">{{ $test['description'] }}</small>
                                            <small class="d-block">
                                                <i class="fas fa-clock mr-1"></i>{{ $test['duration_minutes'] }} menit
                                            </small>
                                            @if($assignment && $assignment->source === 'auto')
                                                <small class="d-block text-info">
                                                    <i class="fas fa-magic mr-1"></i>Ditugaskan otomatis saat pendaftaran
                                                </small>
                                            @endif
                                            @if(!empty($test['note']))
                                                <small class="d-block text-warning">{{ $test['note'] }}</small>
                                            @endif
                                        </span>
                                    </div>
                                    @if($isCompleted)
                                        <span class="badge badge-success">Selesai</span>
                                    @elseif($assignment && $assignment->status === 'in_progress')
                                        <span class="badge badge-warning">Berlangsung</span>
                                    @elseif($assignment)
                                        <span class="badge badge-primary">Ditugaskan</span>
                                    @elseif(!$isAvailable)
                                        <span class="badge badge-secondary">Belum tersedia</span>
                                    @endif
                                </label>
                            @endforeach
                        </div>
                    </div>
                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save mr-1"></i>Simpan Penugasan
                        </button>
                        <a href="{{ route('admin.users') }}" class="btn btn-secondary">Kembali</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
