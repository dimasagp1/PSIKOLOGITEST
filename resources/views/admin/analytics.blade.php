@extends('layouts.app')

@section('title', 'Analitik Tes')

@push('styles')
<style>
    .an-period-group {
        display: inline-flex;
        padding: 3px;
        border: 1px solid var(--dash-line);
        border-radius: 8px;
        background: var(--dash-raised);
        gap: 2px;
    }
    .an-period-btn {
        display: inline-flex;
        align-items: center;
        padding: 5px 11px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
        color: var(--dash-muted);
        text-decoration: none;
    }
    .an-period-btn:hover {
        background: var(--dash-accent-soft);
        color: var(--dash-accent-strong);
        text-decoration: none;
    }
    .an-period-btn.is-active {
        background: var(--dash-accent);
        color: #FFFFFF;
    }

    .an-chart-wrap {
        position: relative;
        height: 255px;
        width: 100%;
    }
    .an-bar-item + .an-bar-item { margin-top: 10px; }
    .an-bar-trigger {
        display: block;
        width: 100%;
        min-height: 44px;
        padding: 8px 10px;
        border: 1px solid transparent;
        border-radius: 8px;
        background: transparent;
        text-align: left;
        cursor: pointer;
        transition: background-color 0.15s ease, border-color 0.15s ease;
    }
    .an-bar-trigger:hover {
        background: var(--dash-accent-soft);
        border-color: var(--dash-accent-line);
    }
    .an-bar-trigger:focus-visible {
        outline: 2px solid var(--color-primary-strong);
        outline-offset: 2px;
    }
    .an-bar-trigger + .an-bar-trigger { margin-top: 4px; }
    .an-bar-head {
        display: flex;
        justify-content: space-between;
        align-items: baseline;
        gap: 8px;
        font-size: 13px;
        margin-bottom: 4px;
    }
    .an-bar-label { font-weight: 600; color: var(--dash-ink); }
    .an-bar-meta { font-family: var(--font-mono); font-variant-numeric: tabular-nums; font-size: 11.5px; color: var(--dash-muted); white-space: nowrap; }
    .an-bar-track {
        height: 8px;
        border-radius: 999px;
        background: var(--dash-line);
        overflow: hidden;
    }
    .an-bar-fill {
        height: 100%;
        border-radius: 999px;
        background: var(--dash-accent);
    }
    .an-bar-fill--soft { background: #5B9F9A; }
    .an-mini-stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 8px;
        margin-bottom: 14px;
    }
    .an-mini-stat {
        padding: 10px 12px;
        border: 1px solid var(--dash-line);
        border-radius: 8px;
        background: var(--dash-surface);
    }
    .an-mini-stat span {
        display: block;
        font-size: 10px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: var(--dash-muted);
    }
    .an-mini-stat strong {
        display: block;
        margin-top: 2px;
        font-family: var(--font-mono);
        font-variant-numeric: tabular-nums;
        font-size: 17px;
        font-weight: 700;
        color: var(--dash-accent-strong);
    }
    .an-papi-cols {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
    }
    .an-subhead {
        margin: 0 0 8px;
        font-family: var(--font-heading);
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        color: var(--dash-muted);
    }
    .an-rank-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 24px;
        height: 24px;
        border-radius: 50%;
        background: var(--dash-accent-soft);
        color: var(--dash-accent-strong);
        font-family: var(--font-mono);
        font-variant-numeric: tabular-nums;
        font-size: 12px;
        font-weight: 700;
    }
    .an-rank-badge--top {
        background: var(--dash-accent);
        color: #FFFFFF;
    }
    @media (max-width: 767.98px) {
        .an-mini-stats { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .an-papi-cols { grid-template-columns: 1fr; }
        .an-period-group {
            width: 100%;
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
        .an-period-btn {
            justify-content: center;
            min-height: 38px;
        }
        .an-matrix-search { width: 100% !important; min-width: 0 !important; }
        #candidateMatrixTable.is-collapsed-mobile tbody tr.an-matrix-extra {
            display: none !important;
        }
    }
</style>
@endpush

@section('content')
<div class="container-fluid">
    <div class="admin-page-head">
        <div>
            <p class="admin-page-kicker">PSIKOLOGITEST &middot; {{ Auth::user()->isAdmin() ? 'Panel Admin' : 'Panel HR' }}</p>
            <h1 class="admin-page-title">Analitik Tes</h1>
            <p class="admin-page-sub">Tren pengerjaan, sebaran profil tiap tes (klik bar untuk lihat nama kandidat), dan matriks keseluruhan kandidat.</p>
        </div>
        <div class="admin-page-actions align-items-center">
            <div class="an-period-group" role="group" aria-label="Filter periode">
                <a href="{{ route('admin.analytics', ['period' => 'all']) }}" class="an-period-btn {{ $period === 'all' ? 'is-active' : '' }}">Semua</a>
                <a href="{{ route('admin.analytics', ['period' => '30']) }}" class="an-period-btn {{ $period === '30' ? 'is-active' : '' }}">30 Hari</a>
                <a href="{{ route('admin.analytics', ['period' => '7']) }}" class="an-period-btn {{ $period === '7' ? 'is-active' : '' }}">7 Hari</a>
            </div>
            <a href="{{ route('admin.test-results') }}" class="btn btn-sm btn-outline-secondary">
                <i class="fas fa-chart-bar mr-1"></i> Hasil &amp; Skoring
            </a>
            @include('admin.partials.export-dropdown')
        </div>
    </div>

    <div class="admin-kpi-grid">
        <div class="admin-kpi admin-kpi--accent">
            <span class="admin-kpi-label">Rasio Penyelesaian</span>
            <span class="admin-kpi-value">{{ $completionRate }}%</span>
            <span class="admin-kpi-foot">{{ $totalCompletedAssignments }} dari {{ $totalAssigned }} penugasan selesai</span>
        </div>

        <div class="admin-kpi">
            <span class="admin-kpi-label">Total Tes Selesai</span>
            <span class="admin-kpi-value">{{ $totalCompletedTests }}</span>
            <span class="admin-kpi-foot">
                {{ $period === 'all' ? 'Sepanjang waktu' : ($period . ' hari terakhir') }}
            </span>
        </div>

        <div class="admin-kpi">
            <span class="admin-kpi-label">Kandidat Berpartisipasi</span>
            <span class="admin-kpi-value">{{ $uniqueParticipants }}</span>
            <span class="admin-kpi-foot">Dari {{ $totalCandidates }} akun kandidat terdaftar</span>
        </div>

        <div class="admin-kpi">
            <span class="admin-kpi-label">Sesi Berlangsung</span>
            <span class="admin-kpi-value">{{ $totalInProgressAssignments }}</span>
            <span class="admin-kpi-foot">Penugasan aktif saat ini</span>
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-lg-7 mb-3 mb-lg-0">
            <div class="card admin-card-accent h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0" style="font-size: 15px; font-weight: 600;">Aktivitas Tes Selesai (14 Hari Terakhir)</h3>
                    <span class="small text-muted">Kraepelin vs Psikologis</span>
                </div>
                <div class="card-body">
                    <div class="an-chart-wrap">
                        <canvas id="dailyAnalyticsChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0" style="font-size: 15px; font-weight: 600;">Penyelesaian per Jenis Tes</h3>
                    <span class="small text-muted">{{ $period === 'all' ? 'Semua waktu' : ($period . ' hari') }}</span>
                </div>
                <div class="card-body d-flex flex-column justify-content-center">
                    @foreach($funnelByType as $type => $item)
                        <div class="an-bar-item">
                            <div class="an-bar-head">
                                <span class="an-bar-label">{{ $item['label'] }}</span>
                                <span class="an-bar-meta">
                                    <strong>{{ $item['completed'] }}</strong>/{{ $item['total'] }} selesai ({{ $item['rate'] }}%)
                                </span>
                            </div>
                            <div class="an-bar-track">
                                <div class="an-bar-fill" style="width: {{ min(100, $item['rate']) }}%;"></div>
                            </div>
                            <div class="small text-muted mt-1">
                                {{ $item['in_progress'] }} berlangsung &middot; {{ $item['assigned'] }} belum dimulai
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        {{-- Kraepelin --}}
        <div class="col-lg-6 mb-3">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0" style="font-size: 15px; font-weight: 600;">Analitik Tes Kraepelin</h3>
                    <span class="small text-muted">Klik kategori untuk lihat kandidat</span>
                </div>
                <div class="card-body">
                    <div class="an-mini-stats">
                        <div class="an-mini-stat">
                            <span>Akurasi</span>
                            <strong>{{ $kraeplinSummary['avg_accuracy'] }}%</strong>
                        </div>
                        <div class="an-mini-stat">
                            <span>Kecepatan</span>
                            <strong>{{ $kraeplinSummary['avg_speed'] }} soal/mnt</strong>
                        </div>
                        <div class="an-mini-stat">
                            <span>Konsistensi</span>
                            <strong>{{ $kraeplinSummary['avg_consistency'] }}%</strong>
                        </div>
                        <div class="an-mini-stat">
                            <span>Kelelahan</span>
                            <strong>{{ $kraeplinSummary['avg_fatigue'] }}%</strong>
                        </div>
                    </div>

                    <p class="an-subhead">Distribusi Tingkat Performa</p>
                    @if($kraeplinSummary['total'] > 0)
                        @foreach($kraeplinSummary['levels'] as $levelName => $count)
                            @php $pct = round(($count / $kraeplinSummary['total']) * 100, 1); @endphp
                            <button type="button" class="an-bar-trigger js-category-trigger"
                                    data-group="kraeplin" data-key="{{ $levelName }}" data-title="Kraepelin — {{ $levelName }}">
                                <div class="an-bar-head">
                                    <span class="an-bar-label">{{ $levelName }}</span>
                                    <span class="an-bar-meta">{{ $count }} kandidat ({{ $pct }}%) &rarr;</span>
                                </div>
                                <div class="an-bar-track">
                                    <div class="an-bar-fill" style="width: {{ $pct }}%;"></div>
                                </div>
                            </button>
                        @endforeach
                    @else
                        <p class="text-muted small mb-0">Belum ada data Tes Kraepelin pada periode ini.</p>
                    @endif
                </div>
            </div>
        </div>

        {{-- DISC --}}
        <div class="col-lg-6 mb-3">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0" style="font-size: 15px; font-weight: 600;">Sebaran Profil Dominan DISC</h3>
                    <span class="small text-muted">Klik profil untuk lihat kandidat</span>
                </div>
                <div class="card-body">
                    @php
                        $discNames = [
                            'D' => 'D — Dominance (Tegas & Target)',
                            'I' => 'I — Influence (Komunikatif & Persuasif)',
                            'S' => 'S — Steadiness (Stabil & Kooperatif)',
                            'C' => 'C — Compliance (Teliti & Analitis)',
                        ];
                    @endphp
                    @if($discAnalyzed > 0)
                        @foreach($discTraits as $trait => $count)
                            @php $pct = round(($count / $discAnalyzed) * 100, 1); @endphp
                            <button type="button" class="an-bar-trigger js-category-trigger"
                                    data-group="disc" data-key="{{ $trait }}" data-title="DISC — {{ $discNames[$trait] ?? $trait }}">
                                <div class="an-bar-head">
                                    <span class="an-bar-label">{{ $discNames[$trait] ?? $trait }}</span>
                                    <span class="an-bar-meta">{{ $count }} kandidat ({{ $pct }}%) &rarr;</span>
                                </div>
                                <div class="an-bar-track">
                                    <div class="an-bar-fill" style="width: {{ $pct }}%;"></div>
                                </div>
                            </button>
                        @endforeach
                        <p class="small text-muted mt-3 mb-0">Berdasarkan dimensi tertinggi grafik Change ({{ $discAnalyzed }} kandidat dengan jawaban valid).</p>
                    @else
                        <p class="text-muted small mb-0">Belum ada data DISC yang terisi pada periode ini.</p>
                    @endif
                </div>
            </div>
        </div>

        {{-- MSDT --}}
        <div class="col-lg-6 mb-3">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0" style="font-size: 15px; font-weight: 600;">Sebaran Gaya Kepemimpinan MSDT</h3>
                    <span class="small text-muted">Klik gaya untuk lihat kandidat</span>
                </div>
                <div class="card-body">
                    @if($msdtAnalyzed > 0)
                        <div class="an-mini-stats" style="grid-template-columns: repeat(3, minmax(0, 1fr));">
                            <div class="an-mini-stat">
                                <span>TO Tinggi</span>
                                <strong>{{ round(($msdtHighDims['TO'] / $msdtAnalyzed) * 100) }}%</strong>
                            </div>
                            <div class="an-mini-stat">
                                <span>RO Tinggi</span>
                                <strong>{{ round(($msdtHighDims['RO'] / $msdtAnalyzed) * 100) }}%</strong>
                            </div>
                            <div class="an-mini-stat">
                                <span>Efektivitas Tinggi</span>
                                <strong>{{ round(($msdtHighDims['E'] / $msdtAnalyzed) * 100) }}%</strong>
                            </div>
                        </div>

                        <p class="an-subhead">Gaya Terbanyak ({{ $msdtAnalyzed }} kandidat)</p>
                        @foreach($msdtStyles as $styleName => $count)
                            @php $pct = round(($count / $msdtAnalyzed) * 100, 1); @endphp
                            <button type="button" class="an-bar-trigger js-category-trigger"
                                    data-group="msdt" data-key="{{ $styleName }}" data-title="MSDT — Gaya {{ $styleName }}">
                                <div class="an-bar-head">
                                    <span class="an-bar-label">{{ $styleName }}</span>
                                    <span class="an-bar-meta">{{ $count }} kandidat ({{ $pct }}%) &rarr;</span>
                                </div>
                                <div class="an-bar-track">
                                    <div class="an-bar-fill an-bar-fill--soft" style="width: {{ $pct }}%;"></div>
                                </div>
                            </button>
                        @endforeach
                    @else
                        <p class="text-muted small mb-0">Belum ada data MSDT yang terisi pada periode ini.</p>
                    @endif
                </div>
            </div>
        </div>

        {{-- PAPI Kostick --}}
        <div class="col-lg-6 mb-3">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0" style="font-size: 15px; font-weight: 600;">Rata-rata Aspek Terkuat PAPI Kostick</h3>
                    <span class="small text-muted">Klik aspek untuk ranking kandidat</span>
                </div>
                <div class="card-body">
                    @if($papiAnalyzed > 0)
                        <div class="an-papi-cols">
                            <div>
                                <p class="an-subhead">Top 5 Peran (Role)</p>
                                @foreach($papiTopRoles as $aspect)
                                    <button type="button" class="an-bar-trigger js-category-trigger"
                                            data-group="papi" data-key="{{ $aspect['code'] }}" data-title="PAPI Role — {{ $aspect['code'] }} ({{ $aspect['name'] }})">
                                        <div class="an-bar-head">
                                            <span class="an-bar-label">{{ $aspect['code'] }} &middot; {{ $aspect['name'] }}</span>
                                            <span class="an-bar-meta">{{ number_format($aspect['avg'], 1, ',', '.') }}/9 &rarr;</span>
                                        </div>
                                        <div class="an-bar-track">
                                            <div class="an-bar-fill" style="width: {{ min(100, ($aspect['avg'] / 9) * 100) }}%;"></div>
                                        </div>
                                    </button>
                                @endforeach
                            </div>
                            <div>
                                <p class="an-subhead">Top 5 Kebutuhan (Need)</p>
                                @foreach($papiTopNeeds as $aspect)
                                    <button type="button" class="an-bar-trigger js-category-trigger"
                                            data-group="papi" data-key="{{ $aspect['code'] }}" data-title="PAPI Need — {{ $aspect['code'] }} ({{ $aspect['name'] }})">
                                        <div class="an-bar-head">
                                            <span class="an-bar-label">{{ $aspect['code'] }} &middot; {{ $aspect['name'] }}</span>
                                            <span class="an-bar-meta">{{ number_format($aspect['avg'], 1, ',', '.') }}/9 &rarr;</span>
                                        </div>
                                        <div class="an-bar-track">
                                            <div class="an-bar-fill an-bar-fill--soft" style="width: {{ min(100, ($aspect['avg'] / 9) * 100) }}%;"></div>
                                        </div>
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    @else
                        <p class="text-muted small mb-0">Belum ada data PAPI Kostick yang terisi pada periode ini.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Top Kandidat Kraepelin --}}
    <div class="card admin-card-accent mb-3">
        <div class="card-header d-flex justify-content-between align-items-center flex-wrap" style="gap: 8px;">
            <h3 class="card-title mb-0" style="font-size: 15px; font-weight: 600;">
                Top 5 Kandidat Tes Kraepelin
            </h3>
            <span class="small text-muted">Diurutkan berdasarkan skor performa komposit, jumlah benar, dan akurasi</span>
        </div>
        <div class="card-body p-0">
            @if(!empty($kraeplinTopCandidates))
                <div class="table-responsive">
                    <table class="table table-hover mb-0 mobile-card-table">
                        <thead class="thead-light">
                            <tr>
                                <th style="width: 7%; min-width: 75px;">Peringkat</th>
                                <th style="width: 23%; min-width: 195px;">Kandidat</th>
                                <th style="width: 13%; min-width: 120px;">Skor Benar</th>
                                <th style="width: 10%; min-width: 85px;">Akurasi</th>
                                <th style="width: 23%; min-width: 205px;">Kecepatan &amp; Waktu</th>
                                <th style="width: 13%; min-width: 125px;">Performa</th>
                                <th class="text-right" style="width: 11%; min-width: 135px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($kraeplinTopCandidates as $idx => $top)
                                @php
                                    $topLevelPill = match ($top['level'] ?? '') {
                                        'Sangat Baik' => 'admin-pill--green',
                                        'Baik' => 'admin-pill--teal',
                                        'Cukup' => 'admin-pill--amber',
                                        'Kurang' => 'admin-pill--orange',
                                        'Perlu Perbaikan' => 'admin-pill--red',
                                        default => 'admin-pill--neutral',
                                    };
                                    $speedPill = match ($top['speed_label'] ?? '') {
                                        'Sangat Cepat' => 'admin-pill--green',
                                        'Memadai' => 'admin-pill--teal',
                                        'Sedang' => 'admin-pill--amber',
                                        default => 'admin-pill--orange',
                                    };
                                @endphp
                                <tr>
                                    <td class="mobile-hide-cell" data-label="Peringkat">
                                        <span class="an-rank-badge {{ $idx === 0 ? 'an-rank-badge--top' : '' }}">{{ $idx + 1 }}</span>
                                    </td>
                                    <td class="mobile-cell-head">
                                        <div>
                                            <div class="d-flex align-items-center flex-wrap" style="gap: 6px;">
                                                <span class="an-rank-badge {{ $idx === 0 ? 'an-rank-badge--top' : '' }} d-inline-flex d-md-none">{{ $idx + 1 }}</span>
                                                <strong>{{ $top['name'] }}</strong>
                                            </div>
                                            <div class="small text-muted">{{ $top['email'] }}</div>
                                        </div>
                                        <span class="admin-pill {{ $topLevelPill }} d-inline-flex d-md-none">
                                            {{ $top['level'] }} &middot; {{ number_format($top['performance_score'], 1, ',', '.') }}
                                        </span>
                                    </td>
                                    <td data-label="Skor Benar">
                                        <strong>{{ $top['correct'] }}{{ !empty($top['is_column_format']) ? ' benar' : '/50' }}</strong>
                                        <div class="small text-muted">
                                            {{ $top['attempted'] }} dikerjakan
                                            @if(!empty($top['is_column_format']))
                                                &middot; {{ $top['total_label'] }}
                                            @endif
                                        </div>
                                    </td>
                                    <td data-label="Akurasi"><strong>{{ number_format($top['accuracy'], 1, ',', '.') }}%</strong></td>
                                    <td data-label="Kecepatan & Waktu" class="mobile-cell-full">
                                        <div class="d-flex align-items-center flex-wrap" style="gap: 6px;">
                                            <strong>{{ number_format($top['speed'], 1, ',', '.') }} soal/mnt</strong>
                                            <span class="admin-pill {{ $speedPill }}">{{ $top['speed_label'] }}</span>
                                        </div>
                                        <div class="small text-muted mt-1">
                                            Durasi {{ floor($top['duration'] / 60) }}m {{ $top['duration'] % 60 }}s
                                            @if($top['sec_per_question'] !== null)
                                                &middot; ~{{ number_format($top['sec_per_question'], 1, ',', '.') }} dtk/soal
                                            @endif
                                        </div>
                                    </td>
                                    <td class="mobile-hide-cell" data-label="Performa">
                                        <span class="admin-pill {{ $topLevelPill }}">{{ $top['level'] }}</span>
                                        <div class="small text-muted mt-1">Skor {{ number_format($top['performance_score'], 1, ',', '.') }}/100</div>
                                    </td>
                                    <td class="text-right text-nowrap mobile-cell-actions">
                                        <div class="table-actions-group">
                                            <a href="{{ $top['detail_url'] }}" class="btn btn-sm btn-outline-secondary">Detail</a>
                                            <a href="{{ $top['rekap_url'] }}" class="btn btn-sm btn-primary" style="background: var(--dash-accent); border-color: var(--dash-accent);">Rekap</a>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="p-3 text-muted small mb-0">Belum ada kandidat dengan jawaban Tes Kraepelin pada periode ini.</div>
            @endif
        </div>
    </div>

    {{-- Matriks Keseluruhan Kandidat --}}
    <div class="card admin-card-accent">
        <div class="card-header d-flex justify-content-between align-items-center flex-wrap" style="gap: 10px;">
            <div>
                <h3 class="card-title mb-0" style="font-size: 15px; font-weight: 600;">
                    Matriks Profil Keseluruhan per Kandidat
                    <span class="badge badge-light border ml-1">{{ count($candidateProfiles) }}</span>
                </h3>
                <div class="small text-muted">Ringkasan posisi dan karakter kandidat di keempat alat tes dalam satu pandangan.</div>
            </div>
            <div class="an-matrix-search" style="min-width: 240px;">
                <input type="text" id="matrixSearchInput" class="form-control form-control-sm" placeholder="Filter cepat nama atau email kandidat...">
            </div>
        </div>
        <div class="card-body p-0">
            @if(!empty($candidateProfiles))
                <div class="table-responsive">
                    <table class="table table-hover mb-0 mobile-card-table is-collapsed-mobile" id="candidateMatrixTable">
                        <thead class="thead-light">
                            <tr>
                                <th style="width: 21%; min-width: 190px;">Kandidat</th>
                                <th style="width: 16%; min-width: 155px;">Kraepelin</th>
                                <th style="width: 16%; min-width: 160px;">DISC</th>
                                <th style="width: 21%; min-width: 185px;">PAPI Kostick</th>
                                <th style="width: 16%; min-width: 150px;">MSDT</th>
                                <th class="text-right" style="width: 10%; min-width: 95px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($candidateProfiles as $profile)
                                <tr class="{{ $loop->index >= 5 ? 'an-matrix-extra' : '' }}">
                                    <td class="mobile-cell-head">
                                        <div>
                                            <strong>{{ $profile['user']->name }}</strong>
                                            <div class="small text-muted">{{ $profile['user']->email }}</div>
                                        </div>
                                        <span class="admin-pill admin-pill--sub" style="font-size: 10.5px; padding: 2px 7px;">
                                            {{ $profile['completed_count'] }}/4 tes
                                        </span>
                                    </td>
                                    <td data-label="Kraepelin" class="small">
                                        @if($profile['kraeplin'])
                                            @php
                                                $matPill = match ($profile['kraeplin']['level'] ?? '') {
                                                    'Sangat Baik' => 'admin-pill--green',
                                                    'Baik' => 'admin-pill--teal',
                                                    'Cukup' => 'admin-pill--amber',
                                                    'Kurang' => 'admin-pill--orange',
                                                    'Perlu Perbaikan' => 'admin-pill--red',
                                                    default => 'admin-pill--neutral',
                                                };
                                            @endphp
                                            <span class="admin-pill {{ $matPill }} mb-1">{{ $profile['kraeplin']['level'] }}</span>
                                            <div class="text-muted">{{ $profile['kraeplin']['summary'] }}</div>
                                        @else
                                            <span class="text-muted">Belum tes</span>
                                        @endif
                                    </td>
                                    <td data-label="DISC" class="small">
                                        @if(is_array($profile['disc']))
                                            <span class="admin-pill {{ ($profile['disc']['tone'] ?? '') === 'neutral' ? 'admin-pill--neutral' : 'admin-pill--teal' }} mb-1">
                                                {{ $profile['disc']['badge'] }}
                                            </span>
                                            <div class="text-muted">{{ $profile['disc']['summary'] }}</div>
                                        @else
                                            <span class="text-muted">Belum tes</span>
                                        @endif
                                    </td>
                                    <td data-label="PAPI Kostick" class="small">
                                        @if(is_array($profile['papi']))
                                            <span class="admin-pill {{ ($profile['papi']['tone'] ?? '') === 'neutral' ? 'admin-pill--neutral' : 'admin-pill--teal' }} mb-1">
                                                {{ $profile['papi']['badge'] }}
                                            </span>
                                            <div class="text-muted">{{ $profile['papi']['summary'] }}</div>
                                        @else
                                            <span class="text-muted">Belum tes</span>
                                        @endif
                                    </td>
                                    <td data-label="MSDT" class="small">
                                        @if(is_array($profile['msdt']))
                                            <span class="admin-pill {{ ($profile['msdt']['tone'] ?? '') === 'neutral' ? 'admin-pill--neutral' : 'admin-pill--teal' }} mb-1">
                                                {{ $profile['msdt']['badge'] }}
                                            </span>
                                            <div class="text-muted">{{ $profile['msdt']['summary'] }}</div>
                                        @else
                                            <span class="text-muted">Belum tes</span>
                                        @endif
                                    </td>
                                    <td class="text-right text-nowrap mobile-cell-actions">
                                        <div class="table-actions-group">
                                            <a href="{{ $profile['rekap_url'] }}" class="btn btn-sm btn-primary" style="background: var(--dash-accent); border-color: var(--dash-accent);">
                                                Rekap
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @if(count($candidateProfiles) > 5)
                    <div class="d-md-none p-3 border-top bg-white">
                        <button type="button" id="toggleMatrixMobileBtn" class="btn btn-outline-secondary btn-block" style="min-height: 42px; font-weight: 600;">
                            Tampilkan semua ({{ count($candidateProfiles) }} kandidat)
                        </button>
                    </div>
                @endif
            @else
                <div class="p-3 text-muted small mb-0">Belum ada kandidat yang menyelesaikan tes pada periode ini.</div>
            @endif
        </div>
    </div>
</div>

{{-- Modal Daftar Kandidat per Kategori --}}
<div class="modal fade" id="analyticsCandidatesModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header" style="background: var(--dash-accent); color: #FFFFFF;">
                <h5 class="modal-title" id="analyticsModalTitle">Daftar Kandidat</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Tutup">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body p-0">
                <div id="analyticsModalEmpty" class="p-4 text-muted small" style="display: none;">
                    Belum ada kandidat pada kategori ini.
                </div>
                <div class="table-responsive" id="analyticsModalTableWrap">
                    <table class="table table-hover mb-0 mobile-card-table">
                        <thead class="thead-light">
                            <tr>
                                <th>Kandidat</th>
                                <th>Ringkasan Skor</th>
                                <th class="text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="analyticsModalBody"></tbody>
                    </table>
                </div>
                @if(count($candidateProfiles) > 5)
                    <div class="d-md-none p-3 border-top bg-white">
                        <button type="button" id="toggleMatrixMobileBtn" class="btn btn-outline-secondary btn-block" style="min-height: 42px; font-weight: 600;">
                            Tampilkan semua ({{ count($candidateProfiles) }} kandidat)
                        </button>
                    </div>
                @endif
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-sm btn-outline-secondary" data-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const canvas = document.getElementById('dailyAnalyticsChart');
    if (canvas && typeof Chart !== 'undefined') {
        Chart.defaults.font.family = "'Source Sans 3', system-ui, -apple-system, 'Segoe UI', sans-serif";
        Chart.defaults.color = '#57504A';
        const daily = @json($dailyChart);

        new Chart(canvas.getContext('2d'), {
            type: 'bar',
            data: {
                labels: daily.labels,
                datasets: [
                    {
                        label: 'Tes Kraepelin',
                        data: daily.kraeplin,
                        backgroundColor: '#1F6F6B',
                        borderRadius: 4
                    },
                    {
                        label: 'Tes Psikologis (DISC / PAPI / MSDT)',
                        data: daily.psych,
                        backgroundColor: '#7AB8B3',
                        borderRadius: 4
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    x: {
                        stacked: true,
                        grid: { display: false }
                    },
                    y: {
                        stacked: true,
                        beginAtZero: true,
                        ticks: {
                            precision: 0
                        }
                    }
                },
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            boxWidth: 12,
                            font: { size: 12 }
                        }
                    }
                }
            }
        });
    }

    const categoryCandidates = @json($categoryCandidates);
    const modalTitle = document.getElementById('analyticsModalTitle');
    const modalBody = document.getElementById('analyticsModalBody');
    const modalEmpty = document.getElementById('analyticsModalEmpty');
    const modalTableWrap = document.getElementById('analyticsModalTableWrap');

    function renderCandidateModal(title, list) {
        modalTitle.textContent = title + ' (' + list.length + ' kandidat)';
        modalBody.innerHTML = '';

        if (!list.length) {
            modalEmpty.style.display = 'block';
            modalTableWrap.style.display = 'none';
        } else {
            modalEmpty.style.display = 'none';
            modalTableWrap.style.display = 'block';

            list.forEach(function (item) {
                const tr = document.createElement('tr');

                const tdUser = document.createElement('td');
                tdUser.className = 'mobile-cell-head';
                const strongName = document.createElement('strong');
                strongName.textContent = item.name;
                const divEmail = document.createElement('div');
                divEmail.className = 'small text-muted';
                divEmail.textContent = item.email;
                tdUser.appendChild(strongName);
                tdUser.appendChild(divEmail);

                const tdDetail = document.createElement('td');
                tdDetail.className = 'small mobile-cell-full';
                tdDetail.setAttribute('data-label', 'Ringkasan Skor');
                tdDetail.textContent = item.detail || '-';

                const tdAction = document.createElement('td');
                tdAction.className = 'text-right text-nowrap mobile-cell-actions';

                const actionsGroup = document.createElement('div');
                actionsGroup.className = 'table-actions-group';

                const detailLink = document.createElement('a');
                detailLink.href = item.detail_url;
                detailLink.className = 'btn btn-sm btn-outline-secondary';
                detailLink.textContent = 'Detail';

                const rekapLink = document.createElement('a');
                rekapLink.href = item.rekap_url;
                rekapLink.className = 'btn btn-sm btn-primary';
                rekapLink.style.background = 'var(--dash-accent)';
                rekapLink.style.borderColor = 'var(--dash-accent)';
                rekapLink.textContent = 'Rekap';

                actionsGroup.appendChild(detailLink);
                actionsGroup.appendChild(rekapLink);
                tdAction.appendChild(actionsGroup);

                tr.appendChild(tdUser);
                tr.appendChild(tdDetail);
                tr.appendChild(tdAction);
                modalBody.appendChild(tr);
            });
        }

        $('#analyticsCandidatesModal').modal('show');
    }

    document.querySelectorAll('.js-category-trigger').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const group = this.dataset.group;
            const key = this.dataset.key;
            const title = this.dataset.title || key;
            const list = (categoryCandidates[group] && categoryCandidates[group][key]) ? categoryCandidates[group][key] : [];
            renderCandidateModal(title, list);
        });
    });

    const matrixTable = document.getElementById('candidateMatrixTable');
    const matrixSearch = document.getElementById('matrixSearchInput');
    const toggleMatrixBtn = document.getElementById('toggleMatrixMobileBtn');
    const totalMatrixCount = {{ count($candidateProfiles) }};
    let matrixExpanded = false;

    function syncMatrixCollapseState(hasSearch) {
        if (!matrixTable) return;
        if (hasSearch || matrixExpanded) {
            matrixTable.classList.remove('is-collapsed-mobile');
        } else {
            matrixTable.classList.add('is-collapsed-mobile');
        }
    }

    if (toggleMatrixBtn && matrixTable) {
        toggleMatrixBtn.addEventListener('click', function () {
            matrixExpanded = !matrixExpanded;
            syncMatrixCollapseState(matrixSearch && matrixSearch.value.trim() !== '');
            this.textContent = matrixExpanded
                ? 'Ringkas (tampilkan 5 kandidat)'
                : 'Tampilkan semua (' + totalMatrixCount + ' kandidat)';
        });
    }

    if (matrixSearch) {
        matrixSearch.addEventListener('input', function () {
            const term = this.value.toLowerCase();
            syncMatrixCollapseState(term.trim() !== '');
            document.querySelectorAll('#candidateMatrixTable tbody tr').forEach(function (row) {
                const text = row.cells[0] ? row.cells[0].textContent.toLowerCase() : '';
                row.style.display = text.includes(term) ? '' : 'none';
            });
        });
    }
});
</script>
@endpush
