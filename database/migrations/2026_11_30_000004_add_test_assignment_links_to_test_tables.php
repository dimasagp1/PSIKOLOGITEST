<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kraeplin_tests', function (Blueprint $table) {
            $table->foreignId('test_assignment_id')
                ->nullable()
                ->after('user_id')
                ->constrained('test_assignments')
                ->nullOnDelete();
        });

        Schema::table('test_sessions', function (Blueprint $table) {
            $table->foreignId('test_assignment_id')
                ->nullable()
                ->after('user_id')
                ->constrained('test_assignments')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('test_sessions', function (Blueprint $table) {
            $table->dropForeign(['test_assignment_id']);
            $table->dropColumn('test_assignment_id');
        });

        Schema::table('kraeplin_tests', function (Blueprint $table) {
            $table->dropForeign(['test_assignment_id']);
            $table->dropColumn('test_assignment_id');
        });
    }
};
