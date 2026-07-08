<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('quiz_id')->constrained()->cascadeOnDelete(); // link to quiz
            $table->text('question_text'); // actual question
            $table->enum('question_type', ['mcq', 'true_false', 'short_answer']); // type of question
            $table->unsignedInteger('marks')->default(1); // marks awarded
            $table->unsignedInteger('order')->default(0); // order in quiz
            $table->text('correct_answer')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('questions');
    }
};
