<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Turn extends Model
{
    protected $fillable = [
        'session_id',
        'turn_index',
        'user_transcript',
        'ai_question',
        'per_turn_feedback',
        'per_turn_score',
    ];

    public function session()
    {
        return $this->belongsTo(InterviewSession::class, 'session_id');
    }
}
