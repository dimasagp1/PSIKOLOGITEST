@extends('layouts.app')

@section('title', 'Hasil Tes Kraepelin - ' . $test->user->name)

@section('content')
@include('admin.partials.scoring-styles')

@php
    $analysisResults = $test->analysis_results ?? [];
    $isColumnFormat = $test->isColumnFormat();
    $colCount = $test->columnCount();
    $activeCols = (int) ($analysisResults['active_columns'] ?? 0);
    $correctAnswers = (int) ($test->correct_answers ?? 0);
    $wrongAnswers = (int) ($test->wrong_answers ?? 0);
    $skippedAnswers = (int) ($test->skipped_answers ?? 0);
    $attemptedAnswers = $correctAnswers + $wrongAnswers;
    $totalQuestions = $isColumnFormat ? max(1, $attemptedAnswers + $skippedAnswers) : $test->totalQuestionsCount();
    $hasAttempts = (bool) ($analysisResults['has_attempts'] ?? (($correctAnswers + $wrongAnswers) > 0));
    $performanceLevel = $analysisResults['performance_level'] ?? ($hasAttempts ? 'Tidak Terdeteksi' : 'Belum Ada Jawaban');
    $performanceScore = $analysisResults['performance_score'] ?? null;

    $levelTone = match ($performanceLevel) {
        'Sangat Baik' => ['bg' => '#DCFCE7', 'border' => '#86EFAC', 'text' => '#14532D', 'icon' => 'fa-award'],
        'Baik' => ['bg' => '#EAF4F2', 'border' => '#BFDCD7', 'text' => '#124F4B', 'icon' => 'fa-check-circle'],
        'Cukup' => ['bg' => '#FEF3C7', 'border' => '#FCD34D', 'text' => '#78350F', 'icon' => 'fa-adjust'],
        'Kurang' => ['bg' => '#FFEDD5', 'border' => '#FDBA74', 'text' => '#7C2D12', 'icon' => 'fa-exclamation-circle'],
        'Belum Ada Jawaban' => ['bg' => '#F3F4F6', 'border' => '#D1D5DB', 'text' => '#374151', 'icon' => 'fa-minus-circle'],
        default => ['bg' => '#FEE2E2', 'border' => '#FCA5A5', 'text' => '#7F1D1D', 'icon' => 'fa-exclamation-triangle'],
    };

    $durationSeconds = max(0, (int) ($test->completion_time ?? 0));
    $durationText = floor($durationSeconds / 60) . 'm ' . ($durationSeconds % 60) . 's';
@endphp

<style>
    .kr-page-stack { display: grid; gap: 16px; }
    .kr-kicker { margin: 0 0 4px; color: #57504A; font-size: 11px; font-weight: 600; letter-spacing: .08em; text-transform: uppercase; }
    .kr-top-actions { display: flex; flex-wrap: wrap; gap: 8px; align-items: center; }
    .kr-top-actions .scoring-action { margin-top: 0; }
    .scoring-action:focus-visible,
    .kr-btn-primary:focus-visible,
    .kr-textarea:focus-visible {
        outline: 2px solid #124F4B;
        outline-offset: 2px;
    }
    .kr-level-pill {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 6px 12px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        border: 1px solid transparent;
    }
    .kr-kpi-strip {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        gap: 10px;
        margin-top: 14px;
        padding-top: 14px;
        border-top: 1px solid #E6E0D8;
    }
    .kr-kpi-item {
        padding: 10px 12px;
        border: 1px solid #E6E0D8;
        border-radius: 8px;
        background: #FBFAF8;
    }
    .kr-kpi-label { font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: .04em; color: #57504A; }
    .kr-kpi-val { margin-top: 4px; font-size: 20px; font-weight: 700; color: #24211E; line-height: 1.2; }
    .kr-kpi-sub { margin-top: 2px; font-size: 12px; color: #57504A; }
    .kr-textarea {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid #D5CEC4;
        border-radius: 8px;
        background: #FFFFFF;
        color: #24211E;
        font-size: 14px;
        line-height: 1.5;
    }
    .kr-btn-primary {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        min-height: 44px;
        padding: 0 18px;
        border: 1px solid #1F6F6B;
        border-radius: 8px;
        background: #1F6F6B;
        color: #FFFFFF;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
    }
    .kr-btn-primary:hover { background: #124F4B; border-color: #124F4B; }
</style>

<div class="container-fluid scoring-page-stack">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-0" role="alert">
            <i class="fas fa-check-circle mr-1"></i> {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Tutup">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show mb-0" role="alert">
            <i class="fas fa-exclamation-circle mr-1"></i> {{ session('error') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Tutup">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <!-- Header & Ringkasan Inti -->
    <section class="scoring-shell" aria-label="Ringkasan hasil Kraepelin kandidat">
        <div class="scoring-head" style="margin-bottom: 12px;">
            <div>
                <p class="kr-kicker">PSIKOLOGITEST &middot; Detail Hasil Tes Kraepelin</p>
                <h1 class="scoring-title">{{ $test->user->name }}</h1>
                <p class="scoring-subtitle">
                    {{ $test->user->email }} &middot; Dikerjakan {{ $test->created_at?->format('d M Y, H:i') ?? '-' }}
                </p>
            </div>
            <div class="kr-top-actions">
                <a href="{{ route('admin.test-results') }}" class="scoring-action">
                    &larr; Hasil Tes
                </a>
                <a href="{{ route('admin.users.results', $test->user) }}" class="scoring-action">
                    <i class="fas fa-id-card mr-1"></i> Rekap Kandidat
                </a>
                <a href="{{ route('admin.results.download', $test) }}" class="scoring-action primary">
                    <i class="fas fa-download mr-1"></i> Download PDF
                </a>
            </div>
        </div>

        <div class="d-flex flex-wrap align-items-center justify-content-between" style="gap: 10px;">
            <span class="kr-level-pill" style="background: {{ $levelTone['bg'] }}; border-color: {{ $levelTone['border'] }}; color: {{ $levelTone['text'] }};">
                <i class="fas {{ $levelTone['icon'] }}" aria-hidden="true"></i>
                <span>Tingkat Performa: {{ $performanceLevel }}</span>
            </span>

            @if($hasAttempts && $performanceScore !== null)
                <span class="scoring-chip" style="font-size: 13px; padding: 6px 12px;">
                    <b>Skor Komposit</b> {{ number_format((float) $performanceScore, 1, ',', '.') }} / 100
                </span>
            @endif
        </div>

        <div class="kr-kpi-strip">
            <div class="kr-kpi-item">
                <div class="kr-kpi-label">Jawaban Benar</div>
                <div class="kr-kpi-val" style="color: #14532D;">{{ $correctAnswers }}<span style="font-size: 13px; font-weight: 600; color: #57504A;">{{ $isColumnFormat ? ' benar' : ' / ' . $totalQuestions }}</span></div>
                <div class="kr-kpi-sub">{{ $isColumnFormat ? "{$activeCols}/{$colCount} kolom aktif" : number_format(($correctAnswers / $totalQuestions) * 100, 1, ',', '.') . '% dari total soal' }}</div>
            </div>
            <div class="kr-kpi-item">
                <div class="kr-kpi-label">Jawaban Salah</div>
                <div class="kr-kpi-val" style="color: #9A3412;">{{ $wrongAnswers }}</div>
                <div class="kr-kpi-sub">{{ $attemptedAnswers > 0 ? number_format(($wrongAnswers / $attemptedAnswers) * 100, 1, ',', '.') . '% dari yg dikerjakan' : '0% dari yg dikerjakan' }}</div>
            </div>
            <div class="kr-kpi-item">
                <div class="kr-kpi-label">{{ $isColumnFormat ? 'Terlewat di Kolom' : 'Soal Dilewati' }}</div>
                <div class="kr-kpi-val" style="color: #78350F;">{{ $skippedAnswers }}</div>
                <div class="kr-kpi-sub">{{ $isColumnFormat ? 'Kosong di antara jawaban' : number_format(($skippedAnswers / $totalQuestions) * 100, 1, ',', '.') . '% belum/tidak dijawab' }}</div>
            </div>
            <div class="kr-kpi-item">
                <div class="kr-kpi-label">Waktu Pengerjaan</div>
                <div class="kr-kpi-val">{{ $durationText }}</div>
                <div class="kr-kpi-sub">{{ $durationSeconds }} detik total</div>
            </div>
        </div>
    </section>

    <!-- Analisis & Evaluasi -->
    @include('admin.partials.test-analysis', ['test' => $test, 'levelTone' => $levelTone])

    <!-- Skoring 4 Komponen Kraepelin (Panker, Tianker, Janker, Hanker) & Deret Lajur -->
    @include('admin.partials.kraeplin-scoring', ['test' => $test, 'scoring' => $scoring, 'hideHeader' => true])

    <!-- Catatan HR / Admin -->
    <section class="scoring-shell" aria-label="Catatan untuk peserta">
        <div class="scoring-head" style="margin-bottom: 10px;">
            <div>
                <h2 class="scoring-title" style="font-size: 17px;">Catatan untuk Peserta</h2>
                <p class="scoring-subtitle">Simpan catatan evaluasi internal HR/psikolog untuk {{ $test->user->name }}.</p>
            </div>
        </div>
        <form action="{{ route('admin.update-notes', $test->user) }}" method="POST">
            @csrf
            <div class="form-group mb-3">
                <label for="admin_notes" class="sr-only">Catatan untuk Peserta</label>
                <textarea id="admin_notes" name="admin_notes" class="kr-textarea" rows="4"
                    placeholder="Tuliskan catatan wawancara lanjutan, observasi, atau rekomendasi penempatan...">{{ $test->user->admin_notes }}</textarea>
            </div>
            <button type="submit" class="kr-btn-primary">
                <i class="fas fa-save" aria-hidden="true"></i> Simpan Catatan
            </button>
        </form>
    </section>
</div>
@endsection
