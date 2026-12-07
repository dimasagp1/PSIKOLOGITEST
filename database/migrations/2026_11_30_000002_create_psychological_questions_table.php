<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('psychological_questions', function (Blueprint $table) {
            $table->id();
            $table->string('test_type', 32);
            $table->unsignedInteger('question_number');
            $table->text('option_a')->nullable();
            $table->text('option_b')->nullable();
            $table->string('dimension_a', 8)->nullable();
            $table->string('dimension_b', 8)->nullable();
            $table->json('question_text')->nullable();
            $table->json('dimension_p')->nullable();
            $table->json('dimension_k')->nullable();
            $table->timestamps();

            $table->unique(['test_type', 'question_number']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('psychological_questions');
    }
};
