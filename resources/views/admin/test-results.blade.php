@extends('layouts.app')

@section('title', 'Hasil & Skoring')

@section('content')
<div class="container-fluid">
    <div class="admin-page-head">
        <div>
            <p class="admin-page-kicker">PSIKOLOGITEST &middot; {{ Auth::user()->isAdmin() ? 'Panel Admin' : 'Panel HR' }}</p>
            <h1 class="admin-page-title">Hasil &amp; Skoring Tes</h1>
            <p class="admin-page-sub">Ringkasan hasil semua tes dikelompokkan per kandidat (1 baris per peserta).</p>
        </div>
        <div class="admin-page-actions">
            <a href="{{ route('admin.users') }}" class="btn btn-sm btn-outline-secondary">
                <i class="fas fa-users mr-1"></i> {{ Auth::user()->isAdmin() ? 'Manajemen User' : 'Kandidat & Penugasan' }}
            </a>
            @include('admin.partials.export-dropdown', ['search' => $search ?? '', 'activeType' => $testType ?? 'all'])
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-body py-3">
            <form action="{{ route('admin.test-results') }}" method="GET" class="row align-items-end">
                <div class="col-md-5 mb-2 mb-md-0">
                    <label for="search" class="small font-weight-bold text-muted mb-1">Cari Kandidat</label>
                    <input type="text" name="search" id="search" value="{{ $search ?? '' }}" class="form-control form-control-sm" placeholder="Nama atau email kandidat...">
                </div>
                <div class="col-md-4 mb-2 mb-md-0">
                    <label for="test_type" class="small font-weight-bold text-muted mb-1">Memiliki Hasil Tes</label>
                    <select name="test_type" id="test_type" class="form-control form-control-sm" onchange="this.form.submit()">
                        <option value="">Semua Jenis Tes</option>
                        <option value="kraeplin" {{ ($testType ?? '') === 'kraeplin' ? 'selected' : '' }}>Tes Kraepelin</option>
                        <option value="disc" {{ ($testType ?? '') === 'disc' ? 'selected' : '' }}>DISC</option>
                        <option value="papi" {{ ($testType ?? '') === 'papi' ? 'selected' : '' }}>PAPI Kostick</option>
                        <option value="msdt" {{ ($testType ?? '') === 'msdt' ? 'selected' : '' }}>MSDT</option>
                    </select>
                </div>
                <div class="col-md-3 d-flex" style="gap: 6px;">
                    <button type="submit" class="btn btn-primary btn-sm flex-fill" style="background: var(--dash-accent); border-color: var(--dash-accent);">
                        <i class="fas fa-search"></i> Cari
                    </button>
                    <a href="{{ route('admin.test-results') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <div class="card admin-card-accent">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3 class="card-title mb-0" style="font-size: 15px; font-weight: 600;">
                Daftar Hasil Kandidat
                <span class="badge badge-light border ml-1 font-data">{{ $candidates->total() }}</span>
            </h3>
        </div>
        <div class="card-body p-0">
            @if($candidates->isEmpty())
                <div class="p-4 text-muted small mb-0">Belum ada kandidat yang menyelesaikan tes sesuai filter.</div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover mb-0 mobile-card-table">
                        <thead class="thead-light">
                            <tr>
                                <th style="width: 22%; min-width: 195px;">Kandidat</th>
                                <th style="width: 44%; min-width: 340px;">Ringkasan Hasil Tes</th>
                                <th style="width: 11%; min-width: 110px;">Progres</th>
                                <th style="width: 12%; min-width: 135px;">Terakhir Selesai</th>
                                <th class="text-right" style="width: 11%; min-width: 145px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($candidates as $candidate)
                                @php
                                    $summary = $candidateSummaries[$candidate->id] ?? ['items' => [], 'latest_at' => null, 'assigned_total' => 0, 'assigned_completed' => 0];
                                    $items = $summary['items'];
                                @endphp
                                <tr>
                                    <td class="mobile-cell-head">
                                        <strong>{{ $candidate->name }}</strong>
                                        <div class="small text-muted">{{ $candidate->email }}</div>
                                    </td>
                                    <td data-label="Ringkasan Hasil Tes" class="mobile-cell-full">
                                        <div class="d-flex flex-column" style="gap: 7px; width: 100%;">
                                            @foreach($items as $item)
                                                <div class="admin-result-item">
                                                    <a href="{{ $item['url'] }}" class="admin-pill admin-pill--sub justify-content-center text-decoration-none">
                                                        {{ $item['label'] }}
                                                    </a>
                                                    <span class="small text-dark">{{ $item['summary'] }}</span>
                                                </div>
                                            @endforeach
                                        </div>
                                    </td>
                                    <td data-label="Progres">
                                        @if($summary['assigned_total'] > 0)
                                            <span class="admin-pill font-data {{ $summary['assigned_completed'] >= $summary['assigned_total'] ? 'admin-pill--green' : 'admin-pill--teal' }}">
                                                {{ $summary['assigned_completed'] }} / {{ $summary['assigned_total'] }} tes
                                            </span>
                                        @else
                                            <span class="admin-pill admin-pill--green font-data">{{ count($items) }} tes</span>
                                        @endif
                                    </td>
                                    <td data-label="Terakhir Selesai" class="text-nowrap small text-muted font-data">
                                        {{ $summary['latest_at'] ? $summary['latest_at']->format('d/m/Y H:i') : '-' }}
                                    </td>
                                    <td class="text-right text-nowrap mobile-cell-actions">
                                        <div class="table-actions-group">
                                            <a href="{{ route('admin.users.results', $candidate) }}" class="btn btn-sm btn-primary" style="background: var(--dash-accent); border-color: var(--dash-accent);">
                                                <i class="fas fa-id-card mr-1"></i> Rekap Lengkap
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if($candidates->hasPages())
                    <div class="p-3 border-top d-flex justify-content-center">
                        {{ $candidates->links() }}
                    </div>
                @endif
            @endif
        </div>
    </div>
</div>
@endsection
