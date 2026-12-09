<?php

namespace App\Http\Controllers;

use App\Models\PsychologicalQuestion;
use App\Models\PsychologicalTestResult;
use App\Models\TestAssignment;
use App\Models\TestSession;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

abstract class PsychologicalTestController extends Controller
{
    abstract protected function testType(): string;

    abstract protected function viewPrefix(): string;

    /**
     * @return array{final_score: array|null, interpretation: string}
     */
    abstract protected function score(array $answers, $questions): array;

    /**
     * Validasi tambahan per tes. Return pesan error, atau null jika valid.
     */
    protected function validateAnswers(array $answers, $questions): ?string
    {
        return null;
    }

    protected function questions()
    {
        return PsychologicalQuestion::where('test_type', $this->testType())
            ->orderBy('question_number')
            ->get();
    }

    protected function owned(TestAssignment $assignment): bool
    {
        return Auth::id() === $assignment->user_id
            && $assignment->test_type === $this->testType();
    }

    protected function sanitizeAnswers(array $answers, $questions): array
    {
        $validNumbers = $questions->map(fn ($question) => (int) $question->question_number)->all();
        $clean = [];

        foreach ($answers as $number => $value) {
            $number = (int) $number;

            if (!in_array($number, $validNumbers, true)) {
                continue;
            }

            if ($this->testType() === 'disc') {
                if (!is_array($value)) {
                    continue;
                }

                $item = [];
                $most = isset($value['p']) ? (int) $value['p'] : null;
                $least = isset($value['k']) ? (int) $value['k'] : null;

                if (in_array($most, [1, 2, 3, 4], true)) {
                    $item['p'] = $most;
                }
                if (in_array($least, [1, 2, 3, 4], true)) {
                    $item['k'] = $least;
                }

                // Simpan juga array kosong supaya jawaban yang dibatalkan benar-benar terhapus.
                $clean[$number] = $item;

                continue;
            }

            if (in_array($value, ['a', 'b'], true)) {
                $clean[$number] = $value;
            }
        }

        return $clean;
    }

    protected function hasOtherActiveTest(TestAssignment $assignment): bool
    {
        $userId = Auth::id();

        if (TestSession::where('user_id', $userId)->where('is_completed', false)->exists()) {
            return true;
        }

        return PsychologicalTestResult::where('user_id', $userId)
            ->where('status', 'in_progress')
            ->where('test_assignment_id', '!=', $assignment->id)
            ->exists();
    }

    protected function remainingSeconds(PsychologicalTestResult $result): int
    {
        $minutes = (int) config('tests.' . $this->testType() . '.duration_minutes', 30);
        $deadline = $result->started_at->copy()->addMinutes($minutes);

        return max(0, $deadline->getTimestamp() - now()->getTimestamp());
    }

    protected function viewData(TestAssignment $assignment, PsychologicalTestResult $result, $questions, int $remainingSeconds): array
    {
        return [
            'assignment' => $assignment,
            'result' => $result,
            'questions' => $questions,
            'remainingSeconds' => $remainingSeconds,
            'durationMinutes' => (int) config('tests.' . $this->testType() . '.duration_minutes', 30),
            'testType' => $this->testType(),
            'testLabel' => config('tests.' . $this->testType() . '.label', $this->testType()),
            'assignments' => Auth::user()->testAssignments()
                ->where('status', '!=', 'cancelled')
                ->orderByRaw('urutan is null, urutan asc')
                ->get(),
            'currentAssignmentId' => $assignment->id,
        ];
    }

    public function start(TestAssignment $assignment)
    {
        if (!$this->owned($assignment)) {
            abort(404);
        }

        if (!config('tests.' . $this->testType() . '.available')) {
            return redirect()->route('test.index')->with('error', 'Tes ini belum tersedia.');
        }

        if ($assignment->status === 'completed') {
            return redirect()->route('test.' . $this->testType() . '.result', $assignment);
        }

        if ($blocking = $assignment->blockingPreviousAssignment()) {
            return redirect()->route('test.index')
                ->with('error', "Kerjakan {$blocking->label()} (Urutan {$blocking->urutan}) terlebih dahulu sebelum memulai {$assignment->label()}.");
        }

        if ($this->hasOtherActiveTest($assignment)) {
            return redirect()->route('test.index')->with('error', 'Anda masih memiliki tes lain yang belum selesai.');
        }

        $assignment->update([
            'status' => 'in_progress',
            'started_at' => $assignment->started_at ?? now(),
        ]);

        PsychologicalTestResult::firstOrCreate([
            'test_assignment_id' => $assignment->id,
        ], [
            'user_id' => Auth::id(),
            'test_type' => $this->testType(),
            'status' => 'in_progress',
            'validation_status' => 'unvalidated',
            'answers' => [],
            'started_at' => now(),
        ]);

        return redirect()->route('test.' . $this->testType() . '.take', $assignment);
    }

    public function take(TestAssignment $assignment)
    {
        if (!$this->owned($assignment)) {
            abort(404);
        }

        $result = PsychologicalTestResult::where('test_assignment_id', $assignment->id)->firstOrFail();

        if ($result->status === 'completed') {
            return redirect()->route('test.' . $this->testType() . '.result', $assignment);
        }

        return view($this->viewPrefix() . '.take', $this->viewData(
            $assignment,
            $result,
            $this->questions(),
            $this->remainingSeconds($result)
        ));
    }

    public function autosave(Request $request, TestAssignment $assignment)
    {
        if (!$this->owned($assignment)) {
            abort(404);
        }

        $request->validate([
            'answers' => 'present|array',
        ]);

        $result = PsychologicalTestResult::where('test_assignment_id', $assignment->id)->firstOrFail();

        if ($result->status === 'completed') {
            return response()->json(['success' => true, 'completed' => true]);
        }

        $answers = array_replace(
            $result->answers ?? [],
            $this->sanitizeAnswers($request->input('answers', []), $this->questions())
        );

        $result->update(['answers' => $answers]);

        return response()->json(['success' => true]);
    }

    public function submit(Request $request, TestAssignment $assignment)
    {
        if (!$this->owned($assignment)) {
            abort(404);
        }

        $request->validate([
            'answers' => 'present|array',
        ]);

        $questions = $this->questions();
        $incomingAnswers = $request->input('answers', []);

        return \DB::transaction(function () use ($assignment, $questions, $incomingAnswers) {
            $result = PsychologicalTestResult::where('test_assignment_id', $assignment->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($result->status === 'completed') {
                return response()->json([
                    'success' => true,
                    'redirect' => route('test.' . $this->testType() . '.result', $assignment),
                ]);
            }

            $expired = $this->remainingSeconds($result) === 0;
            $answers = array_replace(
                $result->answers ?? [],
                $this->sanitizeAnswers($incomingAnswers, $questions)
            );

            // Saat waktu habis, jawaban tetap dikumpulkan otomatis tanpa validasi tambahan.
            // Validasi P != K hanya dipakai untuk submit manual oleh peserta.
            if (!$expired && ($error = $this->validateAnswers($answers, $questions))) {
                return response()->json([
                    'success' => false,
                    'message' => $error,
                ], 422);
            }

            $calculation = $this->score($answers, $questions);
            $interpretation = $calculation['interpretation'];

            if ($expired) {
                $interpretation = 'Dikumpulkan setelah batas waktu. ' . $interpretation;
            }

            $result->update([
                'answers' => $answers,
                'status' => 'completed',
                'validation_status' => 'unvalidated',
                'final_score' => $calculation['final_score'],
                'interpretation' => $interpretation,
                'completed_at' => now(),
            ]);

            $assignment->update([
                'status' => 'completed',
                'completed_at' => now(),
            ]);

            Auth::user()->refreshTestStatus();

            return response()->json([
                'success' => true,
                'redirect' => route('test.' . $this->testType() . '.result', $assignment),
            ]);
        });
    }

    public function result(TestAssignment $assignment)
    {
        if (!$this->owned($assignment)) {
            abort(404);
        }

        $result = PsychologicalTestResult::where('test_assignment_id', $assignment->id)
            ->where('status', 'completed')
            ->firstOrFail();

        return view($this->viewPrefix() . '.result', $this->viewData(
            $assignment,
            $result,
            $this->questions()->keyBy('question_number'),
            0
        ));
    }
}
