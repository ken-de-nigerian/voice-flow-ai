<?php

use Illuminate\Support\Facades\Broadcast;
use App\Models\InterviewSession;

Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});

Broadcast::channel('session.{sessionId}', function ($user, string $sessionId) {
    return InterviewSession::where('id', $sessionId)
        ->where('user_id', $user->id)
        ->exists();
});
