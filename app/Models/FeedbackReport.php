<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FeedbackReport extends Model
{
    protected $fillable = [
        'session_id',
        'overall_score',
        'summary',
        'strengths',
        'weaknesses',
        'improved_answers',
    ];

    protected $casts = [
        'strengths' => 'array',
        'weaknesses' => 'array',
        'improved_answers' => 'array',
    ];

    public function session()
    {
        return $this->belongsTo(InterviewSession::class, 'session_id');
    }
}
