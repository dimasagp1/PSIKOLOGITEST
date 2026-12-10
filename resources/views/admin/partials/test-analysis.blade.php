@push('styles')
<style>
    .ka-grid-2 { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 14px; }
    .ka-charts-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 14px; }
    .ka-chart-box { position: relative; height: 250px; width: 100%; }
    .ka-eval-head {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 12px 14px;
        border-radius: 8px;
        border: 1px solid transparent;
        margin-bottom: 14px;
    }
    .ka-eval-title { margin: 0; font-size: 16px; font-weight: 700; display: flex; align-items: center; gap: 8px; }
    .ka-eval-score {
        padding: 4px 10px;
        border-radius: 6px;
        background: rgba(255, 255, 255, 0.85);
        font-size: 12px;
        font-weight: 700;
        color: #24211E;
        border: 1px solid rgba(36, 33, 30, 0.14);
    }
    .ka-eval-list { list-style: none; padding: 0; margin: 0; display: grid; gap: 8px; }
    .ka-eval-list li {
        display: flex;
        align-items: flex-start;
        gap: 8px;
        font-size: 13px;
        line-height: 1.5;
        color: #24211E;
    }
    .ka-eval-box {
        padding: 14px;
        border: 1px solid #E6E0D8;
        border-radius: 8px;
        background: #FBFAF8;
    }
    .ka-eval-box h3 {
        margin: 0 0 10px;
        font-size: 13px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .04em;
        color: #124F4B;
    }
    .ka-rec-box {
        margin-top: 12px;
        padding: 12px 14px;
        border-left: 3px solid #1F6F6B;
        border-radius: 0 8px 8px 0;
        background: #EAF4F2;
        color: #124F4B;
        font-size: 13px;
        line-height: 1.55;
    }
    .ka-status-pill {
        display: inline-block;
        margin-top: 8px;
        padding: 3px 8px;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 700;
        border: 1px solid transparent;
    }
    .ka-bar { height: 7px; border-radius: 99px; background: #E6E0D8; overflow: hidden; margin-top: 8px; }
    .ka-bar span {
        display: block;
        height: 100%;
        border-radius: 99px;
        transform-origin: left center;
        animation: scoringBarGrow .45s cubic-bezier(.22, 1, .36, 1) .08s both;
    }
    @media (prefers-reduced-motion: reduce) {
        .ka-bar span { animation: none !important; }
    }
    .ka-seg-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(175px, 1fr)); gap: 10px; }
    .ka-seg-card {
        padding: 12px 14px;
        border: 1px solid #E6E0D8;
        border-radius: 8px;
        background: #FBFAF8;
        text-align: center;
    }
    .ka-seg-label { font-size: 11px; font-weight: 700; letter-spacing: .04em; text-transform: uppercase; color: #57504A; }
    .ka-seg-score { font-size: 24px; font-weight: 700; color: #124F4B; margin: 4px 0 2px; line-height: 1.15; }
    .ka-seg-sub { font-size: 12px; color: #57504A; }
    @media (max-width: 600px) {
        .ka-grid-2, .ka-charts-grid { grid-template-columns: 1fr; }
        .ka-seg-grid { grid-template-columns: repeat(auto-fit, minmax(145px, 1fr)); }
        .ka-chart-box { height: 220px; }
    }
</style>
@endpush

@php
    $correctAnswers = (int) ($test->correct_answers ?? 0);
    $wrongAnswers = (int) ($test->wrong_answers ?? 0);
    $skippedAnswers = (int) ($test->skipped_answers ?? 0);

    $detailedAnalysis = $test->detailed_analysis ?? [];
    $isCol = ($detailedAnalysis['format'] ?? null) === 'columns' || $test->isColumnFormat();
    $colCount = $isCol ? max(1, (int) ($detailedAnalysis['column_count'] ?? $test->columnCount())) : 0;
    $colCorrects = $detailedAnalysis['column_corrects'] ?? [];
    $colAttempteds = $detailedAnalysis['column_attempteds'] ?? [];
    $sectionAnalysis = $detailedAnalysis['section_analysis'] ?? [
        'pangker_percentage' => 0,
        'janker_percentage' => 0,
        'tiangker_percentage' => 0
    ];

    $pangker = (int) ($detailedAnalysis['pangker'] ?? 0);
    $janker = (int) ($detailedAnalysis['janker'] ?? 0);
    $tiangker = (int) ($detailedAnalysis['tiangker'] ?? 0);
    $buckets10 = $detailedAnalysis['buckets_10'] ?? [$pangker, 0, 0, 0, $tiangker];

    $quarters = $detailedAnalysis['quarters'] ?? [
        ['range' => '1-12', 'score' => 0, 'total' => 12, 'color' => 'primary', 'label' => 'Adaptasi'],
        ['range' => '13-25', 'score' => 0, 'total' => 13, 'color' => 'info', 'label' => 'Stabilisasi'],
        ['range' => '26-38', 'score' => 0, 'total' => 13, 'color' => 'success', 'label' => 'Optimal'],
        ['range' => '39-50', 'score' => 0, 'total' => 12, 'color' => 'warning', 'label' => 'Ketahanan']
    ];

    $speedFactor = (float) ($detailedAnalysis['speed_factor'] ?? 0);
    $rhythmFactor = (float) ($detailedAnalysis['rhythm_factor'] ?? 0);
    $ausdeurFactor = (float) ($detailedAnalysis['ausdeur_factor'] ?? 0);
    $accuracyRate = (float) ($detailedAnalysis['accuracy_rate'] ?? 0);
    $consistencyRate = (float) ($detailedAnalysis['consistency_rate'] ?? 0);
    $stabilityRate = (float) ($detailedAnalysis['stability_rate'] ?? 0);
    $y50_minus_y0 = (int) ($detailedAnalysis['y50_minus_y0'] ?? 0);

    $analysisResults = $test->analysis_results ?? [];
    $hasAttempts = (bool) ($analysisResults['has_attempts'] ?? (($correctAnswers + $wrongAnswers) > 0));
    $performanceLevel = $analysisResults['performance_level'] ?? ($hasAttempts ? 'Tidak Terdeteksi' : 'Belum Ada Jawaban');
    $performanceScore = $analysisResults['performance_score'] ?? null;
    $evaluation = $analysisResults['evaluation'] ?? [];
    $fatigueIndex = (float) ($analysisResults['fatigue_index'] ?? 0);

    $levelTone = $levelTone ?? match ($performanceLevel) {
        'Sangat Baik' => ['bg' => '#DCFCE7', 'border' => '#86EFAC', 'text' => '#14532D', 'icon' => 'fa-award'],
        'Baik' => ['bg' => '#EAF4F2', 'border' => '#BFDCD7', 'text' => '#124F4B', 'icon' => 'fa-check-circle'],
        'Cukup' => ['bg' => '#FEF3C7', 'border' => '#FCD34D', 'text' => '#78350F', 'icon' => 'fa-adjust'],
        'Kurang' => ['bg' => '#FFEDD5', 'border' => '#FDBA74', 'text' => '#7C2D12', 'icon' => 'fa-exclamation-circle'],
        'Belum Ada Jawaban' => ['bg' => '#F3F4F6', 'border' => '#D1D5DB', 'text' => '#374151', 'icon' => 'fa-minus-circle'],
        default => ['bg' => '#FEE2E2', 'border' => '#FCA5A5', 'text' => '#7F1D1D', 'icon' => 'fa-exclamation-triangle'],
    };

    $statusTone = function (float $val, float $high, float $mid) use ($hasAttempts) {
        if (!$hasAttempts) {
            return ['bar' => '#9CA3AF', 'bg' => '#F3F4F6', 'border' => '#D1D5DB', 'text' => '#374151'];
        }
        if ($val >= $high) {
            return ['bar' => '#1F6F6B', 'bg' => '#EAF4F2', 'border' => '#BFDCD7', 'text' => '#124F4B'];
        }
        if ($val >= $mid) {
            return ['bar' => '#D97706', 'bg' => '#FEF3C7', 'border' => '#FCD34D', 'text' => '#78350F'];
        }
        return ['bar' => '#C2410C', 'bg' => '#FFEDD5', 'border' => '#FDBA74', 'text' => '#7C2D12'];
    };

    $speedTone = $isCol
        ? $statusTone($speedFactor, 48, 28)
        : $statusTone($speedFactor, 20, 12);
    $accTone = $statusTone($accuracyRate, 80, 65);
    $rhythmTone = $statusTone($rhythmFactor, 80, 60);
    $consTone = $statusTone($consistencyRate, 80, 60);
    $stabTone = $statusTone($stabilityRate, 80, 60);
    $ausTone = $statusTone($ausdeurFactor, 80, 60);
@endphp

<!-- Ringkasan Evaluasi (Summary-First) -->
<section class="scoring-shell" aria-label="Ringkasan evaluasi Kraepelin">
    <div class="ka-eval-head" style="background: {{ $levelTone['bg'] }}; border-color: {{ $levelTone['border'] }}; color: {{ $levelTone['text'] }};">
        <h2 class="ka-eval-title">
            <i class="fas {{ $levelTone['icon'] }}" aria-hidden="true"></i>
            <span>Ringkasan Evaluasi &mdash; {{ $performanceLevel }}</span>
        </h2>
        @if($hasAttempts && $performanceScore !== null)
            <span class="ka-eval-score">Skor Komposit: {{ number_format((float) $performanceScore, 1, ',', '.') }}/100</span>
        @endif
    </div>

    @if(!$hasAttempts)
        <p class="scoring-note" style="margin-top: 0; color: #24211E;">
            <i class="fas fa-info-circle mr-1" aria-hidden="true"></i>
            {{ $evaluation['recommendation'] ?? 'Peserta belum menjawab satu soal pun pada tes ini (0 dikerjakan, ' . $skippedAnswers . ' dilewati) sehingga performa kerja belum dapat disimpulkan.' }}
        </p>
    @else
        <div class="ka-grid-2">
            <div class="ka-eval-box">
                <h3><i class="fas fa-check-circle mr-1" aria-hidden="true"></i> Kelebihan</h3>
                <ul class="ka-eval-list">
                    @foreach($evaluation['strengths'] ?? [] as $item)
                        <li>
                            <i class="fas fa-check" style="color: #1F6F6B; margin-top: 3px;" aria-hidden="true"></i>
                            <span>{{ $item }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
            <div class="ka-eval-box">
                <h3><i class="fas fa-flag mr-1" aria-hidden="true"></i> Area Perbaikan</h3>
                <ul class="ka-eval-list">
                    @foreach($evaluation['improvements'] ?? [] as $item)
                        <li>
                            <i class="fas fa-arrow-circle-right" style="color: #B45309; margin-top: 3px;" aria-hidden="true"></i>
                            <span>{{ $item }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>

        <div class="ka-rec-box">
            <strong>Rekomendasi HR:</strong> {{ $evaluation['recommendation'] ?? '-' }}
        </div>
    @endif
</section>

<!-- Faktor & Metrik Kinerja (Terkonsolidasi Tanpa Duplikasi) -->
<section class="scoring-shell" aria-label="Faktor dan metrik kinerja Kraepelin">
    <div class="scoring-head" style="margin-bottom: 12px;">
        <div>
            <h2 class="scoring-title" style="font-size: 17px;">Faktor &amp; Metrik Kinerja</h2>
            <p class="scoring-subtitle">Ringkasan kecepatan, ketelitian, irama waktu respons, konsistensi, stabilitas, dan daya tahan.</p>
        </div>
    </div>

    <div class="scoring-grid">
        <div class="scoring-card">
            <h4>Kecepatan (Speed)</h4>
            <div class="scoring-value">{{ number_format($speedFactor, 1, ',', '.') }} <span style="font-size: 12px; font-weight: 600; color: #57504A;">soal/mnt</span></div>
            <div class="ka-bar"><span style="width: {{ $hasAttempts ? min(100, ($speedFactor / ($isCol ? 64 : 25)) * 100) : 0 }}%; background: {{ $speedTone['bar'] }};"></span></div>
            <span class="ka-status-pill" style="background: {{ $speedTone['bg'] }}; border-color: {{ $speedTone['border'] }}; color: {{ $speedTone['text'] }};">
                @if(!$hasAttempts) Belum ada data
                @elseif($isCol)
                    @if($speedFactor >= 48) Sangat Cepat
                    @elseif($speedFactor >= 32) Memadai
                    @elseif($speedFactor >= 20) Sedang
                    @else Lambat
                    @endif
                @else
                    @if($speedFactor >= 22) Sangat Cepat
                    @elseif($speedFactor >= 15) Memadai
                    @elseif($speedFactor >= 10) Sedang
                    @else Lambat
                    @endif
                @endif
            </span>
            <p class="scoring-caption" style="color: #57504A;">Jumlah soal dikerjakan per menit.</p>
        </div>

        <div class="scoring-card">
            <h4>Akurasi Ketelitian</h4>
            <div class="scoring-value">{{ number_format($accuracyRate, 1, ',', '.') }}%</div>
            <div class="ka-bar"><span style="width: {{ min(100, max(0, $accuracyRate)) }}%; background: {{ $accTone['bar'] }};"></span></div>
            <span class="ka-status-pill" style="background: {{ $accTone['bg'] }}; border-color: {{ $accTone['border'] }}; color: {{ $accTone['text'] }};">
                @if(!$hasAttempts) Belum ada data
                @elseif($accuracyRate >= 85) Sangat Teliti
                @elseif($accuracyRate >= 75) Teliti
                @elseif($accuracyRate >= 60) Cukup
                @else Perlu Ditingkatkan
                @endif
            </span>
            <p class="scoring-caption" style="color: #57504A;">Rasio jawaban benar dari yang dikerjakan.</p>
        </div>

        <div class="scoring-card">
            <h4>Irama (Rhythm)</h4>
            <div class="scoring-value">{{ number_format($rhythmFactor, 1, ',', '.') }}%</div>
            <div class="ka-bar"><span style="width: {{ min(100, max(0, $rhythmFactor)) }}%; background: {{ $rhythmTone['bar'] }};"></span></div>
            <span class="ka-status-pill" style="background: {{ $rhythmTone['bg'] }}; border-color: {{ $rhythmTone['border'] }}; color: {{ $rhythmTone['text'] }};">
                @if(!$hasAttempts) Belum ada data
                @elseif($rhythmFactor >= 80) Sangat Stabil
                @elseif($rhythmFactor >= 60) Cukup Stabil
                @else Fluktuatif
                @endif
            </span>
            <p class="scoring-caption" style="color: #57504A;">Keseragaman waktu respons antar soal.</p>
        </div>

        <div class="scoring-card">
            <h4>Konsistensi Grup</h4>
            <div class="scoring-value">{{ number_format($consistencyRate, 1, ',', '.') }}%</div>
            <div class="ka-bar"><span style="width: {{ min(100, max(0, $consistencyRate)) }}%; background: {{ $consTone['bar'] }};"></span></div>
            <span class="ka-status-pill" style="background: {{ $consTone['bg'] }}; border-color: {{ $consTone['border'] }}; color: {{ $consTone['text'] }};">
                @if(!$hasAttempts) Belum ada data
                @elseif($consistencyRate >= 80) Konsisten
                @elseif($consistencyRate >= 60) Cukup
                @else Fluktuatif
                @endif
            </span>
            <p class="scoring-caption" style="color: #57504A;">Keseragaman skor per 5 soal berturut-turut.</p>
        </div>

        <div class="scoring-card">
            <h4>Stabilitas Kuartal</h4>
            <div class="scoring-value">{{ number_format($stabilityRate, 1, ',', '.') }}%</div>
            <div class="ka-bar"><span style="width: {{ min(100, max(0, $stabilityRate)) }}%; background: {{ $stabTone['bar'] }};"></span></div>
            <span class="ka-status-pill" style="background: {{ $stabTone['bg'] }}; border-color: {{ $stabTone['border'] }}; color: {{ $stabTone['text'] }};">
                @if(!$hasAttempts) Belum ada data
                @elseif($stabilityRate >= 80) Sangat Stabil
                @elseif($stabilityRate >= 60) Stabil
                @else Kurang Stabil
                @endif
            </span>
            <p class="scoring-caption" style="color: #57504A;">Selisih kuartal terbaik vs terendah.</p>
        </div>

        <div class="scoring-card">
            <h4>Daya Tahan (Ausdeur)</h4>
            <div class="scoring-value">{{ number_format($ausdeurFactor, 1, ',', '.') }}%</div>
            <div class="ka-bar"><span style="width: {{ min(100, max(0, $ausdeurFactor)) }}%; background: {{ $ausTone['bar'] }};"></span></div>
            <span class="ka-status-pill" style="background: {{ $ausTone['bg'] }}; border-color: {{ $ausTone['border'] }}; color: {{ $ausTone['text'] }};">
                @if(!$hasAttempts) Belum ada data
                @elseif($ausdeurFactor >= 85) Tahan Lama
                @elseif($ausdeurFactor >= 65) Cukup Tahan
                @else Menurun di Akhir
                @endif
            </span>
            <p class="scoring-caption" style="color: #57504A;">
                Paruh akhir vs awal &middot; Kelelahan {{ number_format($fatigueIndex, 1, ',', '.') }}%
            </p>
        </div>
    </div>
</section>

<!-- Grafik Visual Performa -->
<section class="scoring-shell" aria-label="Grafik performa Kraepelin">
    <div class="scoring-head" style="margin-bottom: 12px;">
        <div>
            <h2 class="scoring-title" style="font-size: 17px;">Grafik Analisis Jawaban &amp; Tren</h2>
            <p class="scoring-subtitle">Distribusi hasil, capaian per bagian tes, dan grafik tren aktual tiap 10 soal.</p>
        </div>
    </div>

    <div class="ka-charts-grid">
        <div class="scoring-card" style="background: #FFFFFF;">
            <h4 style="margin-bottom: 10px;">Distribusi Jawaban</h4>
            <div class="ka-chart-box">
                <canvas id="answerDistributionChart"></canvas>
            </div>
        </div>
        <div class="scoring-card" style="background: #FFFFFF;">
            <h4 style="margin-bottom: 10px;">Performa per Segmen</h4>
            <div class="ka-chart-box">
                <canvas id="sectionPerformanceChart"></canvas>
            </div>
        </div>
        <div class="scoring-card" style="background: #FFFFFF;">
            <h4 style="margin-bottom: 10px;">{{ $isCol ? "Kurva Kerja per Kolom (K1–K{$colCount})" : 'Tren Performa (Per 10 Soal)' }}</h4>
            <div class="ka-chart-box">
                <canvas id="performanceTrendChart"></canvas>
            </div>
        </div>
    </div>

    <div class="scoring-section">
        <h3>{{ $isCol ? 'Rincian Segmen Kolom (Awal, Inti, Akhir)' : 'Rincian Segmen Soal (Awal, Inti, Akhir)' }}</h3>
        <div class="ka-seg-grid">
            <div class="ka-seg-card">
                <div class="ka-seg-label">{{ $isCol ? 'Bagian Awal (K1–10)' : 'Bagian Awal (1–10)' }}</div>
                <div class="ka-seg-score">{{ $pangker }}<span style="font-size: 13px; color: #57504A;">{{ $isCol ? ' benar' : '/10' }}</span></div>
                <div class="ka-bar"><span style="width: {{ min(100, max(0, $sectionAnalysis['pangker_percentage'] ?? 0)) }}%; background: #1F6F6B;"></span></div>
                <div class="ka-seg-sub mt-2">{{ $sectionAnalysis['pangker_percentage'] ?? 0 }}% &middot; Adaptasi awal</div>
            </div>
            <div class="ka-seg-card">
                <div class="ka-seg-label">{{ $isCol ? 'Bagian Inti (K11–30)' : 'Bagian Inti (11–40)' }}</div>
                <div class="ka-seg-score">{{ $janker }}<span style="font-size: 13px; color: #57504A;">{{ $isCol ? ' benar' : '/30' }}</span></div>
                <div class="ka-bar"><span style="width: {{ min(100, max(0, $sectionAnalysis['janker_percentage'] ?? 0)) }}%; background: #0F766E;"></span></div>
                <div class="ka-seg-sub mt-2">{{ $sectionAnalysis['janker_percentage'] ?? 0 }}% &middot; Stabilisasi inti</div>
            </div>
            <div class="ka-seg-card">
                <div class="ka-seg-label">{{ $isCol ? 'Bagian Akhir (K31–40)' : 'Bagian Akhir (41–50)' }}</div>
                <div class="ka-seg-score">{{ $tiangker }}<span style="font-size: 13px; color: #57504A;">{{ $isCol ? ' benar' : '/10' }}</span></div>
                <div class="ka-bar"><span style="width: {{ min(100, max(0, $sectionAnalysis['tiangker_percentage'] ?? 0)) }}%; background: #B45309;"></span></div>
                <div class="ka-seg-sub mt-2">{{ $sectionAnalysis['tiangker_percentage'] ?? 0 }}% &middot; Ketahanan akhir</div>
            </div>
            <div class="ka-seg-card">
                <div class="ka-seg-label">{{ $isCol ? "Selisih Kolom K{$colCount} vs K1" : 'Selisih Soal 50 vs 1' }}</div>
                <div class="ka-seg-score" style="color: {{ $y50_minus_y0 >= 0 ? '#14532D' : '#9A3412' }};">
                    {{ $y50_minus_y0 >= 0 ? '+' : '' }}{{ $y50_minus_y0 }}
                </div>
                <span class="ka-status-pill" style="background: {{ $y50_minus_y0 > 0 ? '#DCFCE7' : ($y50_minus_y0 < 0 ? '#FFEDD5' : '#F3F4F6') }}; color: {{ $y50_minus_y0 > 0 ? '#14532D' : ($y50_minus_y0 < 0 ? '#7C2D12' : '#374151') }};">
                    @if($y50_minus_y0 > 0) Meningkat
                    @elseif($y50_minus_y0 < 0) Menurun
                    @else Stabil
                    @endif
                </span>
                <div class="ka-seg-sub mt-2">{{ $isCol ? "K{$colCount} − K1" : 'Y(50) − Y(0)' }}</div>
            </div>
        </div>
    </div>

    <div class="scoring-section">
        <h3>Analisis per Kuartal</h3>
        <div class="ka-seg-grid">
            @foreach($quarters as $quarter)
                @php
                    $qTarget = max(1, (int) ($quarter['target'] ?? $quarter['total'] ?? 1));
                    $qScore = (int) ($quarter['score'] ?? 0);
                    $qPct = round(min(100, ($qScore / $qTarget) * 100), 1);
                    $qTone = $statusTone($qPct, 80, 55);
                @endphp
                <div class="ka-seg-card">
                    <div class="ka-seg-label">Kuartal {{ $quarter['range'] }}</div>
                    <div class="ka-seg-sub">{{ $quarter['label'] }}</div>
                    <div class="ka-seg-score">{{ $qScore }}<span style="font-size: 13px; color: #57504A;">/{{ $qTarget }}</span></div>
                    <div class="ka-bar"><span style="width: {{ min(100, max(0, $qPct)) }}%; background: {{ $qTone['bar'] }};"></span></div>
                    <span class="ka-status-pill" style="background: {{ $qTone['bg'] }}; border-color: {{ $qTone['border'] }}; color: {{ $qTone['text'] }};">
                        @if(!$hasAttempts) Belum ada data ({{ $qPct }}%)
                        @elseif($qPct >= 80) Sangat Baik ({{ $qPct }}%)
                        @elseif($qPct >= 60) Baik ({{ $qPct }}%)
                        @elseif($qPct >= 40) Cukup ({{ $qPct }}%)
                        @else Perlu Perhatian ({{ $qPct }}%)
                        @endif
                    </span>
                </div>
            @endforeach
        </div>
    </div>
</section>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const answerData = {
    correct: {{ $correctAnswers }},
    wrong: {{ $wrongAnswers }},
    skipped: {{ $skippedAnswers }}
};

const sectionData = {
    pangker: {{ $pangker }},
    janker: {{ $janker }},
    tiangker: {{ $tiangker }}
};

document.addEventListener('DOMContentLoaded', function() {
    const ctx1 = document.getElementById('answerDistributionChart').getContext('2d');
    new Chart(ctx1, {
        type: 'doughnut',
        data: {
            labels: ['Benar ({{ $correctAnswers }})', 'Salah ({{ $wrongAnswers }})', 'Dilewati ({{ $skippedAnswers }})'],
            datasets: [{
                data: [answerData.correct, answerData.wrong, answerData.skipped],
                backgroundColor: ['#1F6F6B', '#C2410C', '#D97706'],
                borderWidth: 2,
                borderColor: '#FFFFFF'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: { padding: 14, usePointStyle: true, font: { size: 11 } }
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            const value = context.raw || 0;
                            const total = answerData.correct + answerData.wrong + answerData.skipped;
                            const percentage = total > 0 ? ((value / total) * 100).toFixed(1) : '0.0';
                            return `${context.label}: ${value} soal (${percentage}%)`;
                        }
                    }
                }
            },
            cutout: '62%'
        }
    });

    const isColFormat = @json($isCol);
    const ctx2 = document.getElementById('sectionPerformanceChart').getContext('2d');
    new Chart(ctx2, {
        type: 'bar',
        data: {
            labels: isColFormat
                ? [['Awal', '(K1–10)'], ['Inti', '(K11–30)'], ['Akhir', '(K31–40)']]
                : [['Awal', '(1-10)'], ['Inti', '(11-40)'], ['Akhir', '(41-50)']],
            datasets: [{
                label: 'Jawaban Benar',
                data: [sectionData.pangker, sectionData.janker, sectionData.tiangker],
                backgroundColor: ['#1F6F6B', '#0F766E', '#D97706'],
                borderRadius: 5
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    suggestedMax: isColFormat ? undefined : 30,
                    title: { display: true, text: 'Jumlah Benar' },
                    grid: { color: 'rgba(36,33,30,0.08)' }
                },
                x: { grid: { display: false } }
            },
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            if (isColFormat) {
                                return `Benar: ${context.raw} soal`;
                            }
                            const maxScore = context.dataIndex === 1 ? 30 : 10;
                            const percentage = ((context.raw / maxScore) * 100).toFixed(1);
                            return `Benar: ${context.raw}/${maxScore} (${percentage}%)`;
                        }
                    }
                }
            }
        }
    });

    const ctx3 = document.getElementById('performanceTrendChart').getContext('2d');
    const colCorrects = @json(array_values($colCorrects));
    const colAttempteds = @json(array_values($colAttempteds));
    const colLabels = colCorrects.map((_, i) => 'K' + (i + 1));

    new Chart(ctx3, {
        type: 'line',
        data: isColFormat
            ? {
                labels: colLabels,
                datasets: [
                    {
                        label: 'Dikerjakan',
                        data: colAttempteds,
                        borderColor: '#94A3B8',
                        borderDash: [4, 3],
                        borderWidth: 1.5,
                        fill: false,
                        tension: 0.25,
                        pointRadius: 2
                    },
                    {
                        label: 'Jawaban Benar',
                        data: colCorrects,
                        borderColor: '#1F6F6B',
                        backgroundColor: 'rgba(31, 111, 107, 0.14)',
                        borderWidth: 2.2,
                        fill: true,
                        tension: 0.25,
                        pointBackgroundColor: '#1F6F6B',
                        pointBorderColor: '#FFFFFF',
                        pointBorderWidth: 1.5,
                        pointRadius: 3.5,
                        pointHoverRadius: 6
                    }
                ]
            }
            : {
                labels: ['1-10', '11-20', '21-30', '31-40', '41-50'],
                datasets: [{
                    label: 'Benar per 10 Soal',
                    data: @json(array_values($buckets10)),
                    borderColor: '#1F6F6B',
                    backgroundColor: 'rgba(31, 111, 107, 0.12)',
                    borderWidth: 2.5,
                    fill: true,
                    tension: 0.32,
                    pointBackgroundColor: '#1F6F6B',
                    pointBorderColor: '#FFFFFF',
                    pointBorderWidth: 2,
                    pointRadius: 5,
                    pointHoverRadius: 7
                }]
            },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    suggestedMax: isColFormat ? {{ (int) ($detailedAnalysis['pairs_per_column'] ?? 59) }} : 10,
                    ticks: { stepSize: isColFormat ? {{ ((int) ($detailedAnalysis['pairs_per_column'] ?? 59)) > 30 ? 10 : 4 }} : 2 },
                    title: { display: true, text: isColFormat ? 'Capaian per Kolom' : 'Jawaban Benar' },
                    grid: { color: 'rgba(36,33,30,0.08)' }
                },
                x: { grid: { color: 'rgba(36,33,30,0.05)' } }
            },
            plugins: {
                legend: { display: isColFormat, position: 'bottom', labels: { boxWidth: 10, font: { size: 11 } } },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            if (isColFormat) {
                                return `${context.dataset.label} (${context.label}): ${context.raw} soal`;
                            }
                            return `Soal ${context.label}: ${context.raw}/10 benar`;
                        }
                    }
                }
            }
        }
    });
});
</script>
@endpush
