<?php

namespace App\Http\Controllers;

use App\Models\KraeplinTest;
use App\Models\TestSession;
use App\Models\TestAssignment;
use App\Models\PsychologicalTestResult;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class TestController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $assignments = $user->testAssignments()
            ->with(['result', 'kraeplinTest'])
            ->where('status', '!=', 'cancelled')
            ->orderByRaw('urutan is null, urutan asc')
            ->get();

        $activeSession = TestSession::where('user_id', $user->id)
            ->where('is_completed', false)
            ->with('assignment')
            ->first();

        $activePsychological = PsychologicalTestResult::where('user_id', $user->id)
            ->where('status', 'in_progress')
            ->with('assignment')
            ->first();

        $activeAssignment = $activeSession?->assignment ?? $activePsychological?->assignment;

        return view('test.index', compact(
            'assignments',
            'activeSession',
            'activePsychological',
            'activeAssignment'
        ));
    }

    public function startTest(Request $request)
    {
        $request->validate([
            'assignment_id' => 'required|integer',
        ]);

        $user = Auth::user();

        $assignment = TestAssignment::where('id', $request->assignment_id)
            ->where('user_id', $user->id)
            ->where('test_type', 'kraeplin')
            ->whereIn('status', ['assigned', 'in_progress'])
            ->first();

        if (!$assignment || !config('tests.kraeplin.available')) {
            return redirect()->route('test.index')->with('error', 'Tes tidak tersedia atau belum ditugaskan.');
        }

        if ($blocking = $assignment->blockingPreviousAssignment()) {
            return redirect()->route('test.index')
                ->with('error', "Kerjakan {$blocking->label()} (Urutan {$blocking->urutan}) terlebih dahulu sebelum memulai {$assignment->label()}.");
        }

        if (TestSession::where('user_id', $user->id)->where('is_completed', false)->exists()) {
            return redirect()->route('test.index')->with('error', 'Anda masih memiliki tes yang belum selesai.');
        }

        if (PsychologicalTestResult::where('user_id', $user->id)->where('status', 'in_progress')->exists()) {
            return redirect()->route('test.index')->with('error', 'Anda masih memiliki tes lain yang belum selesai.');
        }

        $session = TestSession::create([
            'user_id' => $user->id,
            'test_assignment_id' => $assignment->id,
            'current_test_data' => (new TestSession())->generateTestData(50),
            'current_position' => 0,
            'time_remaining' => 720, // 12 menit
            'is_completed' => false,
            'last_question_displayed_at' => Carbon::now(),
            'auto_skip_interval' => 15, // 15 detik per soal
            'total_test_time' => 720 // 12 menit
        ]);

        $assignment->update([
            'status' => 'in_progress',
            'started_at' => $assignment->started_at ?? now(),
        ]);

        return redirect()->route('test.take');
    }

    private function remainingTotalSeconds(TestSession $session): int
    {
        $totalSeconds = (int) ($session->total_test_time ?: 720);
        $deadline = $session->created_at
            ? $session->created_at->copy()->addSeconds($totalSeconds)
            : now()->addSeconds((int) $session->time_remaining);

        $serverRemaining = max(0, $deadline->getTimestamp() - now()->getTimestamp());

        return min((int) $session->time_remaining, $serverRemaining);
    }

    private function statusUrlForSession(TestSession $session): string
    {
        return $session->test_assignment_id
            ? route('test.kraeplin.result', $session->test_assignment_id)
            : route('test.status');
    }

    private function completedSessionResponse(TestSession $session)
    {
        return response()->json([
            'success' => true,
            'completed' => true,
            'message' => 'Tes berhasil disimpan! Jawaban Anda sudah dikumpulkan.',
            'status_url' => $this->statusUrlForSession($session),
        ]);
    }

    private function latestActiveOrCompletedSession(int $userId): TestSession
    {
        $active = TestSession::where('user_id', $userId)
            ->where('is_completed', false)
            ->latest('id')
            ->first();

        if ($active) {
            return $active;
        }

        return TestSession::where('user_id', $userId)
            ->latest('id')
            ->firstOrFail();
    }

    public function takeTest()
    {
        $user = Auth::user();
        $session = TestSession::where('user_id', $user->id)
            ->where('is_completed', false)
            ->latest('id')
            ->first();

        if (!$session) {
            $completedAssignment = $user->testAssignments()
                ->where('test_type', 'kraeplin')
                ->where('status', 'completed')
                ->latest('completed_at')
                ->first();

            if ($completedAssignment) {
                return redirect()->route('test.kraeplin.result', $completedAssignment);
            }

            return redirect()->route('test.index');
        }

        $remainingTotalSeconds = $this->remainingTotalSeconds($session);

        if ($remainingTotalSeconds <= 0) {
            $this->completeTest($session);
            $session->refresh();

            if ($session->is_completed) {
                return redirect($this->statusUrlForSession($session));
            }

            return redirect()->route('test.index')
                ->with('error', 'Waktu tes sudah habis, namun hasil belum berhasil disimpan. Silakan coba lagi.');
        }

        // Update waktu terakhir soal ditampilkan
        if (!$session->last_question_displayed_at) {
            $session->update([
                'last_question_displayed_at' => Carbon::now()
            ]);
        }

        return view('test.take', compact('session', 'remainingTotalSeconds'));
    }

    public function submitAnswer(Request $request)
    {
        $request->validate([
            'answer' => 'required|integer|min:2|max:18'
        ]);

        $user = Auth::user();
        $session = $this->latestActiveOrCompletedSession($user->id);

        if ($session->is_completed) {
            return $this->completedSessionResponse($session);
        }

        if ($this->remainingTotalSeconds($session) <= 0) {
            return $this->completeTest($session);
        }

        return $this->processAnswer($session, $request->answer);
    }

    public function skipQuestion()
    {
        $user = Auth::user();
        $session = $this->latestActiveOrCompletedSession($user->id);

        if ($session->is_completed) {
            return $this->completedSessionResponse($session);
        }

        if ($this->remainingTotalSeconds($session) <= 0) {
            return $this->completeTest($session);
        }

        return $this->processAnswer($session, null, true);
    }

    private function processAnswer($session, $answer = null, $skipped = false)
    {
        $testData = $session->current_test_data;
        $currentPosition = $session->current_position;
        
        \Log::info("=== PROCESS ANSWER START ===");
        \Log::info("Position: {$currentPosition}, Answer: {$answer}, Skipped: " . ($skipped ? 'Yes' : 'No'));
        
        // Validasi posisi saat ini
        if ($currentPosition >= count($testData)) {
            \Log::info("Position melebihi batas, complete test");
            return $this->completeTest($session);
        }
        
        // Pastikan data soal ada
        if (!isset($testData[$currentPosition])) {
            \Log::error("Data soal tidak ditemukan di posisi: {$currentPosition}");
            return response()->json(['success' => false, 'error' => 'Data soal tidak valid']);
        }
        
        $currentQuestion = $testData[$currentPosition];
        $num1 = $currentQuestion['number1'] ?? '?';
        $num2 = $currentQuestion['number2'] ?? '?';
        $correctAnswer = $currentQuestion['correct_answer'] ?? null;
        
        \Log::info("Soal: {$num1} + {$num2} = {$correctAnswer}");
        
        if ($correctAnswer === null) {
            \Log::error("Correct answer tidak ditemukan untuk soal: {$currentPosition}");
            return response()->json(['success' => false, 'error' => 'Jawaban benar tidak ditemukan']);
        }
        
        // Hitung waktu yang digunakan untuk soal ini
        $timeTaken = $session->getElapsedTimeForCurrentQuestion();
        
        // Update jawaban user dengan logging detail
        if ($skipped) {
            // Soal dilewati
            $testData[$currentPosition]['user_answer'] = null;
            $testData[$currentPosition]['is_correct'] = false;
            $testData[$currentPosition]['score'] = 0;
            $testData[$currentPosition]['skipped'] = true;
            $testData[$currentPosition]['time_taken'] = $timeTaken;
            $testData[$currentPosition]['answered_at'] = now();
            
            \Log::info("RESULT: SKIPPED - Soal {$currentPosition} dilewati, Time: {$timeTaken}s");
        } else {
            // Soal dijawab - PASTIKAN perbandingan benar
            $userAnswer = (int)$answer;
            $correctAnswer = (int)$correctAnswer;
            $isCorrect = ($userAnswer === $correctAnswer);
            
            $testData[$currentPosition]['user_answer'] = $userAnswer;
            $testData[$currentPosition]['is_correct'] = $isCorrect;
            $testData[$currentPosition]['score'] = $isCorrect ? 1 : 0;
            $testData[$currentPosition]['skipped'] = false;
            $testData[$currentPosition]['time_taken'] = $timeTaken;
            $testData[$currentPosition]['answered_at'] = now();
            
            \Log::info("RESULT: ANSWERED - User: {$userAnswer}, Correct: {$correctAnswer}, Is Correct: " . ($isCorrect ? 'YES' : 'NO') . ", Time: {$timeTaken}s");
        }
        
        $testData[$currentPosition]['displayed_at'] = $session->last_question_displayed_at;
            
        // Update session data
        $session->current_test_data = $testData;
        $session->current_position = $currentPosition + 1;
        $session->last_question_displayed_at = Carbon::now();
        
        \Log::info("Session updated - New position: {$session->current_position}");
        
        // Cek apakah tes sudah selesai
        if ($session->current_position >= count($testData)) {
            \Log::info("=== TEST COMPLETED - All questions answered ===");
            return $this->completeTest($session);
        }
        
        // Simpan session
        $session->save();
        
        \Log::info("=== PROCESS ANSWER END ===");
        
        return response()->json([
            'success' => true,
            'next_position' => $session->current_position,
            'progress' => ($session->current_position / count($testData)) * 100,
            'skipped' => $skipped,
            'time_remaining' => $session->time_remaining,
            'show_notification' => false, // Tidak tampilkan notifikasi untuk setiap jawaban
            'next_question_data' => $this->publicQuestionData($testData[$session->current_position] ?? null)
        ]);
    }

    public function checkAutoSkip()
    {
        $user = Auth::user();
        $session = $this->latestActiveOrCompletedSession($user->id);

        if ($session->is_completed) {
            return $this->completedSessionResponse($session);
        }

        $remainingTotalSeconds = $this->remainingTotalSeconds($session);
        if ($remainingTotalSeconds <= 0) {
            \Log::info("Total time expired during checkAutoSkip, completing test");
            return $this->completeTest($session);
        }

        if ($session->shouldSkipToNextQuestion()) {
            \Log::info("Auto-skip triggered for position: " . $session->current_position);
            return $this->processAnswer($session, null, true);
        }

        return response()->json([
            'success' => true,
            'should_skip' => false,
            'remaining_time_for_question' => $session->getRemainingTimeForCurrentQuestion(),
            'total_time_remaining' => $remainingTotalSeconds,
        ]);
    }

    // Method baru untuk selesaikan test manual
    private function publicQuestionData(?array $question): ?array
    {
        if (!$question) {
            return null;
        }

        return [
            'number1' => $question['number1'] ?? null,
            'number2' => $question['number2'] ?? null,
        ];
    }

    public function completeTestManual(Request $request)
    {
        $user = Auth::user();
        $session = $this->latestActiveOrCompletedSession($user->id);

        if ($session->is_completed) {
            return $this->completedSessionResponse($session);
        }

        \Log::info("Manual test completion triggered by user");

        return $this->completeTest($session);
    }

    private function completeTest($session)
    {
        $testData = $session->current_test_data;
        
        $correctAnswers = 0;
        $wrongAnswers = 0;
        $skippedAnswers = 0;
        $totalScore = 0;
        
        \Log::info("=== COMPLETE TEST START ===");
        \Log::info("Total questions: " . count($testData));
        
        // Hitung ulang semua jawaban dengan validasi ketat
        foreach ($testData as $index => $item) {
            $num1 = $item['number1'] ?? '?';
            $num2 = $item['number2'] ?? '?';
            $correct = $item['correct_answer'] ?? '?';
            $userAnswer = $item['user_answer'] ?? null;
            $isCorrect = (bool) ($item['is_correct'] ?? false);
            $skipped = (bool) ($item['skipped'] ?? false);
            $userAnswerLabel = $userAnswer ?? 'NULL';

            // Soal yang belum pernah dijawab (user_answer === null) dicatat sebagai dilewati, bukan salah
            if ($skipped || $userAnswer === null) {
                $testData[$index]['skipped'] = true;
                $testData[$index]['is_correct'] = false;
                $testData[$index]['score'] = 0;
                $skippedAnswers++;
                \Log::info("Soal {$index}: {$num1} + {$num2} = {$correct} | USER: SKIPPED");
            } elseif ($isCorrect) {
                $testData[$index]['skipped'] = false;
                $correctAnswers++;
                $totalScore++;
                \Log::info("Soal {$index}: {$num1} + {$num2} = {$correct} | USER: {$userAnswerLabel} ✅ CORRECT");
            } else {
                $testData[$index]['skipped'] = false;
                $wrongAnswers++;
                \Log::info("Soal {$index}: {$num1} + {$num2} = {$correct} | USER: {$userAnswerLabel} ❌ WRONG");
            }
        }
        
        \Log::info("FINAL COUNT - Correct: {$correctAnswers}, Wrong: {$wrongAnswers}, Skipped: {$skippedAnswers}, Total Score: {$totalScore}");
        
        // Validasi total harus 50
        $totalCalculated = $correctAnswers + $wrongAnswers + $skippedAnswers;
        if ($totalCalculated !== 50) {
            \Log::warning("Total tidak 50! Calculated: {$totalCalculated}. Adjusting...");
            // Adjust skipped answers to make total 50
            $skippedAnswers = 50 - $correctAnswers - $wrongAnswers;
            \Log::info("Adjusted - Correct: {$correctAnswers}, Wrong: {$wrongAnswers}, Skipped: {$skippedAnswers}");
        }
        
        try {
            // Simpan hasil tes dengan transaction & row lock untuk mencegah duplikasi
            \DB::transaction(function () use ($session, $testData, $correctAnswers, $wrongAnswers, $skippedAnswers, $totalScore) {
                $lockedSession = TestSession::where('id', $session->id)->lockForUpdate()->first();
                if (!$lockedSession || $lockedSession->is_completed) {
                    return;
                }

                $totalTestTime = (int) ($lockedSession->total_test_time ?: 720);
                $elapsed = $lockedSession->created_at
                    ? $lockedSession->created_at->diffInSeconds(now())
                    : ($totalTestTime - (int) $lockedSession->time_remaining);
                $completionTime = max(0, min($totalTestTime, (int) $elapsed));

                // Simpan ke KraeplinTest
                $kraeplinTest = KraeplinTest::create([
                    'user_id' => $lockedSession->user_id,
                    'test_assignment_id' => $lockedSession->test_assignment_id,
                    'test_data' => $testData,
                    'total_score' => $totalScore,
                    'correct_answers' => $correctAnswers,
                    'wrong_answers' => $wrongAnswers,
                    'skipped_answers' => $skippedAnswers,
                    'completion_time' => $completionTime,
                    'analysis_results' => [],
                    'detailed_analysis' => []
                ]);

                \Log::info("KraeplinTest created - ID: {$kraeplinTest->id}");

                // Hitung analisis
                $analysis = $kraeplinTest->calculateAnalysis();
                \Log::info("Analysis calculated");

                // Update session sebagai completed
                $lockedSession->time_remaining = max(0, $totalTestTime - $completionTime);
                $lockedSession->is_completed = true;
                $lockedSession->save();

                // Update user status
                $user = $lockedSession->user;
                $user->has_taken_test = true;
                $user->save();

                if ($lockedSession->test_assignment_id) {
                    $assignment = TestAssignment::find($lockedSession->test_assignment_id);

                    if ($assignment) {
                        $assignment->update([
                            'status' => 'completed',
                            'completed_at' => now(),
                        ]);
                    }

                    $user->refreshTestStatus();
                }

                \Log::info("=== COMPLETE TEST END ===");
                \Log::info("User {$user->name} completed test successfully");

                // Validasi data yang disimpan
                $validation = $kraeplinTest->validateTestData();
                \Log::info("Data validation result:", $validation);

                // Log detail untuk debugging
                $this->logTestDetails($kraeplinTest);
            });

            return $this->completedSessionResponse($session);

        } catch (\Exception $e) {
            \Log::error("Error saving test: " . $e->getMessage());
            \Log::error("Stack trace: " . $e->getTraceAsString());
            
            return response()->json([
                'success' => false,
                'error' => 'Gagal menyimpan hasil tes: ' . $e->getMessage()
            ], 500);
        }
    }

    // Method untuk logging detail test
    private function logTestDetails($kraeplinTest)
    {
        \Log::info("=== TEST DETAILS FOR VALIDATION ===");
        \Log::info("Test ID: " . $kraeplinTest->id);
        \Log::info("User ID: " . $kraeplinTest->user_id);
        \Log::info("Correct Answers: " . $kraeplinTest->correct_answers);
        \Log::info("Wrong Answers: " . $kraeplinTest->wrong_answers);
        \Log::info("Skipped Answers: " . $kraeplinTest->skipped_answers);
        \Log::info("Total Score: " . $kraeplinTest->total_score);
        
        $testData = $kraeplinTest->test_data;
        $calculatedCorrect = 0;
        $calculatedWrong = 0;
        $calculatedSkipped = 0;
        
        foreach ($testData as $index => $question) {
            $status = 'UNKNOWN';
            if (($question['skipped'] ?? false) || ($question['user_answer'] ?? null) === null) {
                $calculatedSkipped++;
                $status = 'SKIPPED';
            } elseif ($question['is_correct'] ?? false) {
                $calculatedCorrect++;
                $status = 'CORRECT';
            } else {
                $calculatedWrong++;
                $status = 'WRONG';
            }
            
            \Log::info("Q" . ($index + 1) . ": {$question['number1']} + {$question['number2']} = {$question['correct_answer']} | User: {$question['user_answer']} | {$status}");
        }
        
        \Log::info("CALCULATED - Correct: {$calculatedCorrect}, Wrong: {$calculatedWrong}, Skipped: {$calculatedSkipped}");
        \Log::info("STORED - Correct: {$kraeplinTest->correct_answers}, Wrong: {$kraeplinTest->wrong_answers}, Skipped: {$kraeplinTest->skipped_answers}");
        \Log::info("MATCH: " . ($calculatedCorrect == $kraeplinTest->correct_answers && 
                              $calculatedWrong == $kraeplinTest->wrong_answers && 
                              $calculatedSkipped == $kraeplinTest->skipped_answers ? 'YES' : 'NO'));
    }

    public function updateTime(Request $request)
    {
        $user = Auth::user();
        $session = $this->latestActiveOrCompletedSession($user->id);

        if ($session->is_completed) {
            return $this->completedSessionResponse($session);
        }

        $requested = max(0, (int) $request->input('time_remaining', 0));
        $effectiveRemaining = min($requested, $this->remainingTotalSeconds($session));

        $session->time_remaining = $effectiveRemaining;
        $session->save();

        if ($effectiveRemaining <= 0) {
            \Log::info("Time expired, completing test");
            return $this->completeTest($session);
        }

        return response()->json([
            'success' => true,
            'total_time_remaining' => $effectiveRemaining,
        ]);
    }

    // Method status untuk user (bukan results)
    public function status()
    {
        $user = Auth::user();
        $hasTakenTest = $user->has_taken_test;
        
        // Ambil hasil tes terbaru jika sudah selesai
        $latestTest = null;
        if ($hasTakenTest) {
            $latestTest = KraeplinTest::where('user_id', $user->id)
                ->latest()
                ->first();
                
            if ($latestTest) {
                // Validasi data sebelum ditampilkan
                $validation = $latestTest->validateTestData();
                if (!$validation['match']) {
                    \Log::warning("Data test tidak konsisten untuk user {$user->id}, memperbaiki...");
                    $latestTest->fixInconsistentData();
                    $latestTest->refresh();
                }
            }
        }
        
        $assignments = $user->testAssignments()
            ->with(['result', 'kraeplinTest'])
            ->where('status', '!=', 'cancelled')
            ->orderByRaw('urutan is null, urutan asc')
            ->get();

        $activeSession = TestSession::where('user_id', $user->id)
            ->where('is_completed', false)
            ->first();

        return view('test.status', compact('hasTakenTest', 'latestTest', 'assignments', 'activeSession'));
    }

    public function kraeplinResult(TestAssignment $assignment)
    {
        if ($assignment->user_id !== Auth::id() || $assignment->test_type !== 'kraeplin') {
            abort(404);
        }

        if ($assignment->status !== 'completed') {
            return redirect()->route('test.index')
                ->with('error', 'Tes Kraepelin belum selesai dikerjakan.');
        }

        $kraeplinTest = $assignment->kraeplinTest
            ?? KraeplinTest::where('user_id', Auth::id())->latest()->first();

        if ($kraeplinTest) {
            $kraeplinTest->ensureAnalysisCalculated();
        }

        $assignments = Auth::user()->testAssignments()
            ->where('status', '!=', 'cancelled')
            ->orderByRaw('urutan is null, urutan asc')
            ->get();

        $testLabel = $assignment->label();

        return view('test.kraeplin.result', compact(
            'assignment',
            'kraeplinTest',
            'assignments',
            'testLabel'
        ));
    }
}