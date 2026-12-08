@extends('layouts.app')

@php $isAdmin = Auth::user()->isAdmin(); @endphp

@section('title', $isAdmin ? 'Manajemen User' : 'Kandidat & Penugasan')

@section('content')
<div class="container-fluid">
    <div class="admin-page-head">
        <div>
            <p class="admin-page-kicker">PSIKOLOGITEST &middot; {{ $isAdmin ? 'Panel Admin' : 'Panel HR' }}</p>
            <h1 class="admin-page-title">{{ $isAdmin ? 'Manajemen User' : 'Kandidat & Penugasan' }}</h1>
            <p class="admin-page-sub">
                {{ $isAdmin ? 'Kelola semua akun (Admin, HR, Peserta), atur penugasan tes, dan buka rekap hasil.' : 'Kelola penugasan tes, catatan evaluasi, dan rekap hasil kandidat.' }}
            </p>
        </div>
        <div class="admin-page-actions">
            <a href="{{ route('admin.test-results') }}" class="btn btn-sm btn-outline-secondary">
                <i class="fas fa-chart-bar mr-1"></i> Hasil &amp; Skoring
            </a>
            @if($isAdmin)
                <a href="{{ route('admin.users.create') }}" class="btn btn-sm btn-primary" style="background: var(--dash-accent); border-color: var(--dash-accent);">
                    <i class="fas fa-user-plus mr-1"></i> Tambah User Baru
                </a>
            @endif
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Tutup">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle mr-2"></i>{{ session('error') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Tutup">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-triangle mr-2"></i>{{ $errors->first() }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Tutup">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <div class="card mb-3">
        <div class="card-body py-3">
            <form action="{{ route('admin.users') }}" method="GET" class="row align-items-end">
                <div class="{{ $isAdmin ? 'col-md-4' : 'col-md-6' }} mb-2 mb-md-0">
                    <label for="search" class="small font-weight-bold text-muted mb-1">
                        {{ $isAdmin ? 'Cari User' : 'Cari Kandidat' }}
                    </label>
                    <input type="text" name="search" id="search" value="{{ $search ?? '' }}" class="form-control form-control-sm" placeholder="Nama atau email...">
                </div>

                @if($isAdmin)
                <div class="col-md-3 mb-2 mb-md-0">
                    <label for="role" class="small font-weight-bold text-muted mb-1">Role</label>
                    <select name="role" id="role" class="form-control form-control-sm" onchange="this.form.submit()">
                        <option value="">Semua Role</option>
                        <option value="admin" {{ ($role ?? '') === 'admin' ? 'selected' : '' }}>Admin</option>
                        <option value="hr" {{ ($role ?? '') === 'hr' ? 'selected' : '' }}>HR</option>
                        <option value="user" {{ ($role ?? '') === 'user' ? 'selected' : '' }}>User</option>
                    </select>
                </div>
                @endif

                <div class="{{ $isAdmin ? 'col-md-3' : 'col-md-3' }} mb-2 mb-md-0">
                    <label for="test_status" class="small font-weight-bold text-muted mb-1">Status Tes</label>
                    <select name="test_status" id="test_status" class="form-control form-control-sm" onchange="this.form.submit()">
                        <option value="">Semua Status</option>
                        <option value="completed" {{ ($testStatus ?? '') === 'completed' ? 'selected' : '' }}>Selesai Tes</option>
                        <option value="not_completed" {{ ($testStatus ?? '') === 'not_completed' ? 'selected' : '' }}>Belum Tes</option>
                    </select>
                </div>

                <div class="{{ $isAdmin ? 'col-md-2' : 'col-md-3' }} d-flex" style="gap: 6px;">
                    <button type="submit" class="btn btn-primary btn-sm flex-fill" style="background: var(--dash-accent); border-color: var(--dash-accent);">
                        <i class="fas fa-search"></i> Cari
                    </button>
                    <a href="{{ route('admin.users') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3 class="card-title mb-0" style="font-size: 15px; font-weight: 600;">
                {{ $isAdmin ? 'Daftar User & Kandidat' : 'Daftar Kandidat' }}
                <span class="badge badge-light border ml-1">{{ $users->total() }}</span>
            </h3>
            <span class="small text-muted">
                Menampilkan {{ $users->firstItem() ?? 0 }}–{{ $users->lastItem() ?? 0 }} dari {{ $users->total() }}
            </span>
        </div>
        <div class="card-body p-0">
            @if($users->isEmpty())
                <div class="p-4 text-muted small mb-0">Tidak ada data user yang sesuai dengan filter.</div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover mb-0 mobile-card-table" id="usersTable">
                        <thead class="thead-light">
                            <tr>
                                <th style="width: {{ $isAdmin ? '25%' : '32%' }}; min-width: 210px;">Nama &amp; Email</th>
                                @if($isAdmin)
                                    <th style="width: 9%; min-width: 85px;">Role</th>
                                @endif
                                <th style="width: 12%; min-width: 115px;">Status Tes</th>
                                <th style="width: 14%; min-width: 130px;">Terdaftar</th>
                                <th style="width: 12%; min-width: 105px;">Catatan</th>
                                <th class="text-right" style="width: {{ $isAdmin ? '28%' : '30%' }}; min-width: 240px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($users as $user)
                            <tr>
                                <td class="mobile-cell-head">
                                    <div class="d-flex align-items-center">
                                        <div class="user-avatar rounded-circle d-flex align-items-center justify-content-center mr-2 flex-shrink-0"
                                             style="width: 34px; height: 34px; font-size: 12px; font-weight: 600; color: #fff; background: var(--dash-accent);">
                                            {{ strtoupper(substr($user->name, 0, 2)) }}
                                        </div>
                                        <div>
                                            <div class="font-weight-bold text-dark">
                                                {{ $user->name }}
                                                @if($user->id === Auth::id())
                                                    <span class="badge badge-light border ml-1" style="font-size: 10px;">Anda</span>
                                                @endif
                                            </div>
                                            <div class="small text-muted">{{ $user->email }}</div>
                                        </div>
                                    </div>
                                </td>
                                @if($isAdmin)
                                    <td data-label="Role">
                                        <span class="admin-pill {{ $user->role === 'admin' ? 'admin-pill--red' : ($user->role === 'hr' ? 'admin-pill--amber' : 'admin-pill--sub') }}">
                                            {{ strtoupper($user->role) }}
                                        </span>
                                    </td>
                                @endif
                                <td data-label="Status Tes">
                                    @if($user->role !== 'user')
                                        <span class="text-muted small">-</span>
                                    @elseif($user->has_taken_test)
                                        <span class="admin-pill admin-pill--green">Selesai Tes</span>
                                    @else
                                        <span class="admin-pill admin-pill--amber">Belum Tes</span>
                                    @endif
                                </td>
                                <td data-label="Terdaftar" class="small text-muted text-nowrap">
                                    {{ $user->created_at->format('d/m/Y H:i') }}
                                </td>
                                <td data-label="Catatan" class="{{ $isAdmin ? '' : 'mobile-cell-full' }}">
                                    <button type="button"
                                            class="btn btn-sm {{ $user->admin_notes ? 'btn-outline-info' : 'btn-outline-secondary' }}"
                                            data-toggle="modal"
                                            data-target="#notesModal{{ $user->id }}"
                                            title="{{ $user->admin_notes ? Str::limit($user->admin_notes, 80) : 'Tambah catatan' }}">
                                        <i class="fas fa-sticky-note mr-1"></i>{{ $user->admin_notes ? 'Lihat' : 'Catatan' }}
                                    </button>
                                </td>
                                <td class="text-right text-nowrap mobile-cell-actions">
                                    <div class="table-actions-group">
                                        @if($user->role === 'user')
                                            <a href="{{ route('admin.users.assignments', $user) }}" class="btn btn-sm btn-outline-secondary" title="Atur penugasan tes">
                                                <i class="fas fa-tasks mr-1"></i> Atur Tes
                                            </a>
                                            <a href="{{ route('admin.users.results', $user) }}" class="btn btn-sm btn-primary" style="background: var(--dash-accent); border-color: var(--dash-accent);" title="Lihat rekap hasil tes">
                                                <i class="fas fa-id-card mr-1"></i> Rekap
                                            </a>
                                        @endif

                                        @if($isAdmin)
                                            <div class="btn-group">
                                                <button type="button" class="btn btn-sm btn-outline-secondary dropdown-toggle" data-toggle="dropdown" aria-expanded="false">
                                                    Kelola
                                                </button>
                                                <div class="dropdown-menu dropdown-menu-right">
                                                    <a class="dropdown-item" href="{{ route('admin.users.edit', $user) }}">
                                                        <i class="fas fa-user-edit mr-2 text-muted"></i> Edit User
                                                    </a>
                                                    <button type="button" class="dropdown-item" data-toggle="modal" data-target="#passwordModal{{ $user->id }}">
                                                        <i class="fas fa-key mr-2 text-muted"></i> Ganti Password
                                                    </button>
                                                    @if($user->role === 'user' && $user->has_taken_test)
                                                        <div class="dropdown-divider"></div>
                                                        <form action="{{ route('admin.users.reset-test', $user) }}" method="POST" onsubmit="return confirm('Reset semua data tes user {{ $user->name }}? Tindakan ini tidak dapat dibatalkan.')">
                                                            @csrf
                                                            <button type="submit" class="dropdown-item text-warning">
                                                                <i class="fas fa-redo mr-2"></i> Reset Tes
                                                            </button>
                                                        </form>
                                                    @endif
                                                    @if($user->id !== Auth::id())
                                                        <div class="dropdown-divider"></div>
                                                        <form action="{{ route('admin.users.delete', $user) }}" method="POST" onsubmit="return confirm('Hapus permanen user {{ $user->name }} beserta seluruh data tesnya?')">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="dropdown-item text-danger">
                                                                <i class="fas fa-trash mr-2"></i> Hapus User
                                                            </button>
                                                        </form>
                                                    @endif
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if($users->hasPages())
                    <div class="p-3 border-top d-flex justify-content-center">
                        {{ $users->links() }}
                    </div>
                @endif
            @endif
        </div>
    </div>
</div>

@foreach($users as $user)
<!-- Notes Modal -->
<div class="modal fade" id="notesModal{{ $user->id }}" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header" style="background: var(--dash-accent); color: #fff;">
                <h5 class="modal-title">
                    <i class="fas fa-sticky-note mr-2"></i>Catatan untuk {{ $user->name }}
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Tutup">&times;</button>
            </div>
            <form action="{{ route('admin.update-notes', $user) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="form-group mb-0">
                        <label class="font-weight-bold">Catatan Admin / HR</label>
                        <textarea name="admin_notes" class="form-control" rows="5"
                                  placeholder="Tulis catatan evaluasi atau informasi untuk peserta...">{{ $user->admin_notes }}</textarea>
                        <small class="form-text text-muted">
                            <i class="fas fa-info-circle mr-1"></i>Catatan ini akan terlihat oleh peserta di dashboard mereka.
                        </small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-sm btn-outline-secondary" data-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn btn-sm btn-primary" style="background: var(--dash-accent); border-color: var(--dash-accent);">
                        <i class="fas fa-save mr-1"></i> Simpan Catatan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@if($isAdmin)
<!-- Password Modal -->
<div class="modal fade" id="passwordModal{{ $user->id }}" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header" style="background: var(--dash-ink); color: #fff;">
                <h5 class="modal-title">
                    <i class="fas fa-key mr-2"></i>Ganti Password - {{ $user->name }}
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Tutup">&times;</button>
            </div>
            <form action="{{ route('admin.users.change-password', $user) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label for="new_password{{ $user->id }}" class="font-weight-bold">Password Baru *</label>
                        <div class="input-group">
                            <input type="password" class="form-control" id="new_password{{ $user->id }}" name="new_password" required>
                            <div class="input-group-append">
                                <button type="button" class="btn btn-outline-secondary toggle-password" data-target="#new_password{{ $user->id }}">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="form-group mb-2">
                        <label for="new_password_confirmation{{ $user->id }}" class="font-weight-bold">Konfirmasi Password Baru *</label>
                        <div class="input-group">
                            <input type="password" class="form-control" id="new_password_confirmation{{ $user->id }}" name="new_password_confirmation" required>
                            <div class="input-group-append">
                                <button type="button" class="btn btn-outline-secondary toggle-password" data-target="#new_password_confirmation{{ $user->id }}">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    <small class="text-muted">
                        <i class="fas fa-info-circle mr-1"></i>Password minimal 8 karakter.
                    </small>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-sm btn-outline-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm btn-primary" style="background: var(--dash-accent); border-color: var(--dash-accent);">
                        <i class="fas fa-key mr-1"></i> Ganti Password
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif
@endforeach
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.toggle-password').forEach(function (button) {
        button.addEventListener('click', function () {
            const target = document.querySelector(this.getAttribute('data-target'));
            if (!target) return;
            const type = target.getAttribute('type') === 'password' ? 'text' : 'password';
            target.setAttribute('type', type);
            const icon = this.querySelector('i');
            if (icon) {
                icon.classList.toggle('fa-eye');
                icon.classList.toggle('fa-eye-slash');
            }
        });
    });
});
</script>
@endpush
