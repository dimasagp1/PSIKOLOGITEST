<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KraeplinTest extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'test_assignment_id',
        'test_data',
        'total_score',
        'correct_answers',
        'wrong_answers',
        'skipped_answers',
        'completion_time',
        'analysis_results',
        'detailed_analysis',
        'speed_factor',
        'rhythm_factor',
        'ausdeur_factor',
        'accuracy_rate',
        'consistency_rate',
        'stability_rate',
        'endurance_rate'
    ];

    protected $casts = [
        'test_data' => 'array',
        'analysis_results' => 'array',
        'detailed_analysis' => 'array'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function assignment()
    {
        return $this->belongsTo(TestAssignment::class, 'test_assignment_id');
    }

    public function isColumnFormat(): bool
    {
        $data = $this->test_data;

        return is_array($data)
            && ($data['format'] ?? null) === 'columns'
            && is_array($data['columns'] ?? null);
    }

    public function totalQuestionsCount(): int
    {
        if ($this->isColumnFormat()) {
            $count = 0;
            foreach ($this->test_data['columns'] as $col) {
                $count += count($col['items'] ?? []);
            }

            return max(1, $count);
        }

        $dataCount = is_array($this->test_data) ? count($this->test_data) : 0;

        return $dataCount > 0 ? $dataCount : 50;
    }

    public function columnCount(): int
    {
        if (!$this->isColumnFormat()) {
            return 0;
        }

        return count($this->test_data['columns']);
    }

    public function calculateAnalysis()
    {
        // Validasi data sebelum menghitung analisis
        $validation = $this->validateTestData();
        if (!$validation['match']) {
            \Log::warning("Data tidak konsisten sebelum analisis, memperbaiki...");
            $this->fixInconsistentData();
        }

        if ($this->isColumnFormat()) {
            return $this->calculateColumnFormatAnalysis();
        }

        $dataCount = is_array($this->test_data) ? count($this->test_data) : 0;
        $totalQuestions = $dataCount > 0 ? $dataCount : 50;
        $attemptedQuestions = (int) $this->correct_answers + (int) $this->wrong_answers;
        $hasAttempts = $attemptedQuestions > 0;
        $accuracy = $hasAttempts ? ($this->correct_answers / $attemptedQuestions) * 100 : 0;
        $speed = ($hasAttempts && $this->completion_time > 0)
            ? ($attemptedQuestions / ($this->completion_time / 60))
            : 0;

        // Hitung analisis detail
        $detailedAnalysis = $this->calculateDetailedAnalysis();
        $completionRate = $totalQuestions > 0 ? round(($attemptedQuestions / $totalQuestions) * 100, 2) : 0;
        $consistency = (float) ($detailedAnalysis['consistency_rate'] ?? $this->calculateConsistency());
        $ausdeur = (float) ($detailedAnalysis['ausdeur_factor'] ?? 0);
        $fatigueIndex = $this->calculateFatigueIndex();

        $composite = $this->calculateCompositePerformance(
            $accuracy,
            $speed,
            $consistency,
            $ausdeur,
            $completionRate,
            (int) $this->correct_answers,
            $totalQuestions,
            $hasAttempts
        );

        $evaluation = $this->buildEvaluationSummary($hasAttempts, [
            'performance_level' => $composite['level'],
            'performance_score' => $composite['score'],
            'accuracy' => round($accuracy, 2),
            'speed' => round($speed, 2),
            'consistency' => $consistency,
            'ausdeur' => $ausdeur,
            'fatigue' => $fatigueIndex,
            'completion_rate' => $completionRate,
            'attempted' => $attemptedQuestions,
            'total_questions' => $totalQuestions,
            'correct' => (int) $this->correct_answers,
            'wrong' => (int) $this->wrong_answers,
            'skipped' => (int) ($this->skipped_answers ?? 0),
            'y50_minus_y0' => (int) ($detailedAnalysis['y50_minus_y0'] ?? 0),
        ]);

        $analysis = [
            'accuracy' => round($accuracy, 2),
            'speed' => round($speed, 2),
            'consistency' => $consistency,
            'fatigue_index' => $fatigueIndex,
            'performance_score' => $composite['score'],
            'performance_breakdown' => $composite['breakdown'],
            'performance_level' => $composite['level'],
            'evaluation' => $evaluation,
            'skipped_answers' => $this->skipped_answers ?? 0,
            'attempted_count' => $attemptedQuestions,
            'has_attempts' => $hasAttempts,
            'completion_rate' => $completionRate,
        ];

        // Update factors ke model (dan simpan jika model sudah ada di database)
        $this->forceFill([
            'speed_factor' => $detailedAnalysis['speed_factor'],
            'rhythm_factor' => $detailedAnalysis['rhythm_factor'],
            'ausdeur_factor' => $detailedAnalysis['ausdeur_factor'],
            'accuracy_rate' => $detailedAnalysis['accuracy_rate'],
            'consistency_rate' => $detailedAnalysis['consistency_rate'],
            'stability_rate' => $detailedAnalysis['stability_rate'],
            'endurance_rate' => $detailedAnalysis['endurance_rate'],
            'detailed_analysis' => $detailedAnalysis,
            'analysis_results' => $analysis
        ]);
        if ($this->exists) {
            $this->save();
        }

        return $analysis;
    }

    private function calculateColumnFormatAnalysis(): array
    {
        $columns = $this->test_data['columns'] ?? [];
        $colCount = max(1, count($columns));
        $pairsPerCol = max(1, (int) ($this->test_data['pairs_per_column'] ?? 59));
        $secondsPerCol = max(1, (int) ($this->test_data['seconds_per_column'] ?? 30));
        $targetPerCol = round((64.0 / 60.0) * $secondsPerCol, 1); // 32.0 untuk 30 dtk, 16.0 untuk 15 dtk
        $totalQuestions = $colCount * $pairsPerCol;

        $colCorrects = [];
        $colWrongs = [];
        $colAttempteds = [];
        $activeCols = 0;

        foreach ($columns as $col) {
            if (!empty($col['items']) && is_array($col['items'])) {
                $c = 0;
                $w = 0;
                foreach ($col['items'] as $item) {
                    if (isset($item['user_answer']) && $item['user_answer'] !== null && $item['user_answer'] !== '') {
                        if (!empty($item['is_correct'])) {
                            $c++;
                        } else {
                            $w++;
                        }
                    }
                }
            } else {
                $c = (int) ($col['correct_count'] ?? 0);
                $w = (int) ($col['wrong_count'] ?? 0);
            }
            $att = $c + $w;
            if ($att > 0) {
                $activeCols++;
            }
            $colCorrects[] = $c;
            $colWrongs[] = $w;
            $colAttempteds[] = $att;
        }

        $attemptedQuestions = (int) $this->correct_answers + (int) $this->wrong_answers;
        $hasAttempts = $attemptedQuestions > 0;
        $accuracy = $hasAttempts ? ($this->correct_answers / $attemptedQuestions) * 100 : 0.0;
        $speed = ($hasAttempts && $this->completion_time > 0)
            ? ($attemptedQuestions / ($this->completion_time / 60))
            : 0.0;

        $avgCorrectPerCol = array_sum($colCorrects) / $colCount;

        // Fase klasik berdasar kolom: Awal (K1-10), Inti/Tengah (K11-30), Akhir (K31-40)
        $firstSlice = array_slice($colCorrects, 0, min(10, $colCount));
        $midLen = max(1, $colCount - 20);
        $midSlice = $colCount > 20 ? array_slice($colCorrects, 10, $midLen) : array_slice($colCorrects, 0, $colCount);
        $lastSlice = $colCount > 10 ? array_slice($colCorrects, -10) : $firstSlice;

        $pangkerScore = array_sum($firstSlice);
        $jankerScore = array_sum($midSlice);
        $tiangkerScore = array_sum($lastSlice);

        $half = (int) floor($colCount / 2);
        $firstHalfCorrect = array_sum(array_slice($colCorrects, 0, max(1, $half)));
        $secondHalfCorrect = array_sum(array_slice($colCorrects, max(1, $half)));
        $ausdeurFactor = $firstHalfCorrect > 0
            ? round(min(150, max(0, ($secondHalfCorrect / $firstHalfCorrect) * 100)), 2)
            : ($secondHalfCorrect > 0 ? 100.0 : 0.0);

        $meanCol = $avgCorrectPerCol;
        $consistencyRate = 0.0;
        if ($hasAttempts && $meanCol > 0 && count($colCorrects) > 1) {
            $var = 0.0;
            foreach ($colCorrects as $val) {
                $var += pow($val - $meanCol, 2);
            }
            $stdDev = sqrt($var / count($colCorrects));
            $consistencyRate = round(max(0.0, 100.0 - (($stdDev / $meanCol) * 100.0)), 2);
        }

        // 4 Kuartal (masing-masing 10 kolom untuk 40 kolom)
        $qChunks = array_chunk($colCorrects, max(1, (int) ceil($colCount / 4)));
        $quarterScores = array_map('array_sum', $qChunks);
        $stabilityRate = 0.0;
        if ($hasAttempts && count($quarterScores) > 1 && max($quarterScores) > 0) {
            $stabilityRate = round(max(0.0, (1 - ((max($quarterScores) - min($quarterScores)) / max($quarterScores))) * 100), 2);
        }

        $firstQScore = $quarterScores[0] ?? 0;
        $lastQScore = $quarterScores[count($quarterScores) - 1] ?? 0;
        $enduranceRate = $firstQScore > 0
            ? round(min(200, max(0, ($lastQScore / $firstQScore) * 100)), 2)
            : ($lastQScore > 0 ? 100.0 : 0.0);

        $firstHalfAvg = $firstHalfCorrect / max(1, $half);
        $secondHalfAvg = $secondHalfCorrect / max(1, $colCount - $half);
        $fatigueIndex = $firstHalfAvg > 0
            ? round(max(0.0, (($firstHalfAvg - $secondHalfAvg) / $firstHalfAvg) * 100), 2)
            : 0.0;

        // Rhythm berbasis kestabilan jumlah dikerjakan antar kolom aktif
        $rhythmFactor = 0.0;
        $activeAttempteds = array_values(array_filter($colAttempteds, fn ($v) => $v > 0));
        if (count($activeAttempteds) >= 2) {
            $meanAtt = array_sum($activeAttempteds) / count($activeAttempteds);
            $varAtt = 0.0;
            foreach ($activeAttempteds as $attVal) {
                $varAtt += pow($attVal - $meanAtt, 2);
            }
            $stdAtt = sqrt($varAtt / count($activeAttempteds));
            $rhythmFactor = round(max(0.0, 100.0 - ($stdAtt * 8.0)), 2);
        }

        $yFirst = $colCorrects[0] ?? 0;
        $yLast = $colCorrects[$colCount - 1] ?? 0;
        $yDiff = $yLast - $yFirst;

        // 5 blok segmen (masing-masing 8 kolom untuk 40 kolom)
        $blockSize = max(1, (int) ceil($colCount / 5));
        $buckets = [];
        foreach (array_chunk($colCorrects, $blockSize) as $block) {
            $buckets[] = array_sum($block);
        }

        $quarterLabels = [
            ['label' => 'Adaptasi', 'color' => 'primary'],
            ['label' => 'Stabilisasi', 'color' => 'info'],
            ['label' => 'Optimal', 'color' => 'success'],
            ['label' => 'Ketahanan', 'color' => 'warning'],
        ];
        $quarters = [];
        $colOffset = 1;
        foreach ($qChunks as $qIdx => $chunk) {
            $chunkLen = count($chunk);
            $metaQ = $quarterLabels[$qIdx] ?? ['label' => 'Fase ' . ($qIdx + 1), 'color' => 'secondary'];
            $quarters[] = [
                'range' => 'K' . $colOffset . '-' . ($colOffset + $chunkLen - 1),
                'label' => $metaQ['label'],
                'color' => $metaQ['color'],
                'score' => array_sum($chunk),
                'total' => max(1, $chunkLen * $pairsPerCol),
                'target' => max(1, (int) round($chunkLen * $targetPerCol)),
            ];
            $colOffset += $chunkLen;
        }

        // Benchmark target 64 soal/menit (32 benar/kolom untuk 30 dtk, 16 benar/kolom untuk 15 dtk)
        $activeColRatio = ($activeCols / $colCount) * 100.0;
        $scoreRate = min(100.0, max(0.0, ($avgCorrectPerCol / max(1.0, $targetPerCol)) * 100.0));
        $speedScore = min(100.0, max(0.0, ($speed / 64.0) * 100.0));
        $enduranceScore = min(100.0, max(0.0, $ausdeurFactor));

        if (!$hasAttempts) {
            $composite = [
                'score' => 0.0,
                'level' => 'Belum Ada Jawaban',
                'breakdown' => [
                    'score_rate' => 0.0,
                    'accuracy' => 0.0,
                    'speed_score' => 0.0,
                    'consistency' => 0.0,
                    'endurance' => 0.0,
                ],
            ];
        } else {
            $compositeScore = round(
                (0.30 * $scoreRate)
                + (0.25 * $accuracy)
                + (0.20 * $speedScore)
                + (0.15 * $consistencyRate)
                + (0.10 * $enduranceScore),
                1
            );
            $level = match (true) {
                $compositeScore >= 85.0 => 'Sangat Baik',
                $compositeScore >= 70.0 => 'Baik',
                $compositeScore >= 55.0 => 'Cukup',
                $compositeScore >= 40.0 => 'Kurang',
                default => 'Perlu Perbaikan',
            };
            $rankOrder = ['Perlu Perbaikan' => 1, 'Kurang' => 2, 'Cukup' => 3, 'Baik' => 4, 'Sangat Baik' => 5];
            if ($activeColRatio < 20.0 && $rankOrder[$level] > $rankOrder['Kurang']) {
                $level = 'Kurang';
            } elseif ($activeColRatio < 50.0 && $rankOrder[$level] > $rankOrder['Cukup']) {
                $level = 'Cukup';
            }
            $composite = [
                'score' => $compositeScore,
                'level' => $level,
                'breakdown' => [
                    'score_rate' => round($scoreRate, 1),
                    'accuracy' => round($accuracy, 1),
                    'speed_score' => round($speedScore, 1),
                    'consistency' => round($consistencyRate, 1),
                    'endurance' => round($enduranceScore, 1),
                ],
            ];
        }

        $firstDenom = max(1.0, count($firstSlice) * $targetPerCol);
        $midDenom = max(1.0, count($midSlice) * $targetPerCol);
        $lastDenom = max(1.0, count($lastSlice) * $targetPerCol);

        $detailedAnalysis = [
            'calc_version' => 4,
            'format' => 'columns',
            'column_count' => $colCount,
            'pairs_per_column' => $pairsPerCol,
            'seconds_per_column' => $secondsPerCol,
            'target_per_column' => $targetPerCol,
            'active_columns' => $activeCols,
            'column_corrects' => $colCorrects,
            'column_attempteds' => $colAttempteds,
            'column_wrongs' => $colWrongs,
            'avg_correct_per_column' => round($avgCorrectPerCol, 2),
            'pangker' => $pangkerScore,
            'janker' => $jankerScore,
            'tiangker' => $tiangkerScore,
            'buckets_10' => $buckets,
            'quarters' => $quarters,
            'y0' => $yFirst,
            'y50' => $yLast,
            'y50_minus_y0' => $yDiff,
            'speed_factor' => round($speed, 2),
            'rhythm_factor' => $rhythmFactor,
            'ausdeur_factor' => $ausdeurFactor,
            'accuracy_rate' => round($accuracy, 2),
            'consistency_rate' => $consistencyRate,
            'stability_rate' => $stabilityRate,
            'endurance_rate' => $enduranceRate,
            'section_analysis' => [
                'pangker_percentage' => round(min(100, ($pangkerScore / $firstDenom) * 100), 2),
                'janker_percentage' => round(min(100, ($jankerScore / $midDenom) * 100), 2),
                'tiangker_percentage' => round(min(100, ($tiangkerScore / $lastDenom) * 100), 2),
            ],
        ];

        $evaluation = $this->buildEvaluationSummary($hasAttempts, [
            'performance_level' => $composite['level'],
            'performance_score' => $composite['score'],
            'accuracy' => round($accuracy, 2),
            'speed' => round($speed, 2),
            'consistency' => $consistencyRate,
            'ausdeur' => $ausdeurFactor,
            'fatigue' => $fatigueIndex,
            'completion_rate' => round($activeColRatio, 2),
            'attempted' => $activeCols,
            'total_questions' => $colCount,
            'correct' => (int) $this->correct_answers,
            'wrong' => (int) $this->wrong_answers,
            'skipped' => (int) ($this->skipped_answers ?? 0),
            'y50_minus_y0' => $yDiff,
            'is_column_format' => true,
        ]);

        $analysis = [
            'format' => 'columns',
            'accuracy' => round($accuracy, 2),
            'speed' => round($speed, 2),
            'avg_correct_per_column' => round($avgCorrectPerCol, 2),
            'active_columns' => $activeCols,
            'column_count' => $colCount,
            'consistency' => $consistencyRate,
            'fatigue_index' => $fatigueIndex,
            'performance_score' => $composite['score'],
            'performance_breakdown' => $composite['breakdown'],
            'performance_level' => $composite['level'],
            'evaluation' => $evaluation,
            'skipped_answers' => $this->skipped_answers ?? 0,
            'attempted_count' => $attemptedQuestions,
            'has_attempts' => $hasAttempts,
            'completion_rate' => round($activeColRatio, 2),
        ];

        $this->forceFill([
            'speed_factor' => $detailedAnalysis['speed_factor'],
            'rhythm_factor' => $detailedAnalysis['rhythm_factor'],
            'ausdeur_factor' => $detailedAnalysis['ausdeur_factor'],
            'accuracy_rate' => $detailedAnalysis['accuracy_rate'],
            'consistency_rate' => $detailedAnalysis['consistency_rate'],
            'stability_rate' => $detailedAnalysis['stability_rate'],
            'endurance_rate' => $detailedAnalysis['endurance_rate'],
            'detailed_analysis' => $detailedAnalysis,
            'analysis_results' => $analysis,
        ]);
        if ($this->exists) {
            $this->save();
        }

        return $analysis;
    }


    private function calculateDetailedAnalysis()
    {
        $data = $this->test_data;
        $totalQuestions = count($data);
        
        if (!is_array($data) || count($data) === 0) {
            return $this->getDefaultDetailedAnalysis();
        }

        // Pangker (First 10 questions) - Soal 1-10
        $pangker = array_slice($data, 0, 10);
        $pangkerCorrect = $this->countCorrectAnswers($pangker);
        $pangkerScore = $pangkerCorrect;
        
        // Janker (Middle 30 questions) - Soal 11-40
        $janker = array_slice($data, 10, 30);
        $jankerCorrect = $this->countCorrectAnswers($janker);
        $jankerScore = $jankerCorrect;
        
        // Tiangker (Last 10 questions) - Soal 41-50
        $tiangker = array_slice($data, 40, 10);
        $tiangkerCorrect = $this->countCorrectAnswers($tiangker);
        $tiangkerScore = $tiangkerCorrect;
        
        // Y(0) - First question performance
        $y0 = isset($data[0]) && ($data[0]['is_correct'] ?? false) ? 1 : 0;
        
        // Y(50) - Last question performance  
        $lastIndex = count($data) - 1;
        $y50 = isset($data[$lastIndex]) && ($data[$lastIndex]['is_correct'] ?? false) ? 1 : 0;
        
        // Y(50) - Y(0) - Performance difference
        $y50_minus_y0 = $y50 - $y0;
        
        // Calculate factors
        $speedFactor = $this->calculateSpeedFactor();
        $rhythmFactor = $this->calculateRhythmFactor();
        $ausdeurFactor = $this->calculateAusdeurFactor();
        
        // Additional metrics
        $accuracyRate = $this->calculateAccuracyRate();
        $consistencyRate = $this->calculateConsistencyRate();
        $stabilityRate = $this->calculateStabilityRate();
        $enduranceRate = $this->calculateEnduranceRate();

        // Rentang aktual per 10 soal untuk grafik trend performa
        $buckets10 = [
            $pangkerScore,
            $this->countCorrectAnswers(array_slice($data, 10, 10)),
            $this->countCorrectAnswers(array_slice($data, 20, 10)),
            $this->countCorrectAnswers(array_slice($data, 30, 10)),
            $tiangkerScore,
        ];

        // Kuartal aktual (1-12, 13-25, 26-38, 39-50)
        $q1 = array_slice($data, 0, 12);
        $q2 = array_slice($data, 12, 13);
        $q3 = array_slice($data, 25, 13);
        $q4 = array_slice($data, 38, 12);
        $quarters = [
            ['range' => '1-12', 'label' => 'Adaptasi', 'color' => 'primary', 'score' => $this->countCorrectAnswers($q1), 'total' => max(1, count($q1))],
            ['range' => '13-25', 'label' => 'Stabilisasi', 'color' => 'info', 'score' => $this->countCorrectAnswers($q2), 'total' => max(1, count($q2))],
            ['range' => '26-38', 'label' => 'Optimal', 'color' => 'success', 'score' => $this->countCorrectAnswers($q3), 'total' => max(1, count($q3))],
            ['range' => '39-50', 'label' => 'Ketahanan', 'color' => 'warning', 'score' => $this->countCorrectAnswers($q4), 'total' => max(1, count($q4))],
        ];

        return [
            'calc_version' => 3,
            'pangker' => $pangkerScore,
            'janker' => $jankerScore,
            'tiangker' => $tiangkerScore,
            'buckets_10' => $buckets10,
            'quarters' => $quarters,
            'y0' => $y0,
            'y50' => $y50,
            'y50_minus_y0' => $y50_minus_y0,
            'speed_factor' => $speedFactor,
            'rhythm_factor' => $rhythmFactor,
            'ausdeur_factor' => $ausdeurFactor,
            'accuracy_rate' => $accuracyRate,
            'consistency_rate' => $consistencyRate,
            'stability_rate' => $stabilityRate,
            'endurance_rate' => $enduranceRate,
            'section_analysis' => [
                'pangker_percentage' => $pangkerScore > 0 ? round(($pangkerScore / 10) * 100, 2) : 0,
                'janker_percentage' => $jankerScore > 0 ? round(($jankerScore / 30) * 100, 2) : 0,
                'tiangker_percentage' => $tiangkerScore > 0 ? round(($tiangkerScore / 10) * 100, 2) : 0
            ],
            'scoring_dummy' => app(\App\Services\TestScoringService::class)->kraepelin($this),
        ];
    }

    private function countCorrectAnswers($questions)
    {
        if (!is_array($questions)) return 0;
        
        $correct = 0;
        foreach ($questions as $question) {
            if (($question['is_correct'] ?? false) && !($question['skipped'] ?? false)) {
                $correct++;
            }
        }
        return $correct;
    }

    private function calculateSpeedFactor()
    {
        $attempted = (int) $this->correct_answers + (int) $this->wrong_answers;
        $timeInMinutes = $this->completion_time / 60;

        if ($attempted > 0 && $timeInMinutes > 0) {
            return round($attempted / $timeInMinutes, 2);
        }

        return 0;
    }

    private function calculateRhythmFactor()
    {
        $attempted = (int) $this->correct_answers + (int) $this->wrong_answers;
        $data = $this->test_data;
        if ($attempted === 0 || !is_array($data) || count($data) < 2) {
            return 0;
        }

        $responseTimes = [];
        foreach ($data as $item) {
            $isAnswered = !($item['skipped'] ?? false) && ($item['user_answer'] ?? null) !== null;
            if ($isAnswered && isset($item['time_taken']) && $item['time_taken'] !== null) {
                $responseTimes[] = (float) $item['time_taken'];
            }
        }

        if (count($responseTimes) < 2) {
            return 0;
        }

        // Hitung variasi waktu respons
        $mean = array_sum($responseTimes) / count($responseTimes);
        $variance = 0;
        foreach ($responseTimes as $time) {
            $variance += pow($time - $mean, 2);
        }
        $variance /= count($responseTimes);
        $stdDev = sqrt($variance);

        // Rhythm factor: semakin kecil stdDev, semakin baik (mendekati 100)
        $rhythmFactor = max(0, 100 - ($stdDev * 5));
        return round($rhythmFactor, 2);
    }

    private function calculateAusdeurFactor()
    {
        $data = $this->test_data;
        if (!is_array($data) || count($data) < 4) {
            return 100;
        }

        $firstHalf = array_slice($data, 0, 25);
        $secondHalf = array_slice($data, 25);

        $firstHalfCorrect = $this->countCorrectAnswers($firstHalf);
        $secondHalfCorrect = $this->countCorrectAnswers($secondHalf);

        if ($firstHalfCorrect > 0) {
            $enduranceRatio = ($secondHalfCorrect / $firstHalfCorrect) * 100;
            return round(min(150, max(0, $enduranceRatio)), 2);
        }

        return $secondHalfCorrect > 0 ? 100 : 0;
    }

    private function calculateAccuracyRate()
    {
        $attempted = $this->correct_answers + $this->wrong_answers;
        if ($attempted > 0) {
            $accuracy = ($this->correct_answers / $attempted) * 100;
            return round($accuracy, 2);
        }
        return 0;
    }

    private function calculateConsistencyRate()
    {
        $attempted = (int) $this->correct_answers + (int) $this->wrong_answers;
        $data = $this->test_data;
        if ($attempted === 0 || !is_array($data) || count($data) < 5) {
            return 0;
        }

        // Group by 5 questions
        $groupScores = [];
        $groupSize = 5;

        for ($i = 0; $i < count($data); $i += $groupSize) {
            $group = array_slice($data, $i, $groupSize);
            $groupScore = $this->countCorrectAnswers($group);
            $groupScores[] = $groupScore;
        }

        if (count($groupScores) > 1) {
            $mean = array_sum($groupScores) / count($groupScores);
            if ($mean == 0) {
                return 0;
            }

            $variance = 0;
            foreach ($groupScores as $score) {
                $variance += pow($score - $mean, 2);
            }
            $variance /= count($groupScores);
            $stdDev = sqrt($variance);

            $consistency = max(0, 100 - ($stdDev / $mean * 100));
            return round($consistency, 2);
        }

        return 0;
    }

    private function calculateStabilityRate()
    {
        $attempted = (int) $this->correct_answers + (int) $this->wrong_answers;
        $data = $this->test_data;
        if ($attempted === 0 || !is_array($data) || count($data) < 10) {
            return 0;
        }

        $quarters = array_chunk($data, ceil(count($data) / 4));
        $quarterScores = [];

        foreach ($quarters as $quarter) {
            $quarterScores[] = $this->countCorrectAnswers($quarter);
        }

        if (count($quarterScores) > 1) {
            $maxScore = max($quarterScores);
            $minScore = min($quarterScores);

            if ($maxScore > 0) {
                $stability = (1 - (($maxScore - $minScore) / $maxScore)) * 100;
                return round(max(0, $stability), 2);
            }
        }

        return 0;
    }

    private function calculateEnduranceRate()
    {
        $data = $this->test_data;
        if (!is_array($data) || count($data) < 4) {
            return 100;
        }

        $firstQuarter = array_slice($data, 0, floor(count($data) / 4));
        $lastQuarter = array_slice($data, -floor(count($data) / 4));

        $firstScore = $this->countCorrectAnswers($firstQuarter);
        $lastScore = $this->countCorrectAnswers($lastQuarter);

        if ($firstScore > 0) {
            $endurance = ($lastScore / $firstScore) * 100;
            return round(min(200, max(0, $endurance)), 2);
        }

        return $lastScore > 0 ? 100 : 0;
    }

    private function calculateConsistency()
    {
        return $this->calculateConsistencyRate();
    }

    private function calculateFatigueIndex()
    {
        $data = $this->test_data;
        if (!is_array($data) || count($data) < 4) {
            return 0;
        }
        
        $firstHalf = array_slice($data, 0, floor(count($data) / 2));
        $secondHalf = array_slice($data, floor(count($data) / 2));
        
        $firstScores = array_column($firstHalf, 'score');
        $secondScores = array_column($secondHalf, 'score');
        
        $firstAvg = count($firstScores) > 0 ? array_sum($firstScores) / count($firstScores) : 0;
        $secondAvg = count($secondScores) > 0 ? array_sum($secondScores) / count($secondScores) : 0;
        
        if ($firstAvg == 0) return 0;
        
        $fatigueIndex = max(0, (($firstAvg - $secondAvg) / $firstAvg) * 100);
        return round($fatigueIndex, 2);
    }

    private function calculateCompositePerformance(
        float $accuracy,
        float $speed,
        float $consistency,
        float $ausdeur,
        float $completionRate,
        int $correctAnswers,
        int $totalQuestions,
        bool $hasAttempts
    ): array {
        if (!$hasAttempts) {
            return [
                'score' => 0.0,
                'level' => 'Belum Ada Jawaban',
                'breakdown' => [
                    'score_rate' => 0.0,
                    'accuracy' => 0.0,
                    'speed_score' => 0.0,
                    'consistency' => 0.0,
                    'endurance' => 0.0,
                ],
            ];
        }

        $scoreRate = $totalQuestions > 0
            ? min(100.0, max(0.0, ($correctAnswers / $totalQuestions) * 100))
            : 0.0;
        $speedScore = min(100.0, max(0.0, ($speed / 25.0) * 100));
        $enduranceScore = min(100.0, max(0.0, $ausdeur));

        $composite = round(
            (0.30 * $scoreRate)
            + (0.25 * $accuracy)
            + (0.20 * $speedScore)
            + (0.15 * $consistency)
            + (0.10 * $enduranceScore),
            1
        );

        $level = match (true) {
            $composite >= 85.0 => 'Sangat Baik',
            $composite >= 70.0 => 'Baik',
            $composite >= 55.0 => 'Cukup',
            $composite >= 40.0 => 'Kurang',
            default => 'Perlu Perbaikan',
        };

        // Pengaman keterisian agar peserta yang hanya menjawab sedikit soal tidak mendapat kategori tinggi
        $rankOrder = [
            'Perlu Perbaikan' => 1,
            'Kurang' => 2,
            'Cukup' => 3,
            'Baik' => 4,
            'Sangat Baik' => 5,
        ];

        if ($completionRate < 20.0 && $rankOrder[$level] > $rankOrder['Kurang']) {
            $level = 'Kurang';
        } elseif ($completionRate < 50.0 && $rankOrder[$level] > $rankOrder['Cukup']) {
            $level = 'Cukup';
        }

        return [
            'score' => $composite,
            'level' => $level,
            'breakdown' => [
                'score_rate' => round($scoreRate, 1),
                'accuracy' => round($accuracy, 1),
                'speed_score' => round($speedScore, 1),
                'consistency' => round($consistency, 1),
                'endurance' => round($enduranceScore, 1),
            ],
        ];
    }

    private function buildEvaluationSummary(bool $hasAttempts, array $m): array
    {
        if (!$hasAttempts) {
            return [
                'strengths' => [],
                'improvements' => ['Peserta belum menjawab satu soal pun pada Tes Kraepelin ini.'],
                'recommendation' => 'Belum ada data pengerjaan yang cukup untuk mengevaluasi performa kandidat. Pertimbangkan penjadwalan ulang bila diperlukan.',
            ];
        }

        $strengths = [];
        if ($m['accuracy'] >= 85) {
            $strengths[] = 'Tingkat ketelitian tinggi (akurasi ' . number_format($m['accuracy'], 1, ',', '.') . '%)';
        } elseif ($m['accuracy'] >= 75) {
            $strengths[] = 'Ketelitian cukup terjaga (akurasi ' . number_format($m['accuracy'], 1, ',', '.') . '%)';
        }

        $isCol = !empty($m['is_column_format']);
        $highSpeed = $isCol ? 48 : 22;
        $medSpeed = $isCol ? 32 : 15;
        if ($m['speed'] >= $highSpeed) {
            $strengths[] = 'Kecepatan kerja tinggi (' . number_format($m['speed'], 1, ',', '.') . ' soal/menit)';
        } elseif ($m['speed'] >= $medSpeed) {
            $strengths[] = 'Kecepatan kerja memadai (' . number_format($m['speed'], 1, ',', '.') . ' soal/menit)';
        }

        if ($m['consistency'] >= 80) {
            $strengths[] = 'Konsistensi performa stabil (' . number_format($m['consistency'], 1, ',', '.') . '%)';
        }

        if ($m['ausdeur'] >= 85) {
            $strengths[] = 'Daya tahan kerja terjaga hingga paruh akhir (' . number_format($m['ausdeur'], 1, ',', '.') . '%)';
        }

        if ($m['fatigue'] <= 10 && $m['correct'] > 0) {
            $strengths[] = 'Tingkat kelelahan rendah (' . number_format($m['fatigue'], 1, ',', '.') . '%)';
        }

        if ($m['completion_rate'] >= 90) {
            $unit = !empty($m['is_column_format']) ? 'kolom' : 'soal';
            $strengths[] = "Menyelesaikan hampir seluruh {$unit} ({$m['attempted']}/{$m['total_questions']} {$unit})";
        }

        if ($m['y50_minus_y0'] > 0) {
            $strengths[] = 'Ketepatan meningkat pada akhir tes dibanding awal tes';
        }

        if (empty($strengths)) {
            $candidates = [
                'Ketelitian (Akurasi)' => ['score' => $m['accuracy'], 'text' => number_format($m['accuracy'], 1, ',', '.') . '%'],
                'Kecepatan Kerja' => ['score' => min(100, ($m['speed'] / ($isCol ? 64 : 25)) * 100), 'text' => number_format($m['speed'], 1, ',', '.') . ' soal/menit'],
                'Konsistensi' => ['score' => $m['consistency'], 'text' => number_format($m['consistency'], 1, ',', '.') . '%'],
                'Daya Tahan' => ['score' => min(100, $m['ausdeur']), 'text' => number_format($m['ausdeur'], 1, ',', '.') . '%'],
            ];
            uasort($candidates, fn ($a, $b) => $b['score'] <=> $a['score']);
            $bestLabel = array_key_first($candidates);
            $strengths[] = "Aspek paling menonjol saat ini berada pada {$bestLabel} ({$candidates[$bestLabel]['text']})";
        }

        $improvements = [];
        $focusAreas = [];

        if ($m['completion_rate'] < 80) {
            $unit = !empty($m['is_column_format']) ? 'kolom aktif' : 'soal dikerjakan';
            $improvements[] = "Kelengkapan pengerjaan masih terbatas ({$m['attempted']}/{$m['total_questions']} {$unit}, {$m['skipped']} terlewat)";
            $focusAreas[] = 'kelengkapan pengerjaan tes';
        }

        if ($m['accuracy'] < 75) {
            $improvements[] = 'Ketelitian perlu ditingkatkan (akurasi ' . number_format($m['accuracy'], 1, ',', '.') . "%, {$m['wrong']} salah)";
            $focusAreas[] = 'ketelitian dan akurasi';
        }

        $minSpeed = !empty($m['is_column_format']) ? 32 : 15;
        if ($m['speed'] < $minSpeed) {
            $improvements[] = 'Kecepatan kerja masih lambat (' . number_format($m['speed'], 1, ',', '.') . ' soal/menit)';
            $focusAreas[] = 'kecepatan pengerjaan';
        }

        if ($m['consistency'] < 70) {
            $improvements[] = 'Konsistensi hasil antar kelompok soal masih fluktuatif (' . number_format($m['consistency'], 1, ',', '.') . '%)';
            $focusAreas[] = 'konsistensi ritme kerja';
        }

        if ($m['ausdeur'] < 70) {
            $improvements[] = 'Daya tahan kerja menurun di paruh akhir tes (' . number_format($m['ausdeur'], 1, ',', '.') . '%)';
            $focusAreas[] = 'ketahanan kerja';
        }

        if ($m['fatigue'] > 20) {
            $improvements[] = 'Indeks kelelahan cukup tinggi (' . number_format($m['fatigue'], 1, ',', '.') . '%)';
            $focusAreas[] = 'pengelolaan kelelahan';
        }

        if ($m['y50_minus_y0'] < 0) {
            $improvements[] = 'Ketepatan pada bagian akhir menurun dibanding awal tes';
        }

        if (empty($improvements)) {
            $improvements[] = 'Pertahankan kestabilan kecepatan dan ketelitian pada beban kerja berdurasi lebih panjang.';
        }

        $scoreText = number_format($m['performance_score'], 1, ',', '.');
        $topFocus = array_slice(array_values(array_unique($focusAreas)), 0, 2);
        $focusSentence = !empty($topFocus) ? ' Fokus pengembangan utama: ' . implode(' dan ', $topFocus) . '.' : '';

        $recommendation = match ($m['performance_level']) {
            'Sangat Baik' => "Kandidat menunjukkan performa komposit sangat baik (skor {$scoreText}/100) dengan keseimbangan ketelitian, kecepatan, dan daya tahan. Sangat direkomendasikan untuk posisi dengan tuntutan target cepat dan ketelitian tinggi.",
            'Baik' => "Kandidat menunjukkan performa yang baik (skor {$scoreText}/100) dan siap menangani beban kerja operasional standar." . ($focusSentence ?: ' Pertahankan konsistensi ritme pada tekanan kerja tinggi.'),
            'Cukup' => "Kandidat menunjukkan performa yang cukup (skor {$scoreText}/100) namun masih memerlukan pendampingan atau latihan adaptasi untuk tugas bertekanan tinggi." . $focusSentence,
            'Kurang' => "Kandidat berada pada kategori kurang (skor {$scoreText}/100) dan memerlukan pembinaan terstruktur sebelum menangani pekerjaan hitungan atau administratif berulang secara mandiri." . $focusSentence,
            default => "Kandidat memerlukan pelatihan intensif dan evaluasi ulang (skor {$scoreText}/100) sebelum ditempatkan pada posisi yang menuntut kecepatan serta ketelitian kerja tinggi." . $focusSentence,
        };

        return [
            'strengths' => $strengths,
            'improvements' => $improvements,
            'recommendation' => $recommendation,
        ];
    }

    private function getDefaultDetailedAnalysis()
    {
        return [
            'calc_version' => 3,
            'pangker' => 0,
            'janker' => 0,
            'tiangker' => 0,
            'buckets_10' => [0, 0, 0, 0, 0],
            'quarters' => [
                ['range' => '1-12', 'label' => 'Adaptasi', 'color' => 'primary', 'score' => 0, 'total' => 12],
                ['range' => '13-25', 'label' => 'Stabilisasi', 'color' => 'info', 'score' => 0, 'total' => 13],
                ['range' => '26-38', 'label' => 'Optimal', 'color' => 'success', 'score' => 0, 'total' => 13],
                ['range' => '39-50', 'label' => 'Ketahanan', 'color' => 'warning', 'score' => 0, 'total' => 12],
            ],
            'y0' => 0,
            'y50' => 0,
            'y50_minus_y0' => 0,
            'speed_factor' => 0,
            'rhythm_factor' => 0,
            'ausdeur_factor' => 0,
            'accuracy_rate' => 0,
            'consistency_rate' => 0,
            'stability_rate' => 0,
            'endurance_rate' => 0,
            'section_analysis' => [
                'pangker_percentage' => 0,
                'janker_percentage' => 0,
                'tiangker_percentage' => 0
            ]
        ];
    }

    // Method untuk memastikan analisis sudah dihitung
    public function ensureAnalysisCalculated()
    {
        $expectedVersion = $this->isColumnFormat() ? 4 : 3;
        $needsRecalc = empty($this->analysis_results)
            || empty($this->detailed_analysis)
            || (($this->detailed_analysis['calc_version'] ?? 0) < $expectedVersion)
            || !array_key_exists('has_attempts', $this->analysis_results ?? [])
            || !array_key_exists('performance_score', $this->analysis_results ?? [])
            || !array_key_exists('evaluation', $this->analysis_results ?? []);

        if ($needsRecalc) {
            $this->calculateAnalysis();
            $this->refresh();
        }
        return $this;
    }

    // Validasi data tes dengan perhitungan ulang yang lebih akurat
    public function validateTestData()
    {
        $correctCount = 0;
        $wrongCount = 0;
        $skippedCount = 0;
        $totalScore = 0;

        if ($this->isColumnFormat()) {
            foreach ($this->test_data['columns'] as $col) {
                $items = $col['items'] ?? [];
                $maxRow = -1;
                foreach ($items as $idx => $item) {
                    if (($item['user_answer'] ?? null) !== null && $item['user_answer'] !== '') {
                        $maxRow = max($maxRow, (int) $idx);
                    }
                }
                foreach ($items as $idx => $item) {
                    $ans = $item['user_answer'] ?? null;
                    if ($ans === null || $ans === '') {
                        if ($idx < $maxRow) {
                            $skippedCount++;
                        }
                    } elseif (!empty($item['is_correct'])) {
                        $correctCount++;
                        $totalScore++;
                    } else {
                        $wrongCount++;
                    }
                }
            }
        } else {
            $testData = is_array($this->test_data) ? $this->test_data : [];

            foreach ($testData as $question) {
                $userAnswer = $question['user_answer'] ?? null;
                $isCorrect = (bool) ($question['is_correct'] ?? false);
                $skipped = (bool) ($question['skipped'] ?? false);

                // Soal yang tidak memiliki jawaban (null) dihitung sebagai dilewati, bukan salah
                if ($skipped || $userAnswer === null) {
                    $skippedCount++;
                } elseif ($isCorrect) {
                    $correctCount++;
                    $totalScore++;
                } else {
                    $wrongCount++;
                }
            }
        }

        $match = ($correctCount == $this->correct_answers &&
                 $wrongCount == $this->wrong_answers &&
                 $skippedCount == $this->skipped_answers &&
                 $totalScore == $this->total_score);

        if (!$match) {
            \Log::warning("DATA MISMATCH DETECTED for KraeplinTest ID {$this->id}");
        }

        return [
            'calculated_correct' => $correctCount,
            'calculated_wrong' => $wrongCount,
            'calculated_skipped' => $skippedCount,
            'calculated_score' => $totalScore,
            'stored_correct' => $this->correct_answers,
            'stored_wrong' => $this->wrong_answers,
            'stored_skipped' => $this->skipped_answers,
            'stored_score' => $this->total_score,
            'match' => $match
        ];
    }

    // Method untuk memperbaiki data yang tidak konsisten
    public function fixInconsistentData()
    {
        $validation = $this->validateTestData();

        if (!$validation['match']) {
            \Log::warning("Fixing inconsistent data for test ID: " . $this->id);

            $normalizedData = is_array($this->test_data) ? $this->test_data : [];
            if (!$this->isColumnFormat()) {
                foreach ($normalizedData as $idx => $item) {
                    if (($item['user_answer'] ?? null) === null && !($item['skipped'] ?? false)) {
                        $normalizedData[$idx]['skipped'] = true;
                        $normalizedData[$idx]['is_correct'] = false;
                        $normalizedData[$idx]['score'] = 0;
                    }
                }
            }

            $this->update([
                'test_data' => $normalizedData,
                'correct_answers' => $validation['calculated_correct'],
                'wrong_answers' => $validation['calculated_wrong'],
                'skipped_answers' => $validation['calculated_skipped'],
                'total_score' => $validation['calculated_score']
            ]);

            $this->calculateAnalysis();
        }

        return $this;
    }

}