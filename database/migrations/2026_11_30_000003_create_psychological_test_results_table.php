<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('psychological_test_results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('test_assignment_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('test_type', 32);
            $table->string('status', 20)->default('in_progress');
            $table->string('validation_status', 20)->default('unvalidated');
            $table->json('answers')->nullable();
            $table->json('final_score')->nullable();
            $table->text('interpretation')->nullable();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();

            $table->unique('test_assignment_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('psychological_test_results');
    }
};
