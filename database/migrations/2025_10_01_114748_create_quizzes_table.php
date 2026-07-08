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
        Schema::create('quizzes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained()->cascadeOnDelete(); // link to course
            $table->string('title'); // quiz title
            $table->text('description')->nullable(); // optional description
            $table->unsignedInteger('time_limit')->nullable(); // in minutes
            $table->unsignedInteger('total_marks')->default(0); // sum of marks from questions
            $table->unsignedTinyInteger('pass_percentage')->default(60); // passing %
            $table->boolean('published')->default(false); // publish/unpublish quiz
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('quizzes');
    }
};
