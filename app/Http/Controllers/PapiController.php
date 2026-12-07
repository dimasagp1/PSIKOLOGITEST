<?php

namespace App\Http\Controllers;

use App\Services\TestScoringService;

class PapiController extends PsychologicalTestController
{
    protected function testType(): string
    {
        return 'papi';
    }

    protected function viewPrefix(): string
    {
        return 'test.papi';
    }

    protected function score(array $answers, $questions): array
    {
        return app(TestScoringService::class)->papi($answers, $questions);
    }
}
