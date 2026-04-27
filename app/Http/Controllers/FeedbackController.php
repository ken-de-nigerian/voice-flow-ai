<?php

namespace App\Http\Controllers;

use App\Models\InterviewSession;
use Illuminate\Http\Request;
use Inertia\Inertia;

class FeedbackController extends Controller
{
    public function show(Request $request, InterviewSession $session)
    {
        abort_if($session->user_id !== $request->user()->id, 403);

        $session->load(['feedbackReport', 'turns']);

        return Inertia::render('Feedback', [
            'session' => $session,
            'report' => $session->feedbackReport,
        ]);
    }
}
