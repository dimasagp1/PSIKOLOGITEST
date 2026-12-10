<?php

namespace App\Services;

use App\Models\KraeplinTest;

class TestScoringService
{
    public function score(string $testType, array $answers, $questions): array
    {
        return match ($testType) {
            'disc' => $this->disc($answers, $questions),
            'papi' => $this->papi($answers, $questions),
            'msdt' => $this->msdt($answers, $questions),
            default => [
                'final_score' => null,
                'interpretation' => 'Skoring untuk tes ini belum tersedia.',
            ],
        };
    }

    public function meta(): array
    {
        return [
            'norm_version' => config('scoring.version'),
            'norm_group' => config('scoring.norm_group'),
            'status' => config('scoring.disclaimer'),
        ];
    }

    public function disc(array $answers, $questions): array
    {
        $most = ['D' => 0, 'I' => 0, 'S' => 0, 'C' => 0];
        $least = ['D' => 0, 'I' => 0, 'S' => 0, 'C' => 0];
        $indexed = $questions->keyBy('question_number');

        foreach ($answers as $number => $choice) {
            $question = $indexed->get((int) $number);

            if (!$question || !is_array($choice)) {
                continue;
            }

            $mappingP = $this->mapping($question->dimension_p);
            $mappingK = $this->mapping($question->dimension_k);

            if (isset($choice['p'])) {
                $trait = $mappingP[(string) $choice['p']] ?? null;
                if (array_key_exists($trait, $most)) {
                    $most[$trait]++;
                }
            }

            if (isset($choice['k'])) {
                $trait = $mappingK[(string) $choice['k']] ?? null;
                if (array_key_exists($trait, $least)) {
                    $least[$trait]++;
                }
            }
        }

        $change = [];
        $positionMost = [];
        $positionLeast = [];
        $positionChange = [];

        foreach (array_keys(config('scoring.disc.traits')) as $trait) {
            $change[$trait] = $most[$trait] - $least[$trait];
            $positionMost[$trait] = round($most[$trait] * 2 / 3 - 8, 1);
            $positionLeast[$trait] = round($least[$trait] * 2 / 3 - 8, 1);
            $positionChange[$trait] = round($change[$trait] / 3, 1);
        }

        return [
            'final_score' => [
                'most' => $most,
                'least' => $least,
                'change' => $change,
                'position_most' => $positionMost,
                'position_least' => $positionLeast,
                'position_change' => $positionChange,
                'meta' => $this->meta(),
            ],
            'interpretation' => config('scoring.disc.interpretation'),
        ];
    }

    public function papi(array $answers, $questions): array
    {
        $roles = config('scoring.papi.role');
        $needs = config('scoring.papi.need');
        $scores = array_fill_keys(array_merge(array_keys($roles), array_keys($needs)), 0);
        $indexed = $questions->keyBy('question_number');

        foreach ($answers as $number => $choice) {
            $question = $indexed->get((int) $number);

            if (!$question) {
                continue;
            }

            if ($choice === 'a') {
                $dimension = $question->dimension_a;
            } elseif ($choice === 'b') {
                $dimension = $question->dimension_b;
            } else {
                continue;
            }

            if ($dimension && array_key_exists($dimension, $scores)) {
                $scores[$dimension]++;
            }
        }

        $roleScores = array_intersect_key($scores, $roles);
        $needScores = array_intersect_key($scores, $needs);

        return [
            'final_score' => [
                'role' => $roleScores,
                'need' => $needScores,
                'role_total' => array_sum($roleScores),
                'need_total' => array_sum($needScores),
                'role_expected' => (int) config('scoring.papi.role_total'),
                'need_expected' => (int) config('scoring.papi.need_total'),
                'max_aspect' => (int) config('scoring.papi.max_aspect'),
                'meta' => $this->meta(),
            ],
            'interpretation' => config('scoring.papi.interpretation'),
        ];
    }

    public function msdt(array $answers, $questions): array
    {
        $letters = config('scoring.msdt.letters');
        $correction = config('scoring.msdt.correction');
        $raw = array_fill(0, 8, 0);

        for ($k = 0; $k < 8; $k++) {
            $rowA = 0;

            for ($column = 0; $column < 8; $column++) {
                $number = 8 * $k + $column + 1;
                if (($answers[$number] ?? null) === 'a') {
                    $rowA++;
                }
            }

            $columnB = 0;

            for ($row = 0; $row < 8; $row++) {
                $number = $k + 1 + 8 * $row;
                if (($answers[$number] ?? null) === 'b') {
                    $columnB++;
                }
            }

            $raw[$k] = $rowA + $columnB + (int) $correction[$k];
        }

        $rawByLetter = array_combine($letters, $raw);
        $toRaw = $raw[2] + $raw[3] + $raw[6] + $raw[7];
        $roRaw = $raw[1] + $raw[3] + $raw[5] + $raw[7];
        $eRaw = $raw[4] + $raw[5] + $raw[6] + $raw[7];

        $toScore = $this->msdtConversion($toRaw);
        $roScore = $this->msdtConversion($roRaw);
        $eScore = $this->msdtConversion($eRaw);
        $threshold = (float) config('scoring.msdt.high_threshold');

        $styleKey = ($toScore > $threshold ? 'T' : 'R')
            . '-' . ($roScore > $threshold ? 'T' : 'R')
            . '-' . ($eScore > $threshold ? 'T' : 'R');

        return [
            'final_score' => [
                'raw' => $rawByLetter,
                'dimensions' => [
                    'TO' => ['raw' => $toRaw, 'score' => $toScore, 'high' => $toScore > $threshold],
                    'RO' => ['raw' => $roRaw, 'score' => $roScore, 'high' => $roScore > $threshold],
                    'E' => ['raw' => $eRaw, 'score' => $eScore, 'high' => $eScore > $threshold],
                ],
                'style' => config('scoring.msdt.styles.' . $styleKey, '-'),
                'style_key' => $styleKey,
                'meta' => $this->meta(),
            ],
            'interpretation' => config('scoring.msdt.interpretation'),
        ];
    }

    public function kraepelin(KraeplinTest $test): array
    {
        if ($test->isColumnFormat()) {
            return $this->kraepelinColumns($test);
        }

        $data = is_array($test->test_data) ? $test->test_data : [];
        $n = count($data);

        if ($n === 0) {
            return [
                'components' => [],
                'series' => [],
                'meta' => $this->meta(),
                'interpretation' => config('scoring.kraeplin.interpretation'),
            ];
        }

        $series = [];
        $attempted = 0;

        foreach ($data as $item) {
            $isAttempted = !($item['skipped'] ?? false) && ($item['user_answer'] ?? null) !== null;
            if ($isAttempted) {
                $attempted++;
            }
            $series[] = ($isAttempted && ($item['is_correct'] ?? false)) ? 1 : 0;
        }

        $sumY = array_sum($series);
        $panker = $sumY / $n;
        $tianker = $n - $sumY;
        $deviation = 0.0;

        foreach ($series as $value) {
            $deviation += abs($value - $panker);
        }

        $janker = $deviation / $n;

        $sumX = 0;
        $sumY2 = 0;
        $sumXY = 0;
        $sumX2 = 0;

        foreach ($series as $index => $value) {
            $x = $index + 1;
            $sumX += $x;
            $sumY2 += $value;
            $sumXY += $x * $value;
            $sumX2 += $x * $x;
        }

        $denominator = ($n * $sumX2) - ($sumX * $sumX);
        $slope = $denominator !== 0
            ? (($n * $sumXY) - ($sumX * $sumY2)) / $denominator
            : 0.0;
        $hanker = $n * $slope;

        $values = [
            'panker' => round($panker, 3),
            'tianker' => $tianker,
            'janker' => round($janker, 3),
            'hanker' => round($hanker, 3),
        ];

        $components = [];
        $hasAttempts = $attempted > 0;

        foreach (config('scoring.kraeplin.components') as $key => $definition) {
            $value = $values[$key];
            $category = $hasAttempts
                ? $this->category($value, $definition['thresholds'])
                : (in_array($key, ['janker', 'hanker'], true) ? 'Tidak dapat dianalisis' : 'Belum ada jawaban');

            $components[$key] = [
                'label' => $definition['label'],
                'description' => $definition['description'],
                'higher_is_better' => $definition['higher_is_better'],
                'value' => $value,
                'category' => $category,
            ];
        }

        return [
            'components' => $components,
            'series' => $series,
            'has_attempts' => $hasAttempts,
            'meta' => $this->meta(),
            'interpretation' => $hasAttempts
                ? config('scoring.kraeplin.interpretation')
                : 'Peserta belum menjawab satu soal pun pada Tes Kraepelin sehingga konsistensi dan ketahanan tidak dapat dianalisis.',
        ];
    }

    private function kraepelinColumns(KraeplinTest $test): array
    {
        $columns = $test->test_data['columns'] ?? [];
        $n = count($columns);

        if ($n === 0) {
            return [
                'is_column_format' => true,
                'components' => [],
                'series' => [],
                'attempted_series' => [],
                'meta' => $this->meta(),
                'interpretation' => config('scoring.kraeplin.interpretation'),
            ];
        }

        $series = [];
        $attemptedSeries = [];
        $wrongTotal = 0;
        $skippedTotal = 0;
        $attempted = 0;

        foreach ($columns as $col) {
            if (!empty($col['items']) && is_array($col['items'])) {
                $c = 0;
                $w = 0;
                $s = 0;
                foreach ($col['items'] as $item) {
                    if (isset($item['user_answer']) && $item['user_answer'] !== null && $item['user_answer'] !== '') {
                        if (!empty($item['is_correct'])) {
                            $c++;
                        } else {
                            $w++;
                        }
                    } elseif (!empty($item['skipped'])) {
                        $s++;
                    }
                }
            } else {
                $c = (int) ($col['correct_count'] ?? 0);
                $w = (int) ($col['wrong_count'] ?? 0);
                $s = (int) ($col['skipped_count'] ?? 0);
            }
            $att = $c + $w;
            $series[] = $c;
            $attemptedSeries[] = $att;
            $wrongTotal += $w;
            $skippedTotal += $s;
            $attempted += $att;
        }

        $sumY = array_sum($series);
        $panker = $sumY / $n;
        $tianker = $wrongTotal + $skippedTotal;

        $deviation = 0.0;
        foreach ($series as $value) {
            $deviation += abs($value - $panker);
        }
        $janker = $deviation / $n;

        $sumX = 0;
        $sumY2 = 0;
        $sumXY = 0;
        $sumX2 = 0;
        foreach ($series as $index => $value) {
            $x = $index + 1;
            $sumX += $x;
            $sumY2 += $value;
            $sumXY += $x * $value;
            $sumX2 += $x * $x;
        }
        $denominator = ($n * $sumX2) - ($sumX * $sumX);
        $slope = $denominator !== 0
            ? (($n * $sumXY) - ($sumX * $sumY2)) / $denominator
            : 0.0;
        $hanker = $n * $slope;

        $values = [
            'panker' => round($panker, 2),
            'tianker' => $tianker,
            'janker' => round($janker, 2),
            'hanker' => round($hanker, 2),
        ];

        $components = [];
        $hasAttempts = $attempted > 0;
        $secondsPerCol = max(1, (int) ($test->test_data['seconds_per_column'] ?? 30));
        $definitions = $secondsPerCol >= 25
            ? config('scoring.kraeplin.column_components', config('scoring.kraeplin.components'))
            : config('scoring.kraeplin.column_components_15s', config('scoring.kraeplin.column_components'));

        foreach ($definitions as $key => $definition) {
            $value = $values[$key];
            $category = $hasAttempts
                ? $this->category($value, $definition['thresholds'])
                : (in_array($key, ['janker', 'hanker'], true) ? 'Tidak dapat dianalisis' : 'Belum ada jawaban');

            $components[$key] = [
                'label' => $definition['label'],
                'description' => $definition['description'],
                'higher_is_better' => $definition['higher_is_better'],
                'value' => $value,
                'category' => $category,
            ];
        }

        return [
            'is_column_format' => true,
            'column_count' => $n,
            'pairs_per_column' => (int) ($test->test_data['pairs_per_column'] ?? 59),
            'seconds_per_column' => $secondsPerCol,
            'components' => $components,
            'series' => $series,
            'attempted_series' => $attemptedSeries,
            'has_attempts' => $hasAttempts,
            'meta' => $this->meta(),
            'interpretation' => $hasAttempts
                ? 'Empat komponen Kraepelin (Panker, Tianker, Janker, dan Hanker) dihitung dari capaian aktual per kolom pada ' . $n . ' lajur vertikal.'
                : 'Peserta belum menjawab satu soal pun pada Tes Kraepelin sehingga konsistensi dan ketahanan tidak dapat dianalisis.',
        ];
    }

    private function msdtConversion(int $raw): float
    {
        foreach (config('scoring.msdt.conversion') as $row) {
            $min = $row['min'] ?? null;
            $max = $row['max'] ?? null;

            if (($min === null || $raw >= $min) && ($max === null || $raw <= $max)) {
                return (float) $row['score'];
            }
        }

        return 0.0;
    }

    private function category(float $value, array $thresholds): string
    {
        foreach ($thresholds as $threshold) {
            if (array_key_exists('min', $threshold) && $threshold['min'] !== null && $value >= $threshold['min']) {
                return $threshold['category'];
            }

            if (array_key_exists('max', $threshold) && $threshold['max'] !== null && $value <= $threshold['max']) {
                return $threshold['category'];
            }
        }

        return $thresholds[array_key_last($thresholds)]['category'] ?? '-';
    }

    public function hasZeroAnswers(string $testType, ?array $scores): bool
    {
        if (empty($scores)) {
            return true;
        }

        if ($testType === 'disc') {
            return array_sum($scores['most'] ?? []) === 0 && array_sum($scores['least'] ?? []) === 0;
        }

        if ($testType === 'papi') {
            return (int) ($scores['role_total'] ?? 0) === 0 && (int) ($scores['need_total'] ?? 0) === 0;
        }

        if ($testType === 'msdt') {
            $raw = $scores['raw'] ?? [];
            if (empty($raw)) {
                return true;
            }

            return array_sum($raw) === array_sum(config('scoring.msdt.correction', []));
        }

        return false;
    }

    public function summarize(string $testType, ?array $scores): string
    {
        if (empty($scores)) {
            return '-';
        }

        if ($testType === 'msdt') {
            if ($this->hasZeroAnswers('msdt', $scores)) {
                return 'Belum ada jawaban (TO 0,0 · RO 0,0 · E 0,0)';
            }

            $style = $scores['style'] ?? '-';
            $dims = $scores['dimensions'] ?? [];
            $to = isset($dims['TO']['score']) ? number_format((float) $dims['TO']['score'], 1, ',', '.') : '-';
            $ro = isset($dims['RO']['score']) ? number_format((float) $dims['RO']['score'], 1, ',', '.') : '-';
            $e = isset($dims['E']['score']) ? number_format((float) $dims['E']['score'], 1, ',', '.') : '-';

            return "{$style} (TO {$to} · RO {$ro} · E {$e})";
        }

        if ($testType === 'disc') {
            if ($this->hasZeroAnswers('disc', $scores)) {
                return 'Belum ada jawaban';
            }

            $most = $scores['most'] ?? [];
            $least = $scores['least'] ?? [];
            arsort($most);
            arsort($least);
            $topMost = array_key_first($most);
            $topLeast = array_key_first($least);

            return ($topMost ? "Most {$topMost} ({$most[$topMost]})" : 'Most -')
                . ' · '
                . ($topLeast ? "Least {$topLeast} ({$least[$topLeast]})" : 'Least -');
        }

        if ($testType === 'papi') {
            $roleTotal = (int) ($scores['role_total'] ?? 0);
            $needTotal = (int) ($scores['need_total'] ?? 0);
            $roleExpected = (int) ($scores['role_expected'] ?? 45);
            $needExpected = (int) ($scores['need_expected'] ?? 45);

            if ($this->hasZeroAnswers('papi', $scores)) {
                return "Belum ada jawaban (Role 0/{$roleExpected} · Need 0/{$needExpected})";
            }

            $all = array_merge($scores['role'] ?? [], $scores['need'] ?? []);
            arsort($all);
            $topCodes = array_slice(array_keys($all), 0, 2);

            return "Role {$roleTotal}/{$roleExpected} · Need {$needTotal}/{$needExpected}"
                . (!empty($topCodes) ? ' · Top: ' . implode(', ', $topCodes) : '');
        }

        return '-';
    }

    public function narrative(string $testType, ?array $scores): ?array
    {
        if (empty($scores)) {
            return null;
        }

        if ($testType === 'disc') {
            $change = $scores['position_change'] ?? [];
            $most = $scores['position_most'] ?? [];
            if (empty($change)) {
                return null;
            }

            if ($this->hasZeroAnswers('disc', $scores)) {
                return [
                    'has_answers' => false,
                    'headline' => 'Belum cukup data jawaban',
                    'summary' => 'Belum ada pilihan Most/Least sehingga profil perilaku DISC belum dapat disimpulkan.',
                ];
            }

            $ordered = $change;
            arsort($ordered);
            $keys = array_keys($ordered);
            $primary = $keys[0] ?? 'D';
            $secondary = $keys[1] ?? null;

            $profile = config("scoring.disc.profiles.{$primary}");
            if (!$profile) {
                return null;
            }

            $headline = $profile['title'];
            if ($secondary && ($ordered[$primary] - $ordered[$secondary]) <= 1.0 && $ordered[$secondary] > 0) {
                $headline .= " (dengan kecenderungan {$secondary})";
            }

            $mostOrdered = $most;
            arsort($mostOrdered);
            $topMost = array_key_first($mostOrdered);

            return [
                'has_answers' => true,
                'headline' => $headline,
                'summary' => $profile['summary'] . ($topMost ? " Pada respons publik (Most), aspek {$topMost} paling menonjol." : ''),
                'strengths' => $profile['strengths'],
                'attention' => $profile['attention'],
            ];
        }

        if ($testType === 'msdt') {
            if ($this->hasZeroAnswers('msdt', $scores)) {
                return [
                    'has_answers' => false,
                    'headline' => 'Belum cukup data jawaban',
                    'summary' => 'Peserta belum mengisi jawaban pada tes MSDT sehingga gaya kepemimpinan belum dapat disimpulkan.',
                ];
            }

            $style = $scores['style'] ?? '-';
            $dims = $scores['dimensions'] ?? [];
            $desc = config("scoring.msdt.style_descriptions.{$style}");

            $highDims = [];
            $lowDims = [];
            foreach (['TO' => 'Orientasi Tugas (TO)', 'RO' => 'Orientasi Relasi (RO)', 'E' => 'Efektivitas (E)'] as $code => $label) {
                if (!empty($dims[$code]['high'])) {
                    $highDims[] = $label;
                } else {
                    $lowDims[] = $label;
                }
            }

            return [
                'has_answers' => true,
                'headline' => "Gaya Kepemimpinan: {$style}",
                'summary' => $desc['summary'] ?? 'Profil kepemimpinan ditentukan dari kombinasi dimensi TO, RO, dan E.',
                'strengths' => $desc['strengths'] ?? '-',
                'attention' => $desc['attention'] ?? '-',
                'high_dims' => $highDims,
                'low_dims' => $lowDims,
            ];
        }

        if ($testType === 'papi') {
            $roleLabels = config('scoring.papi.role', []);
            $needLabels = config('scoring.papi.need', []);
            $allLabels = array_merge($roleLabels, $needLabels);
            $allScores = array_merge($scores['role'] ?? [], $scores['need'] ?? []);

            if (empty($allScores)) {
                return null;
            }

            if ($this->hasZeroAnswers('papi', $scores)) {
                return [
                    'has_answers' => false,
                    'headline' => 'Belum cukup data jawaban',
                    'summary' => 'Peserta belum mengisi jawaban pada tes PAPI Kostick sehingga aspek peran dan kebutuhan dominan belum dapat dianalisis.',
                ];
            }

            $sortedDesc = $allScores;
            arsort($sortedDesc);
            $topHighlights = [];
            foreach ($sortedDesc as $code => $val) {
                if ((int) $val >= 7 || count($topHighlights) < 3) {
                    $topHighlights[] = [
                        'code' => $code,
                        'name' => $allLabels[$code] ?? $code,
                        'score' => (int) $val,
                    ];
                }
                if (count($topHighlights) >= 5) {
                    break;
                }
            }

            $sortedAsc = $allScores;
            asort($sortedAsc);
            $lowHighlights = [];
            foreach ($sortedAsc as $code => $val) {
                if ((int) $val <= 2 || count($lowHighlights) < 3) {
                    $lowHighlights[] = [
                        'code' => $code,
                        'name' => $allLabels[$code] ?? $code,
                        'score' => (int) $val,
                    ];
                }
                if (count($lowHighlights) >= 5) {
                    break;
                }
            }

            $topRole = $scores['role'] ?? [];
            arsort($topRole);
            $topRoleCode = array_key_first($topRole);

            $topNeed = $scores['need'] ?? [];
            arsort($topNeed);
            $topNeedCode = array_key_first($topNeed);

            $roleName = $roleLabels[$topRoleCode] ?? $topRoleCode;
            $needName = $needLabels[$topNeedCode] ?? $topNeedCode;

            return [
                'has_answers' => true,
                'headline' => "Peran Dominan: {$topRoleCode} ({$roleName}) · Kebutuhan Dominan: {$topNeedCode} ({$needName})",
                'summary' => "Kandidat paling menonjol pada peran kerja {$roleName} (skor " . ($topRole[$topRoleCode] ?? 0) . "/9) dengan dorongan kebutuhan utama pada {$needName} (skor " . ($topNeed[$topNeedCode] ?? 0) . "/9).",
                'top_aspects' => $topHighlights,
                'low_aspects' => $lowHighlights,
            ];
        }

        return null;
    }

    private function mapping($value): array
    {
        if (is_array($value)) {
            return $value;
        }

        if (is_string($value)) {
            return json_decode($value, true) ?: [];
        }

        return [];
    }
}
