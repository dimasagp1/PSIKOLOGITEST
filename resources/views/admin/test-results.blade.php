@extends('layouts.app')

@section('title', 'Hasil Tes')

@section('content')
<div class="container-fluid">
    <div class="alert alert-warning">
        <strong>{{ config('scoring.disclaimer') }}</strong>
        Skor dan interpretasi pada halaman ini belum divalidasi.
        Versi norma: {{ config('scoring.version') }} &middot; {{ config('scoring.norm_group') }}.
    </div>

    <div class="mb-3">
        <a href="#hasil-psikologis" class="btn btn-info btn-sm mr-2 mb-2">
            <i class="fas fa-clipboard-check"></i> Hasil DISC / PAPI / MSDT
            <span class="badge badge-light ml-1">{{ $otherResults->count() }}</span>
        </a>
        <a href="#hasil-kraepelin" class="btn btn-primary btn-sm mb-2">
            <i class="fas fa-calculator"></i> Hasil Kraepelin
            <span class="badge badge-light ml-1">{{ $results->total() }}</span>
        </a>
    </div>

    <div class="card" id="hasil-psikologis">
        <div class="card-header">
            <h3 class="card-title">
                Hasil Tes Psikologis
                <span class="badge badge-info ml-1">{{ $otherResults->count() }}</span>
            </h3>
        </div>
        <div class="card-body">
            @if($otherResults->isEmpty())
                <p class="text-muted mb-0">Belum ada hasil DISC, PAPI Kostick, atau MSDT yang selesai.</p>
            @else
                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>Jenis Tes</th>
                                <th>Status Validasi</th>
                                <th>Tanggal Selesai</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($otherResults as $result)
                                <tr>
                                    <td>{{ $result->user->name }}</td>
                                    <td>{{ $result->user->email }}</td>
                                    <td>{{ config('tests.' . $result->test_type . '.label', $result->test_type) }}</td>
                                    <td>
                                        @if($result->validation_status === 'unvalidated')
                                            <span class="badge badge-warning">Belum divalidasi</span>
                                        @else
                                            <span class="badge badge-success">{{ $result->validation_status }}</span>
                                        @endif
                                    </td>
                                    <td>{{ $result->completed_at?->format('d/m/Y H:i') ?? '-' }}</td>
                                    <td>
                                        <a href="{{ route('admin.psychological-results.show', $result) }}" class="btn btn-sm btn-info">
                                            <i class="fas fa-eye"></i> Detail
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

    <div class="card mt-4" id="hasil-kraepelin">
        <div class="card-header">
            <h3 class="card-title">
                Hasil Tes Kraepelin
                <span class="badge badge-primary ml-1">{{ $results->total() }}</span>
            </h3>
            <div class="card-tools">
                <a href="{{ route('admin.export-results') }}" class="btn btn-success">
                    <i class="fas fa-download"></i> Export CSV
                </a>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Tanggal Tes</th>
                            <th>Skor Total</th>
                            <th>Jawaban Benar</th>
                            <th>Jawaban Salah</th>
                            <th>Soal Dilewati</th>
                            <th>Waktu (detik)</th>
                            <th>Akurasi</th>
                            <th>Kecepatan</th>
                            <th>Performa</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($results as $result)
                        <tr>
                            <td>{{ $result->user->name }}</td>
                            <td>{{ $result->user->email }}</td>
                            <td>{{ $result->created_at->format('d/m/Y H:i') }}</td>
                            <td><span class="badge badge-primary">{{ $result->total_score }}</span></td>
                            <td><span class="badge badge-success">{{ $result->correct_answers }}</span></td>
                            <td><span class="badge badge-danger">{{ $result->wrong_answers }}</span></td>
                            <td><span class="badge badge-warning">{{ $result->skipped_answers ?? 0 }}</span></td>
                            <td>{{ $result->completion_time }}</td>
                            <td>
                                <span class="badge badge-{{ ($result->analysis_results['accuracy'] ?? 0) >= 80 ? 'success' : (($result->analysis_results['accuracy'] ?? 0) >= 60 ? 'warning' : 'danger') }}">
                                    {{ $result->analysis_results['accuracy'] ?? 0 }}%
                                </span>
                            </td>
                            <td>
                                <span class="badge badge-info">
                                    {{ $result->analysis_results['speed'] ?? 0 }}/mnt
                                </span>
                            </td>
                            <td>
                                @php
                                    $performanceLevel = $result->analysis_results['performance_level'] ?? 'Tidak Ada';
                                    $badgeColor = 'secondary';
                                    if ($performanceLevel == 'Sangat Baik') $badgeColor = 'success';
                                    elseif ($performanceLevel == 'Baik') $badgeColor = 'primary';
                                    elseif ($performanceLevel == 'Cukup') $badgeColor = 'warning';
                                    elseif ($performanceLevel == 'Perlu Perbaikan') $badgeColor = 'danger';
                                @endphp
                                <span class="badge badge-{{ $badgeColor }}">
                                    {{ $performanceLevel }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('admin.results.show', $result) }}" class="btn btn-sm btn-info">
                                    <i class="fas fa-eye"></i> Detail
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <div class="d-flex justify-content-center mt-3">
                {{ $results->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
