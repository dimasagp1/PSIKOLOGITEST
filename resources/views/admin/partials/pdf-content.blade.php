@extends('layouts.pdf')

@section('title', 'Laporan Tes Kraepelin - ' . $test->user->name)

@section('content')
    @php
        $detailedAnalysis = $test->detailed_analysis ?? [];
        $isColumnFormat = $test->isColumnFormat();
        $totalCapacity = $isColumnFormat ? max(1, (int) $test->totalQuestionsCount()) : 50;
        $columnCount = $isColumnFormat ? max(1, (int) $test->columnCount()) : 1;
        $pairsPerColumn = $isColumnFormat ? (int) (($test->test_data['pairs_per_column'] ?? 59)) : 50;
        $secondsPerCol = $isColumnFormat ? max(1, (int) ($test->test_data['seconds_per_column'] ?? 30)) : 15;
        $targetPerCol = $isColumnFormat ? round((64.0 / 60.0) * $secondsPerCol, 1) : 1.0;
        $pangkerCap = $isColumnFormat ? (int) round(10 * $targetPerCol) : 10;
        $jankerCap = $isColumnFormat ? (int) round(max(1, $columnCount - 20) * $targetPerCol) : 30;
        $tiangkerCap = $isColumnFormat ? (int) round(10 * $targetPerCol) : 10;
        $colCorrects = array_values($detailedAnalysis['column_corrects'] ?? []);
        $colAttempteds = array_values($detailedAnalysis['column_attempteds'] ?? []);
        $buckets10 = array_values($detailedAnalysis['buckets_10'] ?? [$pangker, 0, 0, 0, $tiangker]);
        $avgCorrectPerCol = (float) ($detailedAnalysis['avg_correct_per_column'] ?? ($columnCount > 0 ? round($correctAnswers / $columnCount, 2) : 0));
        $activeCols = (int) ($detailedAnalysis['active_columns'] ?? 0);
        $speedGood = $isColumnFormat ? 48 : 25;
        $speedMid = $isColumnFormat ? 32 : 20;
        $speedScale = $isColumnFormat ? 80 : 40;
        $hasAttempts = (bool) ($analysisResults['has_attempts'] ?? (($correctAnswers + $wrongAnswers) > 0));
        $performanceScore = $analysisResults['performance_score'] ?? null;
        $evaluation = $analysisResults['evaluation'] ?? [];
        $levelColorClass = match ($performanceLevel) {
            'Sangat Baik' => 'text-success',
            'Baik' => 'text-info',
            'Cukup', 'Kurang' => 'text-warning',
            'Belum Ada Jawaban' => 'text-primary',
            default => 'text-danger',
        };
    @endphp
    <!-- Informasi Peserta - 2 Kotak Per Baris -->
    <div class="section">
        <div class="section-title">INFORMASI PESERTA</div>
        <div class="row">
            <div class="col-6">
                <div class="card">
                    <div class="card-header">
                        <h4>Data Pribadi</h4>
                    </div>
                    <div class="card-body">
                        <div class="metric-row">
                            <span class="metric-label">Nama Lengkap:</span>
                            <span class="metric-value">{{ $test->user->name }}</span>
                        </div>
                        <div class="metric-row">
                            <span class="metric-label">Email:</span>
                            <span class="metric-value">{{ $test->user->email }}</span>
                        </div>
                        <div class="metric-row">
                            <span class="metric-label">Tanggal Tes:</span>
                            <span class="metric-value">{{ $test->created_at->format('d F Y H:i') }}</span>
                        </div>
                        @if($test->user->phone)
                        <div class="metric-row">
                            <span class="metric-label">Telepon:</span>
                            <span class="metric-value">{{ $test->user->phone }}</span>
                        </div>
                        @endif
                        @if($test->user->age)
                        <div class="metric-row">
                            <span class="metric-label">Usia:</span>
                            <span class="metric-value">{{ $test->user->age }} tahun</span>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
            
            <div class="col-6">
                <div class="card">
                    <div class="card-header">
                        <h4>Statistik Tes</h4>
                    </div>
                    <div class="card-body">
                        <div class="metric-row">
                            <span class="metric-label">{{ $isColumnFormat ? 'Format Tes:' : 'Total Soal:' }}</span>
                            <span class="metric-value">{{ $isColumnFormat ? ($columnCount . ' kolom (' . $totalCapacity . ' lajur)') : '50 soal' }}</span>
                        </div>
                        <div class="metric-row">
                            <span class="metric-label">Waktu Pengerjaan:</span>
                            <span class="metric-value">{{ floor($test->completion_time / 60) }}m {{ $test->completion_time % 60 }}s</span>
                        </div>
                        <div class="metric-row">
                            <span class="metric-label">Tingkat Performa:</span>
                            <span class="metric-value {{ $levelColorClass }}">
                                {{ $performanceLevel }}
                                @if($hasAttempts && $performanceScore !== null)
                                    ({{ number_format((float) $performanceScore, 1, ',', '.') }}/100)
                                @endif
                            </span>
                        </div>
                        <div class="metric-row">
                            <span class="metric-label">Skor Total:</span>
                            <span class="metric-value">{{ $test->total_score }}/{{ $totalCapacity }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistik Utama - 4 Kotak Per Baris -->
    <div class="section">
        <div class="section-title">STATISTIK UTAMA</div>
        <div class="row">
            <div class="col-3">
                <div class="stat-card">
                    <div class="stat-label">JAWABAN BENAR</div>
                    <div class="stat-value text-success">{{ $correctAnswers }}</div>
                    <div class="stat-label">{{ number_format(($correctAnswers / $totalCapacity) * 100, 1) }}%</div>
                    <div class="progress-bar">
                        <div class="progress-fill" style="width: {{ min(100, ($correctAnswers / $totalCapacity) * 100) }}%; background-color: #27ae60;"></div>
                    </div>
                </div>
            </div>
            
            <div class="col-3">
                <div class="stat-card">
                    <div class="stat-label">JAWABAN SALAH</div>
                    <div class="stat-value text-danger">{{ $wrongAnswers }}</div>
                    <div class="stat-label">{{ number_format(($wrongAnswers / $totalCapacity) * 100, 1) }}%</div>
                    <div class="progress-bar">
                        <div class="progress-fill" style="width: {{ min(100, ($wrongAnswers / $totalCapacity) * 100) }}%; background-color: #e74c3c;"></div>
                    </div>
                </div>
            </div>
            
            <div class="col-3">
                <div class="stat-card">
                    <div class="stat-label">{{ $isColumnFormat ? 'LONCAT / KOSONG' : 'SOAL DILEWATI' }}</div>
                    <div class="stat-value text-warning">{{ $skippedAnswers }}</div>
                    <div class="stat-label">{{ number_format(($skippedAnswers / $totalCapacity) * 100, 1) }}%</div>
                    <div class="progress-bar">
                        <div class="progress-fill" style="width: {{ min(100, ($skippedAnswers / $totalCapacity) * 100) }}%; background-color: #f39c12;"></div>
                    </div>
                </div>
            </div>
            
            <div class="col-3">
                <div class="stat-card">
                    <div class="stat-label">AKURASI</div>
                    <div class="stat-value text-info">{{ $accuracyRate }}%</div>
                    <div class="stat-label">Tingkat Ketepatan</div>
                    <div class="progress-bar">
                        <div class="progress-fill" style="width: {{ $accuracyRate }}%; background-color: #3498db;"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Diagram & Kurva Kerja - Kompatibel DomPDF (HTML + Inline SVG) -->
    @php
        $distDenom = max(1, $correctAnswers + $wrongAnswers + $skippedAnswers);
        $distCorrectPct = round(($correctAnswers / $distDenom) * 100, 1);
        $distWrongPct = round(($wrongAnswers / $distDenom) * 100, 1);
        $distSkipPct = round(($skippedAnswers / $distDenom) * 100, 1);

        $curveSeries = $isColumnFormat && !empty($colCorrects) ? $colCorrects : $buckets10;
        $attemptSeries = $isColumnFormat && !empty($colAttempteds) ? $colAttempteds : [];
        $pointCount = count($curveSeries);
        $maxCurveVal = max(1, ...array_map('intval', array_merge($curveSeries ?: [0], $attemptSeries ?: [0])));
        $yMax = $isColumnFormat ? max(10, (int) ceil(max($pairsPerColumn, $maxCurveVal) / 10) * 10) : 10;

        $padL = 34;
        $padR = 14;
        $padT = 14;
        $padB = 24;
        $svgW = 640;
        $svgH = 162;
        $plotW = $svgW - $padL - $padR;
        $plotH = $svgH - $padT - $padB;

        $correctPts = [];
        $areaPts = [];
        $attemptPts = [];

        if ($pointCount > 0) {
            for ($i = 0; $i < $pointCount; $i++) {
                $x = $pointCount > 1
                    ? round($padL + ($i * $plotW / ($pointCount - 1)), 2)
                    : round($padL + ($plotW / 2), 2);
                $valC = (float) ($curveSeries[$i] ?? 0);
                $yC = round($padT + $plotH - (($valC / $yMax) * $plotH), 2);
                $correctPts[] = ['x' => $x, 'y' => $yC, 'v' => $valC, 'idx' => $i];
                $areaPts[] = "{$x},{$yC}";

                if (!empty($attemptSeries) && isset($attemptSeries[$i])) {
                    $valA = (float) $attemptSeries[$i];
                    $yA = round($padT + $plotH - (($valA / $yMax) * $plotH), 2);
                    $attemptPts[] = "{$x},{$yA}";
                }
            }
            $firstX = $correctPts[0]['x'];
            $lastX = $correctPts[$pointCount - 1]['x'];
            $baseY = $padT + $plotH;
            $areaPolygon = "{$firstX},{$baseY} " . implode(' ', $areaPts) . " {$lastX},{$baseY}";
        } else {
            $areaPolygon = '';
        }
        $curveSvgUri = '';
        if ($pointCount > 0) {
            $svgParts = [];
            $svgParts[] = '<svg xmlns="http://www.w3.org/2000/svg" width="640" height="162" viewBox="0 0 640 162">';
            $svgParts[] = '<rect x="' . $padL . '" y="' . $padT . '" width="' . $plotW . '" height="' . $plotH . '" fill="#FBFAF8" stroke="#E6E0D8" stroke-width="1" />';

            for ($t = 0; $t <= 4; $t++) {
                $tickVal = (int) round(($yMax / 4) * $t);
                $tickY = round($padT + $plotH - (($tickVal / $yMax) * $plotH), 2);
                $svgParts[] = '<line x1="' . $padL . '" y1="' . $tickY . '" x2="' . ($padL + $plotW) . '" y2="' . $tickY . '" stroke="#E6E0D8" stroke-width="0.8" />';
                $svgParts[] = '<text x="' . ($padL - 5) . '" y="' . ($tickY + 3) . '" text-anchor="end" font-family="DejaVu Sans, Arial, sans-serif" font-size="8" fill="#57504A">' . $tickVal . '</text>';
            }

            // Soft area fill under Jawaban Benar
            $areaD = 'M ' . $correctPts[0]['x'] . ' ' . ($padT + $plotH);
            foreach ($correctPts as $pt) {
                $areaD .= ' L ' . $pt['x'] . ' ' . $pt['y'];
            }
            $areaD .= ' L ' . $correctPts[$pointCount - 1]['x'] . ' ' . ($padT + $plotH) . ' Z';
            $svgParts[] = '<path d="' . $areaD . '" fill="#EAF4F2" stroke="none" />';

            // Dashed line segments for Jumlah Dikerjakan
            if (!empty($attemptPts) && count($attemptPts) > 1) {
                for ($k = 1; $k < count($attemptPts); $k++) {
                    [$ax1, $ay1] = explode(',', $attemptPts[$k - 1]);
                    [$ax2, $ay2] = explode(',', $attemptPts[$k]);
                    $svgParts[] = '<line x1="' . $ax1 . '" y1="' . $ay1 . '" x2="' . $ax2 . '" y2="' . $ay2 . '" stroke="#94A3B8" stroke-width="1.3" stroke-dasharray="4,3" />';
                }
            }

            // Solid line segments for Jawaban Benar
            for ($k = 1; $k < $pointCount; $k++) {
                $p1 = $correctPts[$k - 1];
                $p2 = $correctPts[$k];
                $svgParts[] = '<line x1="' . $p1['x'] . '" y1="' . $p1['y'] . '" x2="' . $p2['x'] . '" y2="' . $p2['y'] . '" stroke="#1F6F6B" stroke-width="2.2" />';
            }

            // Data point dots + X-axis labels
            foreach ($correctPts as $pt) {
                $svgParts[] = '<circle cx="' . $pt['x'] . '" cy="' . $pt['y'] . '" r="2.4" fill="#1F6F6B" />';
                $idxNum = $pt['idx'] + 1;
                $showLabel = !$isColumnFormat || $idxNum === 1 || $idxNum === $pointCount || ($idxNum % 5 === 0);
                if ($showLabel) {
                    $lbl = $isColumnFormat ? ('K' . $idxNum) : (['1-10', '11-20', '21-30', '31-40', '41-50'][$pt['idx']] ?? (string) $idxNum);
                    $svgParts[] = '<text x="' . $pt['x'] . '" y="' . ($padT + $plotH + 14) . '" text-anchor="middle" font-family="DejaVu Sans, Arial, sans-serif" font-size="8" fill="#57504A">' . $lbl . '</text>';
                }
            }

            $svgParts[] = '</svg>';
            $curveSvgUri = 'data:image/svg+xml;base64,' . base64_encode(implode('', $svgParts));
        }
    @endphp

    <div class="section">
        <div class="section-title">DIAGRAM &amp; KURVA KERJA {{ $isColumnFormat ? "(K1–K{$columnCount})" : '(PER 10 SOAL)' }}</div>

        <div class="card" style="margin-bottom: 10px;">
            <div class="card-header">
                <h4>{{ $isColumnFormat ? "Kurva Kerja per Kolom (K1–K{$columnCount})" : 'Tren Performa (Per 10 Soal)' }}</h4>
            </div>
            <div class="card-body" style="padding: 8px 10px;">
                @if($curveSvgUri !== '')
                    <img src="{{ $curveSvgUri }}" alt="Kurva Kerja Kraepelin" style="width: 100%; height: 155px; display: block;" />
                    <table style="width: 100%; border-collapse: collapse; margin-top: 6px; font-size: 8px; color: #57504A;">
                        <tr>
                            <td>
                                <span style="display: inline-block; width: 10px; height: 3px; background: #1F6F6B; vertical-align: middle;"></span>
                                <strong style="color: #124F4B;">Jawaban Benar</strong>
                                @if(!empty($attemptPts))
                                    &nbsp;&nbsp;|&nbsp;&nbsp;
                                    <span style="display: inline-block; width: 10px; height: 0; border-top: 2px dashed #94A3B8; vertical-align: middle;"></span>
                                    <span>Jumlah Dikerjakan</span>
                                @endif
                            </td>
                            <td style="text-align: right;">
                                @if($isColumnFormat)
                                    Rata-rata: <strong>{{ number_format($avgCorrectPerCol, 2, ',', '.') }}</strong> benar/kolom
                                    &middot; Kolom Aktif: <strong>{{ $activeCols }}/{{ $columnCount }}</strong>
                                @else
                                    Total Benar: <strong>{{ $correctAnswers }}/50</strong>
                                @endif
                            </td>
                        </tr>
                    </table>
                @else
                    <p style="margin: 0; font-size: 8.5px; color: #57504A;">Data kurva per kolom belum tersedia untuk sesi ini.</p>
                @endif
            </div>
        </div>

        <div class="row">
            <div class="col-6">
                <div class="card">
                    <div class="card-header">
                        <h4>Distribusi Jawaban</h4>
                    </div>
                    <div class="card-body">
                        <div class="metric-row">
                            <span class="metric-label">Benar ({{ $correctAnswers }})</span>
                            <span class="metric-value text-success">{{ $distCorrectPct }}%</span>
                        </div>
                        <div class="progress-bar" style="margin-bottom: 6px;">
                            <div class="progress-fill" style="width: {{ min(100, $distCorrectPct) }}%; background-color: #1F6F6B;"></div>
                        </div>
                        <div class="metric-row">
                            <span class="metric-label">Salah ({{ $wrongAnswers }})</span>
                            <span class="metric-value text-danger">{{ $distWrongPct }}%</span>
                        </div>
                        <div class="progress-bar" style="margin-bottom: 6px;">
                            <div class="progress-fill" style="width: {{ min(100, $distWrongPct) }}%; background-color: #C2410C;"></div>
                        </div>
                        <div class="metric-row">
                            <span class="metric-label">{{ $isColumnFormat ? 'Loncat/Kosong' : 'Dilewati' }} ({{ $skippedAnswers }})</span>
                            <span class="metric-value text-warning">{{ $distSkipPct }}%</span>
                        </div>
                        <div class="progress-bar">
                            <div class="progress-fill" style="width: {{ min(100, $distSkipPct) }}%; background-color: #D97706;"></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-6">
                <div class="card">
                    <div class="card-header">
                        <h4>Performa Per Bagian</h4>
                    </div>
                    <div class="card-body">
                        <div class="metric-row">
                            <span class="metric-label">Pangker ({{ $isColumnFormat ? 'K1–10' : '1–10' }})</span>
                            <span class="metric-value text-primary">{{ $pangker }}/{{ $pangkerCap }} ({{ $sectionAnalysis['pangker_percentage'] ?? 0 }}%)</span>
                        </div>
                        <div class="progress-bar" style="margin-bottom: 6px;">
                            <div class="progress-fill" style="width: {{ min(100, $sectionAnalysis['pangker_percentage'] ?? 0) }}%; background-color: #1F6F6B;"></div>
                        </div>
                        <div class="metric-row">
                            <span class="metric-label">Janker ({{ $isColumnFormat ? "K11–" . max(11, $columnCount - 10) : '11–40' }})</span>
                            <span class="metric-value text-info">{{ $janker }}/{{ $jankerCap }} ({{ $sectionAnalysis['janker_percentage'] ?? 0 }}%)</span>
                        </div>
                        <div class="progress-bar" style="margin-bottom: 6px;">
                            <div class="progress-fill" style="width: {{ min(100, $sectionAnalysis['janker_percentage'] ?? 0) }}%; background-color: #0F766E;"></div>
                        </div>
                        <div class="metric-row">
                            <span class="metric-label">Tiangker ({{ $isColumnFormat ? "K" . max(1, $columnCount - 9) . "–{$columnCount}" : '41–50' }})</span>
                            <span class="metric-value text-warning">{{ $tiangker }}/{{ $tiangkerCap }} ({{ $sectionAnalysis['tiangker_percentage'] ?? 0 }}%)</span>
                        </div>
                        <div class="progress-bar">
                            <div class="progress-fill" style="width: {{ min(100, $sectionAnalysis['tiangker_percentage'] ?? 0) }}%; background-color: #D97706;"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Faktor Kraepelin - 3 Kotak Per Baris -->
    <div class="section">
        <div class="section-title">FAKTOR KRAEPELIN</div>
        <div class="row">
            <div class="col-4">
                <div class="factor-card">
                    <div class="factor-label">SPEED FACTOR</div>
                    <div class="factor-value {{ $speedFactor >= $speedGood ? 'text-success' : ($speedFactor >= $speedMid ? 'text-info' : 'text-danger') }}">
                        {{ $speedFactor }}
                    </div>
                    <div class="progress-bar">
                        <div class="progress-fill" style="width: {{ min(100, ($speedFactor / $speedScale) * 100) }}%; background-color: {{ $speedFactor >= $speedGood ? '#27ae60' : ($speedFactor >= $speedMid ? '#3498db' : '#e74c3c') }}"></div>
                    </div>
                    <small>Soal per Menit</small>
                </div>
            </div>
            
            <div class="col-4">
                <div class="factor-card">
                    <div class="factor-label">RHYTHM FACTOR</div>
                    <div class="factor-value {{ $rhythmFactor >= 80 ? 'text-success' : ($rhythmFactor >= 60 ? 'text-info' : 'text-danger') }}">
                        {{ $rhythmFactor }}%
                    </div>
                    <div class="progress-bar">
                        <div class="progress-fill" style="width: {{ $rhythmFactor }}%; background-color: {{ $rhythmFactor >= 80 ? '#27ae60' : ($rhythmFactor >= 60 ? '#3498db' : '#e74c3c') }}"></div>
                    </div>
                    <small>Konsistensi Tempo</small>
                </div>
            </div>
            
            <div class="col-4">
                <div class="factor-card">
                    <div class="factor-label">AUSDEUR FACTOR</div>
                    <div class="factor-value {{ $ausdeurFactor >= 80 ? 'text-success' : ($ausdeurFactor >= 60 ? 'text-info' : 'text-danger') }}">
                        {{ $ausdeurFactor }}%
                    </div>
                    <div class="progress-bar">
                        <div class="progress-fill" style="width: {{ min(100, $ausdeurFactor) }}%; background-color: {{ $ausdeurFactor >= 80 ? '#27ae60' : ($ausdeurFactor >= 60 ? '#3498db' : '#e74c3c') }}"></div>
                    </div>
                    <small>Daya Tahan Kerja</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Analisis Per Bagian - 3 Kotak Per Baris -->
    <div class="section">
        <div class="section-title">ANALISIS PER BAGIAN TES</div>
        <div class="row">
            <div class="col-4">
                <div class="section-card">
                    <div class="factor-label">PANGKER</div>
                    <div class="section-score text-primary">{{ $pangker }}/{{ $pangkerCap }}</div>
                    <div class="section-percentage">{{ $sectionAnalysis['pangker_percentage'] ?? 0 }}%</div>
                    <div class="progress-bar">
                        <div class="progress-fill" style="width: {{ $sectionAnalysis['pangker_percentage'] ?? 0 }}%; background-color: #007bff;"></div>
                    </div>
                    <small>{{ $isColumnFormat ? 'Kolom 1-10' : 'Soal 1-10' }}<br>Awal Tes</small>
                </div>
            </div>
            
            <div class="col-4">
                <div class="section-card">
                    <div class="factor-label">JANKER</div>
                    <div class="section-score text-info">{{ $janker }}/{{ $jankerCap }}</div>
                    <div class="section-percentage">{{ $sectionAnalysis['janker_percentage'] ?? 0 }}%</div>
                    <div class="progress-bar">
                        <div class="progress-fill" style="width: {{ $sectionAnalysis['janker_percentage'] ?? 0 }}%; background-color: #6c757d;"></div>
                    </div>
                    <small>{{ $isColumnFormat ? 'Kolom 11-30' : 'Soal 11-40' }}<br>Inti Tes</small>
                </div>
            </div>
            
            <div class="col-4">
                <div class="section-card">
                    <div class="factor-label">TIANGKER</div>
                    <div class="section-score text-warning">{{ $tiangker }}/{{ $tiangkerCap }}</div>
                    <div class="section-percentage">{{ $sectionAnalysis['tiangker_percentage'] ?? 0 }}%</div>
                    <div class="progress-bar">
                        <div class="progress-fill" style="width: {{ $sectionAnalysis['tiangker_percentage'] ?? 0 }}%; background-color: #f39c12;"></div>
                    </div>
                    <small>{{ $isColumnFormat ? 'Kolom 31-40' : 'Soal 41-50' }}<br>Akhir Tes</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Metrik Kinerja - 2 Kotak Per Baris -->
    <div class="section">
        <div class="section-title">METRIK KINERJA DETAIL</div>
        <div class="row">
            <div class="col-6">
                <div class="card">
                    <div class="card-header">
                        <h4>Kualitas Kerja</h4>
                    </div>
                    <div class="card-body">
                        <div class="metric-row">
                            <span class="metric-label">Akurasi:</span>
                            <span class="metric-value {{ $accuracyRate >= 80 ? 'text-success' : ($accuracyRate >= 60 ? 'text-info' : 'text-danger') }}">
                                {{ $accuracyRate }}%
                            </span>
                        </div>
                        <div class="metric-row">
                            <span class="metric-label">Konsistensi:</span>
                            <span class="metric-value {{ $consistencyRate >= 80 ? 'text-success' : ($consistencyRate >= 60 ? 'text-info' : 'text-danger') }}">
                                {{ $consistencyRate }}%
                            </span>
                        </div>
                        <div class="metric-row">
                            <span class="metric-label">Stabilitas:</span>
                            <span class="metric-value {{ $stabilityRate >= 80 ? 'text-success' : ($stabilityRate >= 60 ? 'text-info' : 'text-danger') }}">
                                {{ $stabilityRate }}%
                            </span>
                        </div>
                        <div class="metric-row">
                            <span class="metric-label">Kecepatan:</span>
                            <span class="metric-value {{ ($analysisResults['speed'] ?? 0) >= $speedGood ? 'text-success' : (($analysisResults['speed'] ?? 0) >= $speedMid ? 'text-info' : 'text-danger') }}">
                                {{ $analysisResults['speed'] ?? 0 }} soal/mnt
                            </span>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-6">
                <div class="card">
                    <div class="card-header">
                        <h4>Daya Tahan & Kelelahan</h4>
                    </div>
                    <div class="card-body">
                        <div class="metric-row">
                            <span class="metric-label">Ketahanan:</span>
                            <span class="metric-value {{ $enduranceRate >= 80 ? 'text-success' : ($enduranceRate >= 60 ? 'text-info' : 'text-danger') }}">
                                {{ $enduranceRate }}%
                            </span>
                        </div>
                        <div class="metric-row">
                            <span class="metric-label">Indeks Kelelahan:</span>
                            <span class="metric-value {{ $fatigueIndex <= 10 ? 'text-success' : ($fatigueIndex <= 20 ? 'text-info' : 'text-danger') }}">
                                {{ $fatigueIndex }}%
                            </span>
                        </div>
                        <div class="metric-row">
                            <span class="metric-label">Soal Terlewati:</span>
                            <span class="metric-value {{ $skippedAnswers <= 5 ? 'text-success' : ($skippedAnswers <= 10 ? 'text-warning' : 'text-danger') }}">
                                {{ $skippedAnswers }}
                            </span>
                        </div>
                        <div class="metric-row">
                            <span class="metric-label">Trend Performa:</span>
                            <span class="metric-value {{ $y50_minus_y0 >= 0 ? 'text-success' : 'text-danger' }}">
                                {{ $y50_minus_y0 >= 0 ? '+' : '' }}{{ $y50_minus_y0 }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Ringkasan Evaluasi - Full Width -->
    <div class="section">
        <div class="section-title">RINGKASAN EVALUASI</div>
        <div class="row">
            <div class="col-12">
                <div class="performance-summary">
                    <h4 style="margin-top: 0; color: #2c3e50;">Tingkat Performa: 
                        <span class="{{ $levelColorClass }}">
                            {{ $performanceLevel }}
                            @if($hasAttempts && $performanceScore !== null)
                                (Skor {{ number_format((float) $performanceScore, 1, ',', '.') }}/100)
                            @endif
                        </span>
                    </h4>
                    
                    @if(!$hasAttempts)
                        <p style="margin: 4px 0; font-size: 9px; color: #555;">
                            {{ $evaluation['recommendation'] ?? 'Peserta belum menjawab satu soal pun pada Tes Kraepelin ini sehingga kelebihan, area perbaikan, dan rekomendasi performa belum dapat dianalisis.' }}
                        </p>
                    @else
                    <div class="row">
                        <div class="col-6">
                            <strong>Kelebihan:</strong>
                            <ul style="margin: 3px 0; padding-left: 15px; font-size: 9px;">
                                @foreach($evaluation['strengths'] ?? [] as $item)
                                    <li>{{ $item }}</li>
                                @endforeach
                            </ul>
                        </div>
                        <div class="col-6">
                            <strong>Area Perbaikan:</strong>
                            <ul style="margin: 3px 0; padding-left: 15px; font-size: 9px;">
                                @foreach($evaluation['improvements'] ?? [] as $item)
                                    <li>{{ $item }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
        
        <div class="row">
            <div class="col-12">
                <div class="recommendation">
                    <h4 style="margin-top: 0; color: #2980b9;">REKOMENDASI</h4>
                    <p style="margin: 0; font-size: 9px;">
                        {{ $evaluation['recommendation'] ?? '-' }}
                    </p>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
<style>
    /* Layout Styles */
    .section {
        margin-bottom: 15px;
        page-break-inside: avoid;
    }
    
    .section-title {
        font-size: 11px;
        font-weight: bold;
        color: #124F4B;
        margin-bottom: 8px;
        padding-bottom: 4px;
        border-bottom: 2px solid #1F6F6B;
        text-transform: uppercase;
    }
    
    .row {
        display: table;
        width: 100%;
        table-layout: fixed;
        border-spacing: 8px 0;
        margin: 0 -8px 4px;
    }
    
    .col-12 { display: table-cell; width: 100%; vertical-align: top; }
    .col-6 { display: table-cell; width: 50%; vertical-align: top; }
    .col-4 { display: table-cell; width: 33.333%; vertical-align: top; }
    .col-3 { display: table-cell; width: 25%; vertical-align: top; }
    
    /* Card Styles */
    .card {
        border: 1px solid #d5cdc2;
        border-radius: 6px;
        margin-bottom: 8px;
        background: white;
    }
    
    .card-header {
        background: #f5f3ef;
        padding: 5px 8px;
        border-bottom: 1px solid #d5cdc2;
    }
    
    .card-header h4 {
        margin: 0;
        font-size: 10px;
        font-weight: bold;
        color: #124F4B;
    }
    
    .card-body {
        padding: 7px 8px;
    }
    
    /* Metric Rows (DomPDF float-compatible) */
    .metric-row {
        display: block;
        margin-bottom: 4px;
        font-size: 9px;
        line-height: 1.35;
    }
    
    .metric-label {
        font-weight: 600;
        color: #57504A;
    }
    
    .metric-value {
        float: right;
        font-weight: bold;
        color: #24211E;
    }
    
    /* Stat Cards */
    .stat-card, .factor-card, .section-card {
        background: white;
        border: 1px solid #bdc3c7;
        border-radius: 6px;
        padding: 10px;
        text-align: center;
        margin-bottom: 8px;
    }
    
    .stat-label, .factor-label {
        font-size: 8px;
        font-weight: bold;
        color: #7f8c8d;
        text-transform: uppercase;
        margin-bottom: 5px;
    }
    
    .stat-value, .factor-value, .section-score {
        font-size: 18px;
        font-weight: bold;
        margin-bottom: 3px;
    }
    
    .section-percentage {
        font-size: 10px;
        color: #7f8c8d;
        margin-bottom: 5px;
    }
    
    /* Progress Bars */
    .progress-bar {
        width: 100%;
        height: 6px;
        background: #ecf0f1;
        border-radius: 3px;
        overflow: hidden;
        margin-top: 5px;
    }
    
    .progress-fill {
        height: 100%;
        border-radius: 3px;
        transition: width 0.3s ease;
    }
    
    /* Text Colors */
    .text-success { color: #27ae60; }
    .text-info { color: #3498db; }
    .text-warning { color: #f39c12; }
    .text-danger { color: #e74c3c; }
    .text-primary { color: #007bff; }
    
    /* Chart Container */
    .chart-container {
        height: 150px;
        position: relative;
    }
    
    /* Performance Summary */
    .performance-summary {
        background: #f8f9fa;
        border: 1px solid #dee2e6;
        border-radius: 6px;
        padding: 10px;
        margin-bottom: 8px;
    }
    
    .recommendation {
        background: #e8f4fd;
        border: 1px solid #b3d9f7;
        border-radius: 6px;
        padding: 10px;
    }
    
    /* Utility Classes */
    small {
        font-size: 7px;
        color: #95a5a6;
        line-height: 1.2;
    }
    
    ul {
        margin: 3px 0;
        padding-left: 15px;
    }
    
    li {
        margin-bottom: 2px;
    }
</style>
@endpush