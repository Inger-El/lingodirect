<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('quiz_id')->constrained('quizzes')->onDelete('cascade');
            $table->text('question_text');
            $table->enum('type', ['multiple_choice', 'fill_blank'])->default('multiple_choice');
            // For multiple_choice: JSON array of option strings e.g. ["Option A","Option B","Option C","Option D"]
            $table->json('options')->nullable();
            // For multiple_choice: the correct option string. For fill_blank: the correct answer string.
            $table->string('correct_answer');
            // Optional explanation shown after answer
            $table->text('explanation')->nullable();
            $table->unsignedTinyInteger('points')->default(25);
            $table->unsignedTinyInteger('order_index')->default(1);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('questions');
    }
};
