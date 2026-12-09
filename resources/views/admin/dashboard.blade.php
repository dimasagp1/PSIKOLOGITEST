@extends('layouts.app')

@section('title', Auth::user()->isAdmin() ? 'Dashboard Admin' : 'Dashboard HR')

@push('styles')
<style>
    .dash-type-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 12px;
        width: 100%;
    }
    @media (max-width: 767.98px) {
        .dash-type-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
    @media (max-width: 479.98px) {
        .dash-type-grid { grid-template-columns: 1fr; }
    }
    .dash-type-tile {
        display: block;
        padding: 14px 16px;
        border: 1px solid var(--dash-line);
        border-radius: 8px;
        background: var(--dash-surface);
        color: var(--dash-ink);
        text-decoration: none;
        transition: border-color 0.15s ease, background-color 0.15s ease;
    }
    .dash-type-tile:hover {
        border-color: var(--dash-accent);
        background: var(--dash-accent-soft);
        color: var(--dash-ink);
        text-decoration: none;
    }
    .dash-type-tile-label {
        font-size: 11px;
        font-weight: 600;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        color: var(--dash-muted);
    }
    .dash-type-tile-val {
        margin: 4px 0 2px;
        font-family: var(--font-mono);
        font-variant-numeric: tabular-nums;
        font-size: 24px;
        font-weight: 700;
        color: var(--color-primary-strong);
        line-height: 1.15;
    }
    .dash-type-tile-sub {
        font-size: 12px;
        color: var(--dash-muted);
    }
    .dash-tab-pills .nav-link {
        padding: 6px 12px;
        font-size: 12px;
        font-weight: 600;
        color: var(--dash-muted);
        border-radius: 6px;
    }
    .dash-tab-pills .nav-link.active {
        background: var(--dash-accent);
        color: #FFFFFF;
    }
    @media (max-width: 767.98px) {
        .dash-tab-pills {
            width: 100%;
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 4px;
        }
        .dash-tab-pills .nav-link {
            text-align: center;
            min-height: 38px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 6px 8px;
        }
    }
</style>
@endpush

@section('content')
@php $isAdmin = Auth::user()->isAdmin(); @endphp

<div class="container-fluid">
    <div class="admin-page-head">
        <div>
            <p class="admin-page-kicker">PSIKOLOGITEST &middot; {{ $isAdmin ? 'Panel Admin' : 'Panel HR' }}</p>
            <h1 class="admin-page-title">Dashboard</h1>
            <p class="admin-page-sub">
                {{ $isAdmin ? 'Pantau akun sistem, progres pengerjaan tes, dan aktivitas asesmen terbaru.' : 'Pantau progres kandidat, penugasan tes, dan ringkasan hasil terbaru.' }}
            </p>
        </div>
        <div class="admin-page-actions">
            @if($isAdmin)
                <a href="{{ route('admin.users.create') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="fas fa-user-plus mr-1"></i> Tambah User
                </a>
                <a href="{{ route('admin.users') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="fas fa-users mr-1"></i> Manajemen User
                </a>
            @else
                <a href="{{ route('admin.users') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="fas fa-users mr-1"></i> Kandidat &amp; Penugasan
                </a>
            @endif
            <a href="{{ route('admin.test-results') }}" class="btn btn-sm btn-primary" style="background: var(--dash-accent); border-color: var(--dash-accent);">
                <i class="fas fa-chart-bar mr-1"></i> Hasil &amp; Skoring
            </a>
        </div>
    </div>

    <div class="admin-kpi-grid">
        @if($isAdmin)
            <a href="{{ route('admin.users') }}" class="admin-kpi admin-kpi--accent">
                <span class="admin-kpi-label">Total Akun</span>
                <span class="admin-kpi-value">{{ $totalUsers }}</span>
                <span class="admin-kpi-foot">{{ $totalCandidates }} kandidat &middot; {{ $staffCount }} HR/Admin &rarr;</span>
            </a>
        @else
            <a href="{{ route('admin.users') }}" class="admin-kpi admin-kpi--accent">
                <span class="admin-kpi-label">Kandidat Terdaftar</span>
                <span class="admin-kpi-value">{{ $totalCandidates }}</span>
                <span class="admin-kpi-foot">{{ $candidatesPending }} belum selesai tes &rarr;</span>
            </a>
        @endif

        <a href="{{ route('admin.test-results') }}" class="admin-kpi">
            <span class="admin-kpi-label">Kandidat Selesai Tes</span>
            <span class="admin-kpi-value">{{ $candidatesCompletedAny }}</span>
            <span class="admin-kpi-foot">Dari {{ $totalCandidates }} kandidat terdaftar &rarr;</span>
        </a>

        <a href="{{ route('admin.analytics') }}" class="admin-kpi">
            <span class="admin-kpi-label">Total Tes Selesai</span>
            <span class="admin-kpi-value">{{ $totalTests }}</span>
            <span class="admin-kpi-foot">{{ $todayTests }} selesai hari ini &rarr;</span>
        </a>

        <a href="{{ route('admin.users') }}" class="admin-kpi">
            <span class="admin-kpi-label">Sesi Berlangsung</span>
            <span class="admin-kpi-value">{{ $inProgressCount }}</span>
            <span class="admin-kpi-foot">{{ $candidatesPending }} kandidat menunggu selesai &rarr;</span>
        </a>
    </div>

    <div class="row mb-3">
        <div class="col-lg-8 mb-3 mb-lg-0">
            <div class="card admin-card-accent h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0" style="font-size: 15px; font-weight: 600;">Ringkasan per Jenis Tes</h3>
                    <span class="small text-muted">Klik kartu untuk filter hasil</span>
                </div>
                <div class="card-body d-flex align-items-center">
                    <div class="dash-type-grid">
                        @foreach(['kraeplin' => 'Tes Kraepelin', 'disc' => 'DISC', 'papi' => 'PAPI Kostick', 'msdt' => 'MSDT'] as $type => $label)
                            <a href="{{ route('admin.test-results', ['test_type' => $type]) }}" class="dash-type-tile">
                                <div class="dash-type-tile-label">{{ $label }}</div>
                                <div class="dash-type-tile-val">{{ $completedByType[$type] ?? 0 }}</div>
                                <div class="dash-type-tile-sub">tes selesai &rarr;</div>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card admin-card-accent h-100">
                <div class="card-header">
                    <h3 class="card-title mb-0" style="font-size: 15px; font-weight: 600;">
                        {{ $isAdmin ? 'Aksi Cepat Admin' : 'Aksi Cepat HR' }}
                    </h3>
                </div>
                <div class="card-body d-flex flex-column justify-content-center" style="gap: 8px;">
                    @if($isAdmin)
                        <a href="{{ route('admin.users.create') }}" class="btn btn-outline-secondary btn-sm text-left">
                            <i class="fas fa-user-plus mr-2"></i> Tambah Akun Baru (Admin / HR / User)
                        </a>
                        <a href="{{ route('admin.users') }}" class="btn btn-outline-secondary btn-sm text-left">
                            <i class="fas fa-users-cog mr-2"></i> Kelola Akun, Password &amp; Reset Tes
                        </a>
                    @else
                        <a href="{{ route('admin.users') }}" class="btn btn-outline-secondary btn-sm text-left">
                            <i class="fas fa-tasks mr-2"></i> Atur Penugasan Tes Kandidat
                        </a>
                        <a href="{{ route('admin.test-results') }}" class="btn btn-outline-secondary btn-sm text-left">
                            <i class="fas fa-id-card mr-2"></i> Lihat Rekap Hasil Kandidat
                        </a>
                    @endif
                    @include('admin.partials.export-dropdown', [
                        'btnClass' => 'btn btn-outline-secondary btn-sm',
                        'btnStyle' => '',
                        'label' => 'Export Hasil Tes (CSV)',
                        'block' => true,
                    ])
                    <a href="{{ route('admin.analytics') }}" class="btn btn-outline-secondary btn-sm text-left">
                        <i class="fas fa-chart-line mr-2"></i> Buka Analitik Tes
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="card admin-card-accent">
        <div class="card-header d-flex justify-content-between align-items-center flex-wrap" style="gap: 10px;">
            <div class="d-flex align-items-center flex-wrap" style="gap: 12px;">
                <h3 class="card-title mb-0" style="font-size: 15px; font-weight: 600;">Aktivitas Tes Terbaru</h3>
                <ul class="nav nav-pills dash-tab-pills" id="recentTestsTabs" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" id="tab-all-link" data-toggle="pill" href="#tab-all" role="tab">Semua ({{ $recentActivities->count() }})</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="tab-psych-link" data-toggle="pill" href="#tab-psych" role="tab">Psikologis ({{ $recentPsychologicalTests->count() }})</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="tab-kraeplin-link" data-toggle="pill" href="#tab-kraeplin" role="tab">Kraepelin ({{ $recentTests->count() }})</a>
                    </li>
                </ul>
            </div>
            <a href="{{ route('admin.test-results') }}" class="btn btn-sm btn-outline-secondary">Lihat Semua Hasil &rarr;</a>
        </div>

        <div class="card-body p-0">
            <div class="tab-content">
                <div class="tab-pane fade show active" id="tab-all" role="tabpanel">
                    @if($recentActivities->isNotEmpty())
                        <div class="table-responsive">
                            <table class="table table-hover mb-0 mobile-card-table">
                                <thead class="thead-light">
                                    <tr>
                                        <th style="width: 24%; min-width: 200px;">Kandidat</th>
                                        <th style="width: 14%; min-width: 120px;">Jenis Tes</th>
                                        <th style="width: 34%; min-width: 240px;">Ringkasan Skor</th>
                                        <th style="width: 14%; min-width: 130px;">Selesai</th>
                                        <th class="text-right" style="width: 14%; min-width: 140px;">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recentActivities as $activity)
                                        <tr>
                                            <td class="mobile-cell-head">
                                                <strong>{{ $activity['user']->name }}</strong>
                                                <div class="small text-muted">{{ $activity['user']->email }}</div>
                                            </td>
                                            <td data-label="Jenis Tes"><span class="admin-pill admin-pill--sub">{{ $activity['label'] }}</span></td>
                                            <td data-label="Ringkasan Skor" class="small text-dark mobile-cell-full">{{ $activity['summary'] }}</td>
                                            <td data-label="Selesai" class="text-nowrap small text-muted">{{ $activity['completed_at']?->format('d/m/Y H:i') ?? '-' }}</td>
                                            <td class="text-right text-nowrap mobile-cell-actions">
                                                <div class="table-actions-group">
                                                    <a href="{{ $activity['detail_url'] }}" class="btn btn-sm btn-outline-secondary">Detail</a>
                                                    <a href="{{ $activity['rekap_url'] }}" class="btn btn-sm btn-primary" style="background: var(--dash-accent); border-color: var(--dash-accent);">Rekap</a>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="p-4 text-muted small mb-0">Belum ada aktivitas tes yang selesai.</div>
                    @endif
                </div>

                <div class="tab-pane fade" id="tab-psych" role="tabpanel">
                    @if($recentPsychologicalTests->isNotEmpty())
                        <div class="table-responsive">
                            <table class="table table-hover mb-0 mobile-card-table">
                                <thead class="thead-light">
                                    <tr>
                                        <th style="width: 24%; min-width: 200px;">Kandidat</th>
                                        <th style="width: 14%; min-width: 120px;">Jenis Tes</th>
                                        <th style="width: 34%; min-width: 240px;">Ringkasan Skor</th>
                                        <th style="width: 14%; min-width: 130px;">Selesai</th>
                                        <th class="text-right" style="width: 14%; min-width: 140px;">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recentPsychologicalTests as $result)
                                        <tr>
                                            <td class="mobile-cell-head">
                                                <strong>{{ $result->user->name }}</strong>
                                                <div class="small text-muted">{{ $result->user->email }}</div>
                                            </td>
                                            <td data-label="Jenis Tes"><span class="admin-pill admin-pill--sub">{{ config('tests.' . $result->test_type . '.label', $result->test_type) }}</span></td>
                                            <td data-label="Ringkasan Skor" class="small text-dark mobile-cell-full">{{ $psychSummaries[$result->id] ?? '-' }}</td>
                                            <td data-label="Selesai" class="text-nowrap small text-muted">{{ $result->completed_at?->format('d/m/Y H:i') ?? '-' }}</td>
                                            <td class="text-right text-nowrap mobile-cell-actions">
                                                <div class="table-actions-group">
                                                    <a href="{{ route('admin.psychological-results.show', $result) }}" class="btn btn-sm btn-outline-secondary">Detail</a>
                                                    <a href="{{ route('admin.users.results', $result->user) }}" class="btn btn-sm btn-primary" style="background: var(--dash-accent); border-color: var(--dash-accent);">Rekap</a>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="p-4 text-muted small mb-0">Belum ada hasil DISC, PAPI Kostick, atau MSDT yang selesai.</div>
                    @endif
                </div>

                <div class="tab-pane fade" id="tab-kraeplin" role="tabpanel">
                    @if($recentTests->isNotEmpty())
                        <div class="table-responsive">
                            <table class="table table-hover mb-0 mobile-card-table">
                                <thead class="thead-light">
                                    <tr>
                                        <th style="width: 24%; min-width: 200px;">Kandidat</th>
                                        <th style="width: 18%; min-width: 165px;">Hasil (B / S / L)</th>
                                        <th style="width: 10%; min-width: 85px;">Akurasi</th>
                                        <th style="width: 16%; min-width: 135px;">Performa</th>
                                        <th style="width: 14%; min-width: 130px;">Selesai</th>
                                        <th class="text-right" style="width: 18%; min-width: 140px;">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recentTests as $test)
                                        @php
                                            $performanceLevel = $test->analysis_results['performance_level'] ?? 'Tidak Ada';
                                            $pillClass = match ($performanceLevel) {
                                                'Sangat Baik' => 'admin-pill--green',
                                                'Baik' => 'admin-pill--teal',
                                                'Cukup' => 'admin-pill--amber',
                                                'Kurang' => 'admin-pill--orange',
                                                'Perlu Perbaikan' => 'admin-pill--red',
                                                default => 'admin-pill--neutral',
                                            };
                                        @endphp
                                        <tr>
                                            <td class="mobile-cell-head">
                                                <strong>{{ $test->user->name }}</strong>
                                                <div class="small text-muted">{{ $test->user->email }}</div>
                                            </td>
                                            <td data-label="Hasil (Benar / Salah / Lewat)">
                                                <div class="d-flex flex-wrap" style="gap: 4px;">
                                                    <span class="admin-pill admin-pill--green" title="Benar">{{ $test->correct_answers }} B</span>
                                                    <span class="admin-pill admin-pill--orange" title="Salah">{{ $test->wrong_answers }} S</span>
                                                    <span class="admin-pill admin-pill--sub" title="Dilewati">{{ $test->skipped_answers ?? 0 }} L</span>
                                                </div>
                                            </td>
                                            <td data-label="Akurasi"><strong>{{ number_format((float) ($test->analysis_results['accuracy'] ?? 0), 1, ',', '.') }}%</strong></td>
                                            <td data-label="Performa"><span class="admin-pill {{ $pillClass }}">{{ $performanceLevel }}</span></td>
                                            <td data-label="Selesai" class="text-nowrap small text-muted">{{ $test->created_at->format('d/m/Y H:i') }}</td>
                                            <td class="text-right text-nowrap mobile-cell-actions">
                                                <div class="table-actions-group">
                                                    <a href="{{ route('admin.results.show', $test) }}" class="btn btn-sm btn-outline-secondary">Detail</a>
                                                    <a href="{{ route('admin.users.results', $test->user) }}" class="btn btn-sm btn-primary" style="background: var(--dash-accent); border-color: var(--dash-accent);">Rekap</a>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="p-4 text-muted small mb-0">Belum ada hasil Tes Kraepelin yang tersimpan.</div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
