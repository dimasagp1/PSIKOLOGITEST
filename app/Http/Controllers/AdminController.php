<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\KraeplinTest;
use App\Models\TestSession;
use App\Models\TestAssignment;
use App\Models\PsychologicalQuestion;
use App\Models\PsychologicalTestResult;
use App\Services\TestScoringService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Barryvdh\DomPDF\Facade\Pdf;


class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(function ($request, $next) {
            if (!Auth::check()) {
                return redirect()->route('login');
            }

            $user = Auth::user();
            if (!$user->isAdmin() && !$user->isHR()) {
                abort(403, 'Unauthorized access.');
            }
            
            return $next($request);
        });
    }

    public function dashboard()
    {
        $totalUsers = User::count();
        $totalCandidates = User::where('role', 'user')->count();
        $staffCount = User::whereIn('role', ['admin', 'hr'])->count();
        $candidatesCompletedAny = User::where('role', 'user')->where('has_taken_test', true)->count();
        $candidatesPending = max(0, $totalCandidates - $candidatesCompletedAny);

        $kraeplinCount = KraeplinTest::count();
        $psychCounts = PsychologicalTestResult::where('status', 'completed')
            ->selectRaw('test_type, COUNT(*) as count')
            ->groupBy('test_type')
            ->pluck('count', 'test_type');

        $completedByType = [
            'kraeplin' => $kraeplinCount,
            'disc' => (int) ($psychCounts['disc'] ?? 0),
            'papi' => (int) ($psychCounts['papi'] ?? 0),
            'msdt' => (int) ($psychCounts['msdt'] ?? 0),
        ];

        $totalTests = array_sum($completedByType);
        $todayTests = KraeplinTest::whereDate('created_at', today())->count()
            + PsychologicalTestResult::where('status', 'completed')
                ->whereDate('completed_at', today())
                ->count();

        $inProgressCount = TestAssignment::where('status', 'in_progress')->count();

        $recentTests = KraeplinTest::with('user')
            ->latest()
            ->take(8)
            ->get();

        $recentPsychologicalTests = PsychologicalTestResult::with('user')
            ->where('status', 'completed')
            ->latest('completed_at')
            ->take(8)
            ->get();

        $scoringService = app(TestScoringService::class);
        $questionsByType = collect();
        $psychSummaries = [];
        foreach ($recentPsychologicalTests as $item) {
            $scores = $this->resolvePsychologicalScores($item, $questionsByType, $scoringService);
            $psychSummaries[$item->id] = $scoringService->summarize($item->test_type, $scores['final_score'] ?? null);
        }

        $recentActivities = collect();
        foreach ($recentTests as $test) {
            $test->ensureAnalysisCalculated();
            $accuracy = $test->analysis_results['accuracy'] ?? null;
            $level = $test->analysis_results['performance_level'] ?? null;
            $scorePrefix = $test->isColumnFormat()
                ? $test->correct_answers . ' benar (' . ($test->analysis_results['active_columns'] ?? 0) . '/' . $test->columnCount() . ' kolom)'
                : $test->correct_answers . '/50 benar';
            $recentActivities->push([
                'user' => $test->user,
                'type' => 'kraeplin',
                'label' => config('tests.kraeplin.short', 'Kraepelin'),
                'summary' => $scorePrefix
                    . ($accuracy !== null ? ' · Akurasi ' . number_format((float) $accuracy, 1, ',', '.') . '%' : '')
                    . ($level ? ' · ' . $level : ''),
                'status_label' => $level ?? 'Selesai',
                'completed_at' => $test->created_at,
                'detail_url' => route('admin.results.show', $test),
                'rekap_url' => route('admin.users.results', $test->user),
            ]);
        }

        foreach ($recentPsychologicalTests as $result) {
            $recentActivities->push([
                'user' => $result->user,
                'type' => $result->test_type,
                'label' => config("tests.{$result->test_type}.label", strtoupper($result->test_type)),
                'summary' => $psychSummaries[$result->id] ?? '-',
                'status_label' => 'Selesai',
                'completed_at' => $result->completed_at,
                'detail_url' => route('admin.psychological-results.show', $result),
                'rekap_url' => route('admin.users.results', $result->user),
            ]);
        }

        $recentActivities = $recentActivities
            ->sortByDesc('completed_at')
            ->take(8)
            ->values();

        return view('admin.dashboard', compact(
            'totalUsers',
            'totalCandidates',
            'staffCount',
            'candidatesCompletedAny',
            'candidatesPending',
            'completedByType',
            'totalTests',
            'todayTests',
            'inProgressCount',
            'recentTests',
            'recentPsychologicalTests',
            'psychSummaries',
            'recentActivities'
        ));
    }

    private function requireAdminOnly(): void
    {
        if (!Auth::user()->isAdmin()) {
            abort(403, 'Hanya Admin yang memiliki akses untuk aksi ini.');
        }
    }

    public function users(Request $request)
    {
        $search = trim((string) $request->input('search', ''));
        $role = Auth::user()->isHR() ? 'user' : (string) $request->input('role', '');
        $testStatus = (string) $request->input('test_status', '');

        $users = User::with(['kraeplinTests', 'testAssignments', 'psychologicalTestResults'])
            ->when(Auth::user()->isHR(), function ($query) {
                $query->where('role', 'user');
            })
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->when(Auth::user()->isAdmin() && in_array($role, ['admin', 'hr', 'user'], true), function ($query) use ($role) {
                $query->where('role', $role);
            })
            ->when($testStatus === 'completed', function ($query) {
                $query->where('has_taken_test', true);
            })
            ->when($testStatus === 'not_completed', function ($query) {
                $query->where('has_taken_test', false);
            })
            ->orderByDesc('created_at')
            ->paginate(10)
            ->withQueryString();

        return view('admin.users', compact('users', 'search', 'role', 'testStatus'));
    }


    public function createUser()
    {
        $this->requireAdminOnly();

        return view('admin.create-user');
    }

    public function storeUser(Request $request)
    {
        $this->requireAdminOnly();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:user,hr,admin',
            'phone' => 'nullable|string|max:20',
            'date_of_birth' => 'nullable|date',
            'education' => 'nullable|string|max:255',
            'department' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:500',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'phone' => $request->phone,
            'date_of_birth' => $request->date_of_birth,
            'education' => $request->education,
            'department' => $request->department,
            'address' => $request->address,
        ]);

        return redirect()->route('admin.users')->with('success', 'User berhasil ditambahkan.');
    }

    public function editUser(User $user)
    {
        $this->requireAdminOnly();

        return view('admin.edit-user', compact('user'));
    }

    public function updateUser(Request $request, User $user)
    {
        $this->requireAdminOnly();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'role' => 'required|in:user,hr,admin',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'date_of_birth' => 'nullable|date',
            'education' => 'nullable|string|max:255',
            'department' => 'nullable|string|max:255'
        ]);

        if ($user->id === Auth::id() && $request->role !== 'admin') {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Anda tidak dapat mengubah role akun Anda sendiri.');
        }

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
            'phone' => $request->phone,
            'address' => $request->address,
            'date_of_birth' => $request->date_of_birth,
            'education' => $request->education,
            'department' => $request->department
        ]);

        return redirect()->route('admin.users')->with('success', 'Data user berhasil diperbarui.');
    }

    public function deleteUser(User $user)
    {
        $this->requireAdminOnly();

        if ($user->id === Auth::id()) {
            return redirect()->route('admin.users')
                ->with('error', 'Anda tidak dapat menghapus akun Anda sendiri yang sedang login.');
        }

        // Hapus data tes terkait
        PsychologicalTestResult::where('user_id', $user->id)->delete();
        TestAssignment::where('user_id', $user->id)->delete();
        KraeplinTest::where('user_id', $user->id)->delete();
        TestSession::where('user_id', $user->id)->delete();
        
        // Hapus user
        $user->delete();

        return redirect()->route('admin.users')->with('success', 'User berhasil dihapus.');
    }

    public function resetUserTest(Request $request, User $user)
    {
        $this->requireAdminOnly();

        if ($user->role !== 'user') {
            return redirect()->back()->with('error', 'Hanya data tes peserta yang dapat direset.');
        }

        $availableTypes = ['kraeplin', 'disc', 'papi', 'msdt'];
        $scope = $request->input('scope', 'all');

        $request->validate([
            'scope' => 'nullable|in:all,selected',
            'tests' => 'nullable|array',
            'tests.*' => 'in:' . implode(',', $availableTypes),
        ]);

        $typesToReset = $scope === 'selected'
            ? array_values(array_unique($request->input('tests', [])))
            : $availableTypes;

        if (empty($typesToReset)) {
            return redirect()->back()->with('error', 'Pilih minimal satu tes yang ingin direset.');
        }

        DB::transaction(function () use ($user, $typesToReset) {
            if (in_array('kraeplin', $typesToReset, true)) {
                KraeplinTest::where('user_id', $user->id)->delete();
                TestSession::where('user_id', $user->id)->delete();
            }

            $psychTypes = array_values(array_intersect($typesToReset, ['disc', 'papi', 'msdt']));
            if (!empty($psychTypes)) {
                PsychologicalTestResult::where('user_id', $user->id)
                    ->whereIn('test_type', $psychTypes)
                    ->delete();
            }

            TestAssignment::where('user_id', $user->id)
                ->whereIn('test_type', $typesToReset)
                ->where('status', '!=', 'cancelled')
                ->update([
                    'status' => 'assigned',
                    'started_at' => null,
                    'completed_at' => null,
                ]);

            $user->refreshTestStatus();
        });

        if ($scope === 'selected' && count($typesToReset) < count($availableTypes)) {
            $labels = array_map(
                fn (string $type) => config("tests.{$type}.label", strtoupper($type)),
                $typesToReset
            );

            return redirect()->back()->with('success', 'Data tes (' . implode(', ', $labels) . ') berhasil direset.');
        }

        return redirect()->back()->with('success', 'Seluruh data tes user berhasil direset.');
    }

public function editAssignments(User $user)
    {
        if ($user->role !== 'user') {
            return redirect()->route('admin.users')->with('error', 'Tes hanya dapat ditugaskan ke user.');
        }

        $tests = config('tests');
        $assignments = $user->testAssignments()
            ->where('status', '!=', 'cancelled')
            ->orderByRaw('urutan is null, urutan asc')
            ->get()
            ->keyBy('test_type');

        return view('admin.assign-tests', compact('user', 'tests', 'assignments'));
    }

    public function updateAssignments(Request $request, User $user)
    {
        if ($user->role !== 'user') {
            return redirect()->route('admin.users')->with('error', 'Tes hanya dapat ditugaskan ke user.');
        }

        $available = array_filter(config('tests'), function ($test) {
            return !empty($test['available']);
        });
        $allowed = implode(',', array_keys($available));

        $request->validate([
            'tests' => 'nullable|array',
            'tests.*' => 'in:' . $allowed,
            'urutan' => 'nullable|array',
            'urutan.*' => 'nullable|integer|min:1|max:99',
        ]);

        $selected = array_values(array_unique($request->input('tests', [])));
        $orderInput = $request->input('urutan', []);

        // Pertahankan urutan yang dikirim juga untuk tes aktif/selesai yang checkbox-nya terkunci
        $lockedAssignments = $user->testAssignments()
            ->whereIn('status', ['in_progress', 'completed'])
            ->get();
        foreach ($lockedAssignments as $locked) {
            $rawOrder = $orderInput[$locked->test_type] ?? null;
            if ($rawOrder !== null && $rawOrder !== '' && (int) $rawOrder >= 1) {
                $locked->update(['urutan' => (int) $rawOrder]);
            }
        }

        foreach ($selected as $idx => $type) {
            $assignment = TestAssignment::firstOrNew([
                'user_id' => $user->id,
                'test_type' => $type,
            ]);

            $rawOrder = $orderInput[$type] ?? null;
            $orderValue = ($rawOrder !== null && $rawOrder !== '' && (int) $rawOrder >= 1)
                ? (int) $rawOrder
                : ($assignment->urutan ?: ($idx + 1));

            if (!$assignment->exists || $assignment->status === 'cancelled') {
                $assignment->assigned_by = auth()->id();
                $assignment->source = 'manual';
                $assignment->status = 'assigned';
                $assignment->started_at = null;
                $assignment->completed_at = null;
            }

            $assignment->urutan = $orderValue;
            $assignment->save();
        }

        // Yang boleh dibatalkan hanya yang belum dimulai.
        // Yang sedang berjalan/selesai sengaja dipertahankan agar tidak merusak sesi.
        TestAssignment::where('user_id', $user->id)
            ->whereNotIn('test_type', $selected)
            ->where('status', 'assigned')
            ->update(['status' => 'cancelled']);

        $user->refreshTestStatus();

        return redirect()->route('admin.users')->with('success', 'Penugasan & urutan tes berhasil disimpan.');
    }

public function changePassword(Request $request, User $user)
    {
        $this->requireAdminOnly();

        $request->validate([
            'new_password' => 'required|string|min:8|confirmed',
        ]);

        if ($user->id === Auth::id() && $request->role !== 'admin') {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Anda tidak dapat mengubah role akun Anda sendiri.');
        }

        $user->update([
            'password' => Hash::make($request->new_password)
        ]);

        return redirect()->back()->with('success', 'Password berhasil diubah.');
    }

    public function testResults(Request $request)
    {
        $search = trim((string) $request->input('search', ''));
        $testType = (string) $request->input('test_type', '');

        $candidatesQuery = User::query()
            ->where(function ($query) {
                $query->whereHas('kraeplinTests')
                    ->orWhereHas('psychologicalTestResults', function ($q) {
                        $q->where('status', 'completed');
                    });
            })
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->when($testType === 'kraeplin', function ($query) {
                $query->whereHas('kraeplinTests');
            })
            ->when(in_array($testType, ['disc', 'papi', 'msdt'], true), function ($query) use ($testType) {
                $query->whereHas('psychologicalTestResults', function ($q) use ($testType) {
                    $q->where('test_type', $testType)->where('status', 'completed');
                });
            })
            ->with([
                'kraeplinTests' => fn ($q) => $q->latest(),
                'psychologicalTestResults' => fn ($q) => $q->where('status', 'completed')->latest('completed_at'),
                'testAssignments' => fn ($q) => $q->where('status', '!=', 'cancelled'),
            ]);

        $latestCompletedSub = DB::table('test_assignments')
            ->selectRaw('MAX(completed_at)')
            ->whereColumn('test_assignments.user_id', 'users.id')
            ->where('status', 'completed');

        $candidates = $candidatesQuery
            ->orderByDesc($latestCompletedSub)
            ->orderByDesc('updated_at')
            ->paginate(15)
            ->withQueryString();

        $scoringService = app(TestScoringService::class);
        $questionsByType = collect();

        $candidateSummaries = [];
        foreach ($candidates as $candidate) {
            $items = [];

            $latestKraeplin = $candidate->kraeplinTests->first();
            $latestDates = [];

            if ($latestKraeplin) {
                $latestKraeplin->ensureAnalysisCalculated();
                $accuracy = $latestKraeplin->analysis_results['accuracy'] ?? null;
                $krPrefix = $latestKraeplin->isColumnFormat()
                    ? $latestKraeplin->correct_answers . ' benar (' . ($latestKraeplin->analysis_results['active_columns'] ?? 0) . '/' . $latestKraeplin->columnCount() . ' kolom)'
                    : $latestKraeplin->correct_answers . '/50 benar';
                $items['kraeplin'] = [
                    'label' => 'Kraepelin',
                    'summary' => $krPrefix
                        . ($accuracy !== null ? ' · Akurasi ' . $accuracy . '%' : ''),
                    'url' => route('admin.results.show', $latestKraeplin),
                ];
                if ($latestKraeplin->created_at) {
                    $latestDates[] = $latestKraeplin->created_at;
                }
            }

            foreach (['disc', 'papi', 'msdt'] as $type) {
                $psych = $candidate->psychologicalTestResults->firstWhere('test_type', $type);
                if ($psych) {
                    $scores = $this->resolvePsychologicalScores($psych, $questionsByType, $scoringService);
                    $items[$type] = [
                        'label' => config("tests.{$type}.short", strtoupper($type)),
                        'summary' => $scoringService->summarize($type, $scores['final_score'] ?? null),
                        'url' => route('admin.psychological-results.show', $psych),
                    ];
                    if ($psych->completed_at) {
                        $latestDates[] = $psych->completed_at;
                    }
                }
            }

            $latestCompletedAt = !empty($latestDates)
                ? collect($latestDates)->sortDesc()->first()
                : null;

            $assignedTotal = $candidate->testAssignments->count();
            $assignedCompleted = $candidate->testAssignments->where('status', 'completed')->count();

            $candidateSummaries[$candidate->id] = [
                'items' => $items,
                'latest_at' => $latestCompletedAt,
                'assigned_total' => $assignedTotal,
                'assigned_completed' => $assignedCompleted,
            ];
        }

        return view('admin.test-results', compact(
            'candidates',
            'candidateSummaries',
            'search',
            'testType'
        ));
    }

    private function resolvePsychologicalScores(
        PsychologicalTestResult $result,
        &$questionsByType,
        TestScoringService $scoringService
    ): array {
        $stored = is_array($result->final_score) ? $result->final_score : null;

        if ($stored && data_get($stored, 'meta.norm_version') === config('scoring.version')) {
            return [
                'final_score' => $stored,
                'interpretation' => $result->interpretation,
            ];
        }

        if (!$questionsByType->has($result->test_type)) {
            $questionsByType->put(
                $result->test_type,
                PsychologicalQuestion::where('test_type', $result->test_type)
                    ->orderBy('question_number')
                    ->get()
                    ->keyBy('question_number')
            );
        }

        return $scoringService->score(
            $result->test_type,
            is_array($result->answers) ? $result->answers : [],
            $questionsByType->get($result->test_type)
        );
    }

    public function showPsychologicalResult(PsychologicalTestResult $result)
    {
        $questions = PsychologicalQuestion::where('test_type', $result->test_type)
            ->orderBy('question_number')
            ->get()
            ->keyBy('question_number');

        $scoringService = app(TestScoringService::class);
        $questionsByType = collect([$result->test_type => $questions]);
        $scoring = $this->resolvePsychologicalScores($result, $questionsByType, $scoringService);
        $narrative = $scoringService->narrative($result->test_type, $scoring['final_score'] ?? null);

        return view('admin.psychological-result', compact('result', 'questions', 'scoring', 'narrative'));
    }

    public function showCandidateSummary(User $user)
    {
        if (Auth::user()->isHR() && $user->role !== 'user') {
            abort(403, 'HR hanya dapat melihat rekap hasil kandidat.');
        }

        $assignments = $user->testAssignments()
            ->with(['result', 'kraeplinTest'])
            ->where('status', '!=', 'cancelled')
            ->orderByRaw('urutan is null, urutan asc')
            ->get();

        $scoringService = app(TestScoringService::class);
        $questionsByType = collect();

        $psychCards = [];
        foreach (['disc', 'papi', 'msdt'] as $type) {
            $assignment = $assignments->firstWhere('test_type', $type);
            $result = $assignment?->result
                ?? $user->psychologicalTestResults()->where('test_type', $type)->latest('completed_at')->first();

            $scoring = null;
            $summary = null;
            $narrative = null;
            if ($result && $result->status === 'completed') {
                $scoring = $this->resolvePsychologicalScores($result, $questionsByType, $scoringService);
                $summary = $scoringService->summarize($type, $scoring['final_score'] ?? null);
                $narrative = $scoringService->narrative($type, $scoring['final_score'] ?? null);
            }

            $psychCards[$type] = [
                'type' => $type,
                'label' => config("tests.{$type}.label", strtoupper($type)),
                'assignment' => $assignment,
                'result' => $result,
                'scoring' => $scoring,
                'summary' => $summary,
                'narrative' => $narrative,
            ];
        }

        $kraeplinAssignment = $assignments->firstWhere('test_type', 'kraeplin');
        $kraeplinTest = $kraeplinAssignment?->kraeplinTest
            ?? $user->kraeplinTests()->latest()->first();

        $kraeplinScoring = $kraeplinTest
            ? $this->resolveKraeplinScoringData($kraeplinTest, $scoringService)
            : null;

        return view('admin.candidate-results', compact(
            'user',
            'assignments',
            'psychCards',
            'kraeplinAssignment',
            'kraeplinTest',
            'kraeplinScoring'
        ));
    }


    public function updateUserNotes(Request $request, User $user)
    {
        if (Auth::user()->isHR() && $user->role !== 'user') {
            abort(403, 'HR hanya dapat memperbarui catatan kandidat.');
        }

        $request->validate([
            'admin_notes' => 'nullable|string|max:1000'
        ]);
        
        if ($user->id === Auth::id() && $request->role !== 'admin') {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Anda tidak dapat mengubah role akun Anda sendiri.');
        }

        $user->update([
            'admin_notes' => $request->admin_notes
        ]);
        
        return redirect()->back()->with('success', 'Catatan berhasil diperbarui.');
    }

    public function exportResults(Request $request)
    {
        $type = (string) $request->input('type', 'all');
        if (!in_array($type, ['all', 'kraeplin', 'disc', 'papi', 'msdt'], true)) {
            $type = 'all';
        }

        $sepParam = (string) $request->input('sep', 'semicolon');
        $delimiter = $sepParam === 'comma' ? ',' : ';';

        $filenameMap = [
            'all' => 'rekap_semua_tes_' . date('Y-m-d') . '.csv',
            'kraeplin' => 'hasil_kraepelin_' . date('Y-m-d') . '.csv',
            'disc' => 'hasil_disc_' . date('Y-m-d') . '.csv',
            'papi' => 'hasil_papi_kostick_' . date('Y-m-d') . '.csv',
            'msdt' => 'hasil_msdt_' . date('Y-m-d') . '.csv',
        ];

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filenameMap[$type] . '"',
        ];

        $callback = function () use ($type, $delimiter, $request) {
            $file = fopen('php://output', 'w');
            fwrite($file, "\xEF\xBB\xBF");

            if ($type === 'kraeplin') {
                $this->writeKraeplinCsv($file, $delimiter, $request);
            } elseif (in_array($type, ['disc', 'papi', 'msdt'], true)) {
                $this->writePsychologicalCsv($file, $delimiter, $type, $request);
            } else {
                $this->writeAllCandidatesCsv($file, $delimiter, $request);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    private function csvCell($value): string
    {
        if ($value === null) {
            return '';
        }

        $str = trim(preg_replace('/\s+/', ' ', (string) $value));
        if ($str !== '' && in_array($str[0], ['=', '+', '-', '@'], true) && !is_numeric($str)) {
            $str = "'" . $str;
        }

        return $str;
    }

    private function csvDecimal($value, int $decimals = 2): string
    {
        if ($value === null || $value === '') {
            return '-';
        }

        return number_format((float) $value, $decimals, ',', '');
    }

    private function countAnsweredItems($answers): int
    {
        $count = 0;
        foreach ((array) $answers as $value) {
            if (is_array($value)) {
                if (!empty(array_filter($value, fn ($item) => $item !== null && $item !== ''))) {
                    $count++;
                }
            } elseif ($value !== null && $value !== '') {
                $count++;
            }
        }

        return $count;
    }

    private function resolveKraeplinScoringData(KraeplinTest $test, TestScoringService $scoringService): array
    {
        $test->ensureAnalysisCalculated();
        $stored = data_get($test->detailed_analysis, 'scoring_dummy');

        return is_array($stored)
            && array_key_exists('has_attempts', $stored)
            && data_get($stored, 'meta.norm_version') === config('scoring.version')
            ? $stored
            : $scoringService->kraepelin($test);
    }

    private function writeAllCandidatesCsv($file, string $delimiter, Request $request): void
    {
        $search = trim((string) $request->input('search', ''));
        $dateFrom = $request->input('date_from');
        $dateTo = $request->input('date_to');

        $candidates = User::query()
            ->where(function ($query) {
                $query->whereHas('kraeplinTests')
                    ->orWhereHas('psychologicalTestResults', fn ($q) => $q->where('status', 'completed'));
            })
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->with([
                'kraeplinTests' => fn ($q) => $q
                    ->when($dateFrom, fn ($qq) => $qq->whereDate('created_at', '>=', $dateFrom))
                    ->when($dateTo, fn ($qq) => $qq->whereDate('created_at', '<=', $dateTo))
                    ->latest(),
                'psychologicalTestResults' => fn ($q) => $q
                    ->where('status', 'completed')
                    ->when($dateFrom, fn ($qq) => $qq->whereDate('completed_at', '>=', $dateFrom))
                    ->when($dateTo, fn ($qq) => $qq->whereDate('completed_at', '<=', $dateTo))
                    ->latest('completed_at'),
                'testAssignments' => fn ($q) => $q->where('status', '!=', 'cancelled'),
            ])
            ->orderBy('name')
            ->get();

        fputcsv($file, [
            'No',
            'Nama Kandidat',
            'Email',
            'Progres Tes',
            'Kraepelin - Benar',
            'Kraepelin - Salah',
            'Kraepelin - Dilewati',
            'Kraepelin - Akurasi (%)',
            'Kraepelin - Kecepatan (soal/mnt)',
            'Kraepelin - Performa',
            'Kraepelin - Panker',
            'Kraepelin - Tianker',
            'Kraepelin - Janker',
            'Kraepelin - Hanker',
            'DISC - Most (D/I/S/C)',
            'DISC - Least (D/I/S/C)',
            'DISC - Ringkasan',
            'PAPI - Role Total',
            'PAPI - Need Total',
            'PAPI - Ringkasan',
            'MSDT - TO / RO / E',
            'MSDT - Gaya Kepemimpinan',
            'Terakhir Selesai',
            'Catatan HR',
        ], $delimiter);

        $scoringService = app(TestScoringService::class);
        $questionsByType = collect();

        foreach ($candidates as $index => $candidate) {
            $kraeplin = $candidate->kraeplinTests->first();
            $kraeplinComp = $kraeplin
                ? ($this->resolveKraeplinScoringData($kraeplin, $scoringService)['components'] ?? [])
                : [];

            $disc = $candidate->psychologicalTestResults->firstWhere('test_type', 'disc');
            $discScores = $disc
                ? ($this->resolvePsychologicalScores($disc, $questionsByType, $scoringService)['final_score'] ?? [])
                : [];

            $papi = $candidate->psychologicalTestResults->firstWhere('test_type', 'papi');
            $papiScores = $papi
                ? ($this->resolvePsychologicalScores($papi, $questionsByType, $scoringService)['final_score'] ?? [])
                : [];

            $msdt = $candidate->psychologicalTestResults->firstWhere('test_type', 'msdt');
            $msdtScores = $msdt
                ? ($this->resolvePsychologicalScores($msdt, $questionsByType, $scoringService)['final_score'] ?? [])
                : [];

            $dates = array_filter([
                $kraeplin?->created_at,
                $disc?->completed_at,
                $papi?->completed_at,
                $msdt?->completed_at,
            ]);
            $latestAt = !empty($dates) ? collect($dates)->sortDesc()->first() : null;

            $assignedTotal = $candidate->testAssignments->count();
            $assignedCompleted = $candidate->testAssignments->where('status', 'completed')->count();

            $discMostText = !empty($discScores['most'])
                ? implode('/', [
                    $discScores['most']['D'] ?? 0,
                    $discScores['most']['I'] ?? 0,
                    $discScores['most']['S'] ?? 0,
                    $discScores['most']['C'] ?? 0,
                ])
                : '-';
            $discLeastText = !empty($discScores['least'])
                ? implode('/', [
                    $discScores['least']['D'] ?? 0,
                    $discScores['least']['I'] ?? 0,
                    $discScores['least']['S'] ?? 0,
                    $discScores['least']['C'] ?? 0,
                ])
                : '-';

            $msdtDims = $msdtScores['dimensions'] ?? [];
            $msdtScoresText = !empty($msdtDims)
                ? implode(' / ', [
                    $this->csvDecimal($msdtDims['TO']['score'] ?? 0, 1),
                    $this->csvDecimal($msdtDims['RO']['score'] ?? 0, 1),
                    $this->csvDecimal($msdtDims['E']['score'] ?? 0, 1),
                ])
                : '-';

            fputcsv($file, [
                $index + 1,
                $this->csvCell($candidate->name),
                $this->csvCell($candidate->email),
                $assignedTotal > 0 ? "{$assignedCompleted}/{$assignedTotal}" : '-',
                $kraeplin ? $kraeplin->correct_answers : '-',
                $kraeplin ? $kraeplin->wrong_answers : '-',
                $kraeplin ? ($kraeplin->skipped_answers ?? 0) : '-',
                $kraeplin ? $this->csvDecimal($kraeplin->analysis_results['accuracy'] ?? 0, 1) : '-',
                $kraeplin ? $this->csvDecimal($kraeplin->analysis_results['speed'] ?? 0, 1) : '-',
                $kraeplin ? ($kraeplin->analysis_results['performance_level'] ?? '-') : '-',
                isset($kraeplinComp['panker']) ? $this->csvDecimal($kraeplinComp['panker']['value'], 3) : '-',
                isset($kraeplinComp['tianker']) ? (int) $kraeplinComp['tianker']['value'] : '-',
                isset($kraeplinComp['janker']) ? $this->csvDecimal($kraeplinComp['janker']['value'], 3) : '-',
                isset($kraeplinComp['hanker']) ? $this->csvDecimal($kraeplinComp['hanker']['value'], 3) : '-',
                $discMostText,
                $discLeastText,
                $disc ? $scoringService->summarize('disc', $discScores) : '-',
                $papi ? (($papiScores['role_total'] ?? 0) . '/' . ($papiScores['role_expected'] ?? 45)) : '-',
                $papi ? (($papiScores['need_total'] ?? 0) . '/' . ($papiScores['need_expected'] ?? 45)) : '-',
                $papi ? $scoringService->summarize('papi', $papiScores) : '-',
                $msdtScoresText,
                $msdt ? ($msdtScores['style'] ?? '-') : '-',
                $latestAt ? $latestAt->format('d/m/Y H:i') : '-',
                $this->csvCell($candidate->admin_notes ?: '-'),
            ], $delimiter);
        }
    }

    private function writeKraeplinCsv($file, string $delimiter, Request $request): void
    {
        $search = trim((string) $request->input('search', ''));
        $results = KraeplinTest::with('user')
            ->when($search !== '', function ($query) use ($search) {
                $query->whereHas('user', function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->when($request->date_from, fn ($q) => $q->whereDate('created_at', '>=', $request->date_from))
            ->when($request->date_to, fn ($q) => $q->whereDate('created_at', '<=', $request->date_to))
            ->orderByDesc('created_at')
            ->get();

        fputcsv($file, [
            'No',
            'Nama Kandidat',
            'Email',
            'Tanggal Tes',
            'Waktu Pengerjaan (detik)',
            'Jawaban Benar',
            'Jawaban Salah',
            'Soal Dilewati',
            'Akurasi (%)',
            'Kecepatan (soal/mnt)',
            'Tingkat Performa',
            'Panker',
            'Kategori Panker',
            'Tianker',
            'Kategori Tianker',
            'Janker',
            'Kategori Janker',
            'Hanker',
            'Kategori Hanker',
        ], $delimiter);

        $scoringService = app(TestScoringService::class);

        foreach ($results as $index => $result) {
            $scoring = $this->resolveKraeplinScoringData($result, $scoringService);
            $comp = $scoring['components'] ?? [];

            fputcsv($file, [
                $index + 1,
                $this->csvCell($result->user->name ?? '-'),
                $this->csvCell($result->user->email ?? '-'),
                $result->created_at?->format('d/m/Y H:i') ?? '-',
                (int) $result->completion_time,
                (int) $result->correct_answers,
                (int) $result->wrong_answers,
                (int) ($result->skipped_answers ?? 0),
                $this->csvDecimal($result->analysis_results['accuracy'] ?? 0, 1),
                $this->csvDecimal($result->analysis_results['speed'] ?? 0, 1),
                $result->analysis_results['performance_level'] ?? '-',
                isset($comp['panker']) ? $this->csvDecimal($comp['panker']['value'], 3) : '-',
                $comp['panker']['category'] ?? '-',
                isset($comp['tianker']) ? (int) $comp['tianker']['value'] : '-',
                $comp['tianker']['category'] ?? '-',
                isset($comp['janker']) ? $this->csvDecimal($comp['janker']['value'], 3) : '-',
                $comp['janker']['category'] ?? '-',
                isset($comp['hanker']) ? $this->csvDecimal($comp['hanker']['value'], 3) : '-',
                $comp['hanker']['category'] ?? '-',
            ], $delimiter);
        }
    }

    private function writePsychologicalCsv($file, string $delimiter, string $type, Request $request): void
    {
        $search = trim((string) $request->input('search', ''));
        $results = PsychologicalTestResult::with('user')
            ->where('test_type', $type)
            ->where('status', 'completed')
            ->when($search !== '', function ($query) use ($search) {
                $query->whereHas('user', function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->when($request->date_from, fn ($q) => $q->whereDate('completed_at', '>=', $request->date_from))
            ->when($request->date_to, fn ($q) => $q->whereDate('completed_at', '<=', $request->date_to))
            ->orderByDesc('completed_at')
            ->get();

        $scoringService = app(TestScoringService::class);
        $questionsByType = collect();
        $totalQuestions = (int) config("tests.{$type}.question_count", 0);

        if ($type === 'disc') {
            fputcsv($file, [
                'No', 'Nama Kandidat', 'Email', 'Tanggal Selesai', 'Durasi (detik)', 'Soal Terjawab',
                'Most D', 'Most I', 'Most S', 'Most C',
                'Least D', 'Least I', 'Least S', 'Least C',
                'Change D', 'Change I', 'Change S', 'Change C',
                'Posisi Most D', 'Posisi Most I', 'Posisi Most S', 'Posisi Most C',
                'Posisi Least D', 'Posisi Least I', 'Posisi Least S', 'Posisi Least C',
                'Posisi Change D', 'Posisi Change I', 'Posisi Change S', 'Posisi Change C',
            ], $delimiter);
        } elseif ($type === 'papi') {
            $roleCols = [];
            foreach (config('scoring.papi.role', []) as $code => $label) {
                $roleCols[] = "{$code} ({$label})";
            }
            $needCols = [];
            foreach (config('scoring.papi.need', []) as $code => $label) {
                $needCols[] = "{$code} ({$label})";
            }

            fputcsv($file, array_merge(
                ['No', 'Nama Kandidat', 'Email', 'Tanggal Selesai', 'Durasi (detik)', 'Soal Terjawab', 'Total Role', 'Total Need'],
                $roleCols,
                $needCols
            ), $delimiter);
        } elseif ($type === 'msdt') {
            fputcsv($file, [
                'No', 'Nama Kandidat', 'Email', 'Tanggal Selesai', 'Durasi (detik)', 'Soal Terjawab',
                'Raw A', 'Raw B', 'Raw C', 'Raw D', 'Raw E', 'Raw F', 'Raw G', 'Raw H',
                'TO (Raw)', 'TO (Skor)', 'TO (Level)',
                'RO (Raw)', 'RO (Skor)', 'RO (Level)',
                'E (Raw)', 'E (Skor)', 'E (Level)',
                'Pola', 'Gaya Kepemimpinan',
            ], $delimiter);
        }

        foreach ($results as $index => $result) {
            $scores = $this->resolvePsychologicalScores($result, $questionsByType, $scoringService)['final_score'] ?? [];
            $duration = ($result->started_at && $result->completed_at)
                ? $result->started_at->diffInSeconds($result->completed_at)
                : 0;
            $answered = $this->countAnsweredItems($result->answers);

            $base = [
                $index + 1,
                $this->csvCell($result->user->name ?? '-'),
                $this->csvCell($result->user->email ?? '-'),
                $result->completed_at?->format('d/m/Y H:i') ?? '-',
                $duration,
                "{$answered}/{$totalQuestions}",
            ];

            if ($type === 'disc') {
                $row = array_merge($base, [
                    (int) ($scores['most']['D'] ?? 0),
                    (int) ($scores['most']['I'] ?? 0),
                    (int) ($scores['most']['S'] ?? 0),
                    (int) ($scores['most']['C'] ?? 0),
                    (int) ($scores['least']['D'] ?? 0),
                    (int) ($scores['least']['I'] ?? 0),
                    (int) ($scores['least']['S'] ?? 0),
                    (int) ($scores['least']['C'] ?? 0),
                    (int) ($scores['change']['D'] ?? 0),
                    (int) ($scores['change']['I'] ?? 0),
                    (int) ($scores['change']['S'] ?? 0),
                    (int) ($scores['change']['C'] ?? 0),
                    $this->csvDecimal($scores['position_most']['D'] ?? 0, 1),
                    $this->csvDecimal($scores['position_most']['I'] ?? 0, 1),
                    $this->csvDecimal($scores['position_most']['S'] ?? 0, 1),
                    $this->csvDecimal($scores['position_most']['C'] ?? 0, 1),
                    $this->csvDecimal($scores['position_least']['D'] ?? 0, 1),
                    $this->csvDecimal($scores['position_least']['I'] ?? 0, 1),
                    $this->csvDecimal($scores['position_least']['S'] ?? 0, 1),
                    $this->csvDecimal($scores['position_least']['C'] ?? 0, 1),
                    $this->csvDecimal($scores['position_change']['D'] ?? 0, 1),
                    $this->csvDecimal($scores['position_change']['I'] ?? 0, 1),
                    $this->csvDecimal($scores['position_change']['S'] ?? 0, 1),
                    $this->csvDecimal($scores['position_change']['C'] ?? 0, 1),
                ]);
                fputcsv($file, $row, $delimiter);
            } elseif ($type === 'papi') {
                $roleVals = [];
                foreach (array_keys(config('scoring.papi.role', [])) as $code) {
                    $roleVals[] = (int) ($scores['role'][$code] ?? 0);
                }
                $needVals = [];
                foreach (array_keys(config('scoring.papi.need', [])) as $code) {
                    $needVals[] = (int) ($scores['need'][$code] ?? 0);
                }
                fputcsv($file, array_merge(
                    $base,
                    [(int) ($scores['role_total'] ?? 0), (int) ($scores['need_total'] ?? 0)],
                    $roleVals,
                    $needVals
                ), $delimiter);
            } elseif ($type === 'msdt') {
                $raw = $scores['raw'] ?? [];
                $dims = $scores['dimensions'] ?? [];
                fputcsv($file, array_merge($base, [
                    (int) ($raw['A'] ?? 0),
                    (int) ($raw['B'] ?? 0),
                    (int) ($raw['C'] ?? 0),
                    (int) ($raw['D'] ?? 0),
                    (int) ($raw['E'] ?? 0),
                    (int) ($raw['F'] ?? 0),
                    (int) ($raw['G'] ?? 0),
                    (int) ($raw['H'] ?? 0),
                    (int) ($dims['TO']['raw'] ?? 0),
                    $this->csvDecimal($dims['TO']['score'] ?? 0, 1),
                    !empty($dims['TO']['high']) ? 'Tinggi' : 'Rendah',
                    (int) ($dims['RO']['raw'] ?? 0),
                    $this->csvDecimal($dims['RO']['score'] ?? 0, 1),
                    !empty($dims['RO']['high']) ? 'Tinggi' : 'Rendah',
                    (int) ($dims['E']['raw'] ?? 0),
                    $this->csvDecimal($dims['E']['score'] ?? 0, 1),
                    !empty($dims['E']['high']) ? 'Tinggi' : 'Rendah',
                    $scores['style_key'] ?? '-',
                    $scores['style'] ?? '-',
                ]), $delimiter);
            }
        }
    }

    public function analytics(Request $request)
    {
        $period = in_array((string) $request->input('period', 'all'), ['7', '30'], true)
            ? (string) $request->input('period')
            : 'all';
        $since = $period !== 'all' ? now()->subDays((int) $period)->startOfDay() : null;

        $totalCandidates = User::where('role', 'user')->count();

        // Penugasan per jenis tes & status
        $assignmentStatsRaw = TestAssignment::where('status', '!=', 'cancelled')
            ->when($since, fn ($q) => $q->where('created_at', '>=', $since))
            ->selectRaw('test_type, status, COUNT(*) as count')
            ->groupBy('test_type', 'status')
            ->get();

        $funnelByType = [];
        $totalAssigned = 0;
        $totalCompletedAssignments = 0;
        $totalInProgressAssignments = 0;

        foreach (['kraeplin', 'disc', 'papi', 'msdt'] as $type) {
            $rows = $assignmentStatsRaw->where('test_type', $type);
            $assigned = (int) ($rows->firstWhere('status', 'assigned')->count ?? 0);
            $inProgress = (int) ($rows->firstWhere('status', 'in_progress')->count ?? 0);
            $completed = (int) ($rows->firstWhere('status', 'completed')->count ?? 0);
            $total = $assigned + $inProgress + $completed;

            $funnelByType[$type] = [
                'label' => config("tests.{$type}.label", strtoupper($type)),
                'assigned' => $assigned,
                'in_progress' => $inProgress,
                'completed' => $completed,
                'total' => $total,
                'rate' => $total > 0 ? round(($completed / $total) * 100, 1) : 0,
            ];

            $totalAssigned += $total;
            $totalCompletedAssignments += $completed;
            $totalInProgressAssignments += $inProgress;
        }

        // Data Kraepelin
        $kraeplinTests = KraeplinTest::with('user')
            ->when($since, fn ($q) => $q->where('created_at', '>=', $since))
            ->get();

        $kraeplinCount = $kraeplinTests->count();
        $accSum = 0.0;
        $speedSum = 0.0;
        $consSum = 0.0;
        $fatigueSum = 0.0;
        $kraeplinLevels = [
            'Sangat Baik' => 0,
            'Baik' => 0,
            'Cukup' => 0,
            'Kurang' => 0,
            'Perlu Perbaikan' => 0,
        ];
        $kraeplinLevelCandidates = [];
        $kraeplinRankingPool = [];
        $candidateMatrix = [];

        $initCandidateRow = function (User $u) use (&$candidateMatrix) {
            if (!isset($candidateMatrix[$u->id])) {
                $candidateMatrix[$u->id] = [
                    'user' => $u,
                    'kraeplin' => null,
                    'disc' => null,
                    'papi' => null,
                    'msdt' => null,
                    'completed_count' => 0,
                    'rekap_url' => route('admin.users.results', $u),
                ];
            }
        };

        foreach ($kraeplinTests as $kt) {
            $kt->ensureAnalysisCalculated();
            $ar = $kt->analysis_results ?? [];
            $accuracy = (float) ($ar['accuracy'] ?? 0);
            $speed = (float) ($ar['speed'] ?? 0);
            $accSum += $accuracy;
            $speedSum += $speed;
            $consSum += (float) ($ar['consistency'] ?? 0);
            $fatigueSum += (float) ($ar['fatigue_index'] ?? 0);
            $lvl = $ar['performance_level'] ?? 'Tidak Terklasifikasi';
            $kraeplinLevels[$lvl] = ($kraeplinLevels[$lvl] ?? 0) + 1;

            if ($kt->user) {
                $isColKt = $kt->isColumnFormat();
                $attempted = (int) $kt->correct_answers + (int) $kt->wrong_answers;
                $duration = max(0, (int) ($kt->completion_time ?? 0));
                $secPerQuestion = ($attempted > 0 && $duration > 0)
                    ? round($duration / $attempted, 1)
                    : null;
                $speedLabel = $isColKt
                    ? match (true) {
                        $speed >= 48 => 'Sangat Cepat',
                        $speed >= 32 => 'Memadai',
                        $speed >= 20 => 'Sedang',
                        default => 'Lambat',
                    }
                    : match (true) {
                        $speed >= 22 => 'Sangat Cepat',
                        $speed >= 15 => 'Memadai',
                        $speed >= 10 => 'Sedang',
                        default => 'Lambat',
                    };
                $scoreTextShort = $isColKt
                    ? "{$kt->correct_answers} benar (" . ($ar['active_columns'] ?? 0) . "/{$kt->columnCount()} klm)"
                    : "{$kt->correct_answers}/50 benar";
                $entry = [
                    'name' => $kt->user->name,
                    'email' => $kt->user->email,
                    'is_column_format' => $isColKt,
                    'total_label' => $isColKt ? (($ar['active_columns'] ?? 0) . '/' . $kt->columnCount() . ' kolom') : '/50',
                    'detail' => $attempted > 0
                        ? "{$scoreTextShort} · Akurasi " . number_format($accuracy, 1, ',', '.') . '% · ' . number_format($speed, 1, ',', '.') . ' soal/mnt'
                        : '0 jawaban (belum dikerjakan)',
                    'rekap_url' => route('admin.users.results', $kt->user),
                    'detail_url' => route('admin.results.show', $kt),
                    'correct' => (int) $kt->correct_answers,
                    'attempted' => $attempted,
                    'duration' => $duration,
                    'sec_per_question' => $secPerQuestion,
                    'speed_label' => $speedLabel,
                    'performance_score' => (float) ($ar['performance_score'] ?? 0),
                    'accuracy' => $accuracy,
                    'speed' => $speed,
                    'level' => $lvl,
                ];
                $kraeplinLevelCandidates[$lvl][] = $entry;

                if ($attempted > 0) {
                    $kraeplinRankingPool[] = $entry;
                }

                $initCandidateRow($kt->user);
                if ($candidateMatrix[$kt->user->id]['kraeplin'] === null) {
                    $candidateMatrix[$kt->user->id]['completed_count']++;
                }
                $candidateMatrix[$kt->user->id]['kraeplin'] = [
                    'level' => $lvl,
                    'summary' => $attempted > 0
                        ? "{$scoreTextShort} (" . number_format($accuracy, 0) . '%)'
                        : '0 jawaban',
                ];
            }
        }

        usort($kraeplinRankingPool, function ($a, $b) {
            return [$b['performance_score'], $b['correct'], $b['accuracy'], $b['speed']]
                <=> [$a['performance_score'], $a['correct'], $a['accuracy'], $a['speed']];
        });
        $kraeplinTopCandidates = array_slice($kraeplinRankingPool, 0, 5);

        $kraeplinSummary = [
            'total' => $kraeplinCount,
            'avg_accuracy' => $kraeplinCount > 0 ? round($accSum / $kraeplinCount, 1) : 0,
            'avg_speed' => $kraeplinCount > 0 ? round($speedSum / $kraeplinCount, 1) : 0,
            'avg_consistency' => $kraeplinCount > 0 ? round($consSum / $kraeplinCount, 1) : 0,
            'avg_fatigue' => $kraeplinCount > 0 ? round($fatigueSum / $kraeplinCount, 1) : 0,
            'levels' => array_filter($kraeplinLevels, fn ($v, $k) => $v > 0 || in_array($k, ['Sangat Baik', 'Baik', 'Cukup', 'Sedang', 'Perlu Perbaikan'], true), ARRAY_FILTER_USE_BOTH),
        ];

        // Data Psikologis (DISC, MSDT, PAPI)
        $psychResults = PsychologicalTestResult::with('user')
            ->where('status', 'completed')
            ->when($since, fn ($q) => $q->where('completed_at', '>=', $since))
            ->orderByDesc('completed_at')
            ->get();

        $scoringService = app(TestScoringService::class);
        $questionsByType = collect();

        $discTraits = ['D' => 0, 'I' => 0, 'S' => 0, 'C' => 0];
        $discCandidates = ['D' => [], 'I' => [], 'S' => [], 'C' => []];
        $discAnalyzed = 0;

        $msdtStyles = [];
        $msdtCandidates = [];
        $msdtHighDims = ['TO' => 0, 'RO' => 0, 'E' => 0];
        $msdtAnalyzed = 0;

        $papiRoleSums = array_fill_keys(array_keys(config('scoring.papi.role', [])), 0);
        $papiNeedSums = array_fill_keys(array_keys(config('scoring.papi.need', [])), 0);
        $papiAspectCandidates = [];
        $papiAnalyzed = 0;

        foreach ($psychResults as $item) {
            if (!$item->user) {
                continue;
            }

            $scores = $this->resolvePsychologicalScores($item, $questionsByType, $scoringService)['final_score'] ?? [];
            $isZero = $scoringService->hasZeroAnswers($item->test_type, $scores);

            $initCandidateRow($item->user);

            if ($item->test_type === 'disc') {
                if ($candidateMatrix[$item->user->id]['disc'] === null) {
                    $candidateMatrix[$item->user->id]['completed_count']++;
                    $candidateMatrix[$item->user->id]['disc'] = [
                        'badge' => 'Belum ada jawaban',
                        'summary' => '0 pilihan Most/Least',
                        'tone' => 'neutral',
                    ];
                }

                if (!$isZero) {
                    $change = $scores['position_change'] ?? [];
                    if (!empty($change)) {
                        arsort($change);
                        $top = array_key_first($change);
                        if (isset($discTraits[$top])) {
                            $discTraits[$top]++;
                            $discAnalyzed++;
                            $discCandidates[$top][] = [
                                'name' => $item->user->name,
                                'email' => $item->user->email,
                                'detail' => $scoringService->summarize('disc', $scores),
                                'rekap_url' => route('admin.users.results', $item->user),
                                'detail_url' => route('admin.psychological-results.show', $item),
                            ];
                            $candidateMatrix[$item->user->id]['disc'] = [
                                'badge' => "Dominan {$top}",
                                'summary' => $scoringService->summarize('disc', $scores),
                                'tone' => 'teal',
                            ];
                        }
                    }
                }
            } elseif ($item->test_type === 'msdt') {
                if ($candidateMatrix[$item->user->id]['msdt'] === null) {
                    $candidateMatrix[$item->user->id]['completed_count']++;
                    $candidateMatrix[$item->user->id]['msdt'] = [
                        'badge' => 'Belum ada jawaban',
                        'summary' => 'TO 0,0 · RO 0,0 · E 0,0',
                        'tone' => 'neutral',
                    ];
                }

                if (!$isZero) {
                    $style = $scores['style'] ?? '-';
                    $dims = $scores['dimensions'] ?? [];
                    $toTxt = isset($dims['TO']['score']) ? number_format((float) $dims['TO']['score'], 1, ',', '.') : '-';
                    $roTxt = isset($dims['RO']['score']) ? number_format((float) $dims['RO']['score'], 1, ',', '.') : '-';
                    $eTxt = isset($dims['E']['score']) ? number_format((float) $dims['E']['score'], 1, ',', '.') : '-';

                    $candidateMatrix[$item->user->id]['msdt'] = [
                        'badge' => $style,
                        'summary' => "TO {$toTxt} · RO {$roTxt} · E {$eTxt}",
                        'tone' => 'teal',
                    ];

                    $msdtStyles[$style] = ($msdtStyles[$style] ?? 0) + 1;
                    foreach (['TO', 'RO', 'E'] as $dim) {
                        if (!empty($scores['dimensions'][$dim]['high'])) {
                            $msdtHighDims[$dim]++;
                        }
                    }
                    $msdtAnalyzed++;
                    $msdtCandidates[$style][] = [
                        'name' => $item->user->name,
                        'email' => $item->user->email,
                        'detail' => $scoringService->summarize('msdt', $scores),
                        'rekap_url' => route('admin.users.results', $item->user),
                        'detail_url' => route('admin.psychological-results.show', $item),
                    ];
                }
            } elseif ($item->test_type === 'papi') {
                if ($candidateMatrix[$item->user->id]['papi'] === null) {
                    $candidateMatrix[$item->user->id]['completed_count']++;
                    if ($isZero) {
                        $candidateMatrix[$item->user->id]['papi'] = [
                            'badge' => 'Belum ada jawaban',
                            'summary' => 'Role 0/45 · Need 0/45',
                            'tone' => 'neutral',
                        ];
                    } else {
                        $rolesMap = $scores['role'] ?? [];
                        $needsMap = $scores['need'] ?? [];
                        arsort($rolesMap);
                        arsort($needsMap);
                        $topRoleCode = array_key_first($rolesMap);
                        $topNeedCode = array_key_first($needsMap);
                        $roleLabel = config("scoring.papi.role.{$topRoleCode}", $topRoleCode);
                        $needLabel = config("scoring.papi.need.{$topNeedCode}", $topNeedCode);

                        $candidateMatrix[$item->user->id]['papi'] = [
                            'badge' => "Role {$topRoleCode} · Need {$topNeedCode}",
                            'summary' => "{$roleLabel} · {$needLabel}",
                            'tone' => 'teal',
                        ];
                    }
                }

                if (!$isZero) {
                    foreach (array_keys($papiRoleSums) as $code) {
                        $val = (int) ($scores['role'][$code] ?? 0);
                        $papiRoleSums[$code] += $val;
                        $papiAspectCandidates[$code][] = [
                            'name' => $item->user->name,
                            'email' => $item->user->email,
                            'score' => $val,
                            'detail' => "Skor aspek {$code}: {$val}/9 · Role " . ($scores['role_total'] ?? 0) . '/45',
                            'rekap_url' => route('admin.users.results', $item->user),
                            'detail_url' => route('admin.psychological-results.show', $item),
                        ];
                    }
                    foreach (array_keys($papiNeedSums) as $code) {
                        $val = (int) ($scores['need'][$code] ?? 0);
                        $papiNeedSums[$code] += $val;
                        $papiAspectCandidates[$code][] = [
                            'name' => $item->user->name,
                            'email' => $item->user->email,
                            'score' => $val,
                            'detail' => "Skor aspek {$code}: {$val}/9 · Need " . ($scores['need_total'] ?? 0) . '/45',
                            'rekap_url' => route('admin.users.results', $item->user),
                            'detail_url' => route('admin.psychological-results.show', $item),
                        ];
                    }
                    $papiAnalyzed++;
                }
            }
        }

        foreach ($papiAspectCandidates as $code => &$list) {
            usort($list, fn ($a, $b) => $b['score'] <=> $a['score']);
        }
        unset($list);

        $candidateProfiles = array_values($candidateMatrix);
        usort($candidateProfiles, function ($a, $b) {
            if ($b['completed_count'] !== $a['completed_count']) {
                return $b['completed_count'] <=> $a['completed_count'];
            }
            return strcasecmp($a['user']->name, $b['user']->name);
        });

        $categoryCandidates = [
            'kraeplin' => $kraeplinLevelCandidates,
            'disc' => $discCandidates,
            'msdt' => $msdtCandidates,
            'papi' => $papiAspectCandidates,
        ];

        arsort($msdtStyles);

        $papiRoleLabels = config('scoring.papi.role', []);
        $papiNeedLabels = config('scoring.papi.need', []);
        $papiTopRoles = [];
        $papiTopNeeds = [];
        if ($papiAnalyzed > 0) {
            foreach ($papiRoleSums as $code => $sum) {
                $papiTopRoles[] = [
                    'code' => $code,
                    'name' => $papiRoleLabels[$code] ?? $code,
                    'avg' => round($sum / $papiAnalyzed, 1),
                ];
            }
            usort($papiTopRoles, fn ($a, $b) => $b['avg'] <=> $a['avg']);
            $papiTopRoles = array_slice($papiTopRoles, 0, 5);

            foreach ($papiNeedSums as $code => $sum) {
                $papiTopNeeds[] = [
                    'code' => $code,
                    'name' => $papiNeedLabels[$code] ?? $code,
                    'avg' => round($sum / $papiAnalyzed, 1),
                ];
            }
            usort($papiTopNeeds, fn ($a, $b) => $b['avg'] <=> $a['avg']);
            $papiTopNeeds = array_slice($papiTopNeeds, 0, 5);
        }

        // Tren harian 14 hari terakhir (gabungan semua tes)
        $chartStart = today()->subDays(13);
        $kraeplinDaily = KraeplinTest::whereDate('created_at', '>=', $chartStart)
            ->selectRaw('DATE(created_at) as d, COUNT(*) as c')
            ->groupBy('d')
            ->pluck('c', 'd');
        $psychDaily = PsychologicalTestResult::where('status', 'completed')
            ->whereDate('completed_at', '>=', $chartStart)
            ->selectRaw('DATE(completed_at) as d, COUNT(*) as c')
            ->groupBy('d')
            ->pluck('c', 'd');

        $dailyChart = [
            'labels' => [],
            'kraeplin' => [],
            'psych' => [],
        ];
        for ($i = 13; $i >= 0; $i--) {
            $dateObj = today()->subDays($i);
            $key = $dateObj->format('Y-m-d');
            $dailyChart['labels'][] = $dateObj->format('d/m');
            $dailyChart['kraeplin'][] = (int) ($kraeplinDaily[$key] ?? 0);
            $dailyChart['psych'][] = (int) ($psychDaily[$key] ?? 0);
        }

        $totalCompletedTests = $kraeplinCount + $psychResults->count();
        $uniqueParticipants = $kraeplinTests->pluck('user_id')
            ->merge($psychResults->pluck('user_id'))
            ->unique()
            ->count();

        $completionRate = $totalAssigned > 0
            ? round(($totalCompletedAssignments / $totalAssigned) * 100, 1)
            : 0;

        return view('admin.analytics', compact(
            'period',
            'totalCandidates',
            'uniqueParticipants',
            'totalCompletedTests',
            'totalAssigned',
            'totalCompletedAssignments',
            'totalInProgressAssignments',
            'completionRate',
            'funnelByType',
            'kraeplinSummary',
            'kraeplinTopCandidates',
            'discTraits',
            'discAnalyzed',
            'msdtStyles',
            'msdtHighDims',
            'msdtAnalyzed',
            'papiTopRoles',
            'papiTopNeeds',
            'papiAnalyzed',
            'categoryCandidates',
            'candidateProfiles',
            'dailyChart'
        ));
    }

    // Method untuk melihat detail hasil user
public function showUserResult(KraeplinTest $test)
{
    // Pastikan hanya admin yang bisa akses
    if (!Auth::user()->isAdmin() && !Auth::user()->isHR()) {
        abort(403, 'Unauthorized access.');
    }

    // Pastikan analisis sudah dihitung
    $test->ensureAnalysisCalculated();
    
    // Debug: Log data yang akan ditampilkan
    \Log::info("Showing user result", [
        'test_id' => $test->id,
        'user_name' => $test->user->name,
        'correct_answers' => $test->correct_answers,
        'wrong_answers' => $test->wrong_answers,
        'skipped_answers' => $test->skipped_answers
    ]);

    return view('admin.user-result', [
        'test' => $test,
        'scoring' => $this->resolveKraeplinScoringData($test, app(TestScoringService::class)),
    ]);
}


public function downloadPDF($testId)
{
    $test = KraeplinTest::with('user')->findOrFail($testId);
    $test->ensureAnalysisCalculated();

    // Data untuk PDF
    $correctAnswers = $test->correct_answers ?? 0;
    $wrongAnswers = $test->wrong_answers ?? 0;
    $skippedAnswers = $test->skipped_answers ?? 0;
    $detailedAnalysis = $test->detailed_analysis ?? [];
    $analysisResults = $test->analysis_results ?? [];
    
    $pangker = $detailedAnalysis['pangker'] ?? 0;
    $janker = $detailedAnalysis['janker'] ?? 0;
    $tiangker = $detailedAnalysis['tiangker'] ?? 0;
    $speedFactor = $detailedAnalysis['speed_factor'] ?? 0;
    $rhythmFactor = $detailedAnalysis['rhythm_factor'] ?? 0;
    $ausdeurFactor = $detailedAnalysis['ausdeur_factor'] ?? 0;
    $accuracyRate = $detailedAnalysis['accuracy_rate'] ?? 0;
    $consistencyRate = $detailedAnalysis['consistency_rate'] ?? 0;
    $stabilityRate = $detailedAnalysis['stability_rate'] ?? 0;
    $enduranceRate = $detailedAnalysis['endurance_rate'] ?? 0;
    $y50_minus_y0 = $detailedAnalysis['y50_minus_y0'] ?? 0;
    $sectionAnalysis = $detailedAnalysis['section_analysis'] ?? [
        'pangker_percentage' => 0, 
        'janker_percentage' => 0, 
        'tiangker_percentage' => 0
    ];
    $performanceLevel = $analysisResults['performance_level'] ?? 'Tidak Terdeteksi';
    $fatigueIndex = $analysisResults['fatigue_index'] ?? 0;

    // Gunakan view yang benar
    $pdf = PDF::loadView('admin.partials.pdf-content', compact(
        'test', 'correctAnswers', 'wrongAnswers', 'skippedAnswers',
        'pangker', 'janker', 'tiangker', 'speedFactor', 'rhythmFactor',
        'ausdeurFactor', 'accuracyRate', 'consistencyRate', 'stabilityRate',
        'enduranceRate', 'y50_minus_y0', 'sectionAnalysis', 'performanceLevel',
        'fatigueIndex', 'analysisResults'
    ));

    $filename = 'Laporan_Tes_Kraepelin_' . str_replace(' ', '_', $test->user->name) . '_' . $test->created_at->format('Y-m-d') . '.pdf';

    return $pdf->download($filename);
}

}