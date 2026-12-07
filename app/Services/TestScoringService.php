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

        foreach ($data as $item) {
            $series[] = (!($item['skipped'] ?? false) && ($item['is_correct'] ?? false)) ? 1 : 0;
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

        foreach (config('scoring.kraeplin.components') as $key => $definition) {
            $value = $values[$key];
            $components[$key] = [
                'label' => $definition['label'],
                'description' => $definition['description'],
                'higher_is_better' => $definition['higher_is_better'],
                'value' => $value,
                'category' => $this->category($value, $definition['thresholds']),
            ];
        }

        return [
            'components' => $components,
            'series' => $series,
            'meta' => $this->meta(),
            'interpretation' => config('scoring.kraeplin.interpretation'),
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
