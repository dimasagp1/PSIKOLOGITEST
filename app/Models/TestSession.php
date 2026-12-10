<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class TestSession extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'test_assignment_id',
        'current_test_data',
        'current_position',
        'time_remaining',
        'is_completed',
        'last_question_displayed_at',
        'auto_skip_interval',
        'total_test_time',
    ];

    protected $casts = [
        'current_test_data' => 'array',
        'last_question_displayed_at' => 'datetime',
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
        $data = $this->current_test_data;

        return is_array($data)
            && ($data['format'] ?? null) === 'columns'
            && is_array($data['columns'] ?? null);
    }

    public function columnCount(): int
    {
        if (!$this->isColumnFormat()) {
            return 0;
        }

        return count($this->current_test_data['columns']);
    }

    public function answeredCount(): int
    {
        $data = $this->current_test_data;
        if (!is_array($data)) {
            return 0;
        }

        if ($this->isColumnFormat()) {
            $count = 0;
            foreach ($data['columns'] as $col) {
                foreach ($col['items'] ?? [] as $item) {
                    if (($item['user_answer'] ?? null) !== null && $item['user_answer'] !== '') {
                        $count++;
                    }
                }
            }

            return $count;
        }

        $count = 0;
        foreach ($data as $item) {
            if (!($item['skipped'] ?? false) && ($item['user_answer'] ?? null) !== null) {
                $count++;
            }
        }

        return $count;
    }

    /**
     * Generate classic bottom-to-top Kraepelin column sheet (40 columns x 60 digits = 59 pairs/col, 30s/col)
     * using Linear Congruential Method (LCM): X_{n+1} = (a * X_n + b) mod M.
     */
    public function generateColumnTestData(
        int $columnCount = 40,
        int $digitsPerColumn = 60,
        int $secondsPerColumn = 30
    ): array {
        $columns = [];
        $pairsPerColumn = max(1, $digitsPerColumn - 1);

        // Linear Congruential Method (LCM) parameters for fast, uniform pseudo-random digits 0-9
        $lcmA = 48271;
        $lcmB = 190;
        $lcmM = 2147483647;
        $seed = random_int(1, $lcmM - 1);
        $x = $seed;

        for ($c = 0; $c < $columnCount; $c++) {
            $digits = [];
            for ($r = 0; $r < $digitsPerColumn; $r++) {
                $x = ($lcmA * $x + $lcmB) % $lcmM;
                $digits[] = $x % 10;
            }

            $items = [];
            for ($row = 0; $row < $pairsPerColumn; $row++) {
                $bottom = $digits[$row];
                $top = $digits[$row + 1];
                $items[] = [
                    'row' => $row,
                    'bottom' => $bottom,
                    'top' => $top,
                    'correct_unit' => ($bottom + $top) % 10,
                    'user_answer' => null,
                    'is_correct' => false,
                    'skipped' => false,
                    'answered_at' => null,
                ];
            }

            $columns[] = [
                'index' => $c,
                'digits' => $digits,
                'items' => $items,
                'attempted_count' => 0,
                'correct_count' => 0,
                'wrong_count' => 0,
                'skipped_count' => 0,
            ];
        }

        return [
            'format' => 'columns',
            'generator' => 'LCM',
            'lcm_params' => [
                'a' => $lcmA,
                'b' => $lcmB,
                'm' => $lcmM,
                'seed' => $seed,
            ],
            'direction' => 'bottom_to_top',
            'input_mode' => 'unit_digit',
            'column_count' => $columnCount,
            'rows_per_column' => $digitsPerColumn,
            'pairs_per_column' => $pairsPerColumn,
            'seconds_per_column' => $secondsPerColumn,
            'columns' => $columns,
        ];
    }

    /**
     * Advance active column based on elapsed server time without losing sub-interval remainder.
     * Returns true when all columns have expired.
     */
    public function syncColumnProgress(): bool
    {
        if (!$this->isColumnFormat() || $this->is_completed) {
            return (bool) $this->is_completed;
        }

        $totalCols = $this->columnCount();
        $interval = max(1, (int) ($this->auto_skip_interval ?: 30));

        if (!$this->last_question_displayed_at) {
            $this->last_question_displayed_at = Carbon::now();
            $this->save();

            return false;
        }

        $elapsed = max(0, Carbon::now()->getTimestamp() - $this->last_question_displayed_at->getTimestamp());
        $steps = intdiv($elapsed, $interval);

        if ($steps > 0) {
            $newPosition = min($totalCols, (int) $this->current_position + $steps);
            $this->current_position = $newPosition;
            $this->last_question_displayed_at = $this->last_question_displayed_at->copy()->addSeconds($steps * $interval);
            $this->save();
        }

        return (int) $this->current_position >= $totalCols;
    }

    public function generateTestData($totalQuestions = 50)
    {
        $testData = [];

        for ($i = 0; $i < $totalQuestions; $i++) {
            $num1 = rand(1, 9);
            $num2 = rand(1, 9);
            $correctAnswer = $num1 + $num2;

            $testData[] = [
                'number1' => $num1,
                'number2' => $num2,
                'correct_answer' => $correctAnswer,
                'user_answer' => null,
                'is_correct' => null,
                'time_taken' => null,
                'score' => 0,
                'displayed_at' => null,
                'answered_at' => null,
                'skipped' => false,
            ];
        }

        return $testData;
    }

    public function shouldSkipToNextQuestion()
    {
        if (!$this->last_question_displayed_at) {
            return false;
        }

        $secondsSinceDisplay = Carbon::now()->diffInSeconds($this->last_question_displayed_at);
        return $secondsSinceDisplay >= $this->auto_skip_interval;
    }

    public function getRemainingTimeForCurrentQuestion()
    {
        if (!$this->last_question_displayed_at) {
            return $this->auto_skip_interval;
        }

        $secondsSinceDisplay = max(0, Carbon::now()->getTimestamp() - $this->last_question_displayed_at->getTimestamp());
        $remaining = $this->auto_skip_interval - $secondsSinceDisplay;

        return max(0, $remaining);
    }

    /**
     * Hitung detik berjalan sejak soal/kolom aktif ditampilkan (maksimal sebesar auto_skip_interval).
     */
    public function getElapsedTimeForCurrentQuestion(): int
    {
        if (!$this->last_question_displayed_at) {
            return 0;
        }

        $elapsed = max(0, Carbon::now()->getTimestamp() - $this->last_question_displayed_at->getTimestamp());
        $limit = (int) ($this->auto_skip_interval ?: 15);

        return min($limit, $elapsed);
    }

    // Method untuk mendapatkan soal berikutnya
    public function getNextQuestion()
    {
        $testData = $this->current_test_data;
        if ($this->isColumnFormat()) {
            $columns = $testData['columns'] ?? [];
            return $columns[$this->current_position] ?? null;
        }

        $nextPosition = $this->current_position;

        if ($nextPosition < count($testData)) {
            return $testData[$nextPosition];
        }

        return null;
    }
}
