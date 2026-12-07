<?php

namespace App\Http\Controllers;

use App\Services\TestScoringService;

class DiscController extends PsychologicalTestController
{
    protected function testType(): string
    {
        return 'disc';
    }

    protected function viewPrefix(): string
    {
        return 'test.disc';
    }

    protected function validateAnswers(array $answers, $questions): ?string
    {
        foreach ($answers as $number => $value) {
            if (!is_array($value) || !isset($value['p'], $value['k'])) {
                continue;
            }

            if ((int) $value['p'] === (int) $value['k']) {
                return "Soal nomor {$number}: pernyataan yang sama tidak boleh dipilih sebagai Paling sekaligus Kurang.";
            }
        }

        return null;
    }

    protected function score(array $answers, $questions): array
    {
        return app(TestScoringService::class)->disc($answers, $questions);
    }
}
