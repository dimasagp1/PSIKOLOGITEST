<?php

namespace App\Http\Controllers;

use App\Services\TestScoringService;

class MsdtController extends PsychologicalTestController
{
    protected function testType(): string
    {
        return 'msdt';
    }

    protected function viewPrefix(): string
    {
        return 'test.msdt';
    }

    protected function score(array $answers, $questions): array
    {
        return app(TestScoringService::class)->msdt($answers, $questions);
    }
}
