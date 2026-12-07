<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $tests = DB::table('kraeplin_tests')
            ->select('id', 'user_id', 'created_at')
            ->orderBy('id')
            ->get();

        foreach ($tests as $test) {
            $assignmentId = DB::table('test_assignments')
                ->where('user_id', $test->user_id)
                ->where('test_type', 'kraeplin')
                ->value('id');

            if (!$assignmentId) {
                $assignmentId = DB::table('test_assignments')->insertGetId([
                    'user_id' => $test->user_id,
                    'test_type' => 'kraeplin',
                    'assigned_by' => null,
                    'status' => 'completed',
                    'started_at' => $test->created_at,
                    'completed_at' => $test->created_at,
                    'created_at' => $test->created_at,
                    'updated_at' => $test->created_at,
                ]);
            }

            DB::table('kraeplin_tests')
                ->where('id', $test->id)
                ->update(['test_assignment_id' => $assignmentId]);
        }
    }

    public function down(): void
    {
        // Riwayat penugasan hasil backfill sengaja tidak dihapus otomatis.
    }
};
