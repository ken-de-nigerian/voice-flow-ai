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
        Schema::create('feedback_reports', function (Blueprint $table) {
            $table->id();
            $table->uuid('session_id')->unique();
            $table->foreign('session_id')->references('id')->on('interview_sessions')->cascadeOnDelete();
            $table->unsignedTinyInteger('overall_score');
            $table->text('summary');
            $table->json('strengths');
            $table->json('weaknesses');
            $table->json('improved_answers');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('feedback_reports');
    }
};
