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
        'total_test_time'
    ];

    protected $casts = [
        'current_test_data' => 'array',
        'last_question_displayed_at' => 'datetime'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function assignment()
    {
        return $this->belongsTo(TestAssignment::class, 'test_assignment_id');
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
                'skipped' => false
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
     * Hitung detik berjalan sejak soal aktif ditampilkan (maksimal sebesar auto_skip_interval).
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
        $nextPosition = $this->current_position;
        
        if ($nextPosition < count($testData)) {
            return $testData[$nextPosition];
        }
        
        return null;
    }
}