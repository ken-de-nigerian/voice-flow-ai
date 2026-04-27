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
        Schema::create('turns', function (Blueprint $table) {
            $table->id();
            $table->uuid('session_id');
            $table->foreign('session_id')->references('id')->on('interview_sessions')->cascadeOnDelete();
            $table->unsignedTinyInteger('turn_index');
            $table->text('user_transcript');
            $table->text('ai_question');
            $table->text('per_turn_feedback')->nullable();
            $table->unsignedTinyInteger('per_turn_score')->nullable();
            $table->timestamps();
            $table->index(['session_id', 'turn_index']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('turns');
    }
};
