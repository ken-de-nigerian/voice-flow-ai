<?php

namespace App\Http\Controllers;

use App\Jobs\GenerateFeedbackReport;
use App\Models\InterviewSession;
use App\Services\AgentService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;

class SessionController extends Controller
{
    public function __construct(private AgentService $agentService)
    {
    }

    public function index(Request $request)
    {
        $sessions = InterviewSession::where('user_id', $request->user()->id)
            ->with('feedbackReport:id,session_id,overall_score')
            ->whereIn('status', ['completed', 'ended'])
            ->orderByDesc('started_at')
            ->limit(20)
            ->get(['id', 'interview_type', 'job_role', 'status', 'started_at', 'ended_at']);

        return Inertia::render('Dashboard', ['sessions' => $sessions]);
    }

    public function start(Request $request)
    {
        $validated = $request->validate([
            'interview_type' => ['required', 'in:behavioral,technical,role_specific'],
            'job_role' => ['required', 'string', 'max:120'],
            'question_count' => ['sometimes', 'integer', 'min:4', 'max:8'],
        ]);

        if (InterviewSession::where('user_id', $request->user()->id)
            ->where('status', 'active')
            ->exists()) {
            return back()->withErrors(['session' => 'You already have an active session.']);
        }

        $session = InterviewSession::create([
            'id' => (string) Str::uuid(),
            'user_id' => $request->user()->id,
            'interview_type' => $validated['interview_type'],
            'job_role' => $validated['job_role'],
            'question_count' => $validated['question_count'] ?? 5,
            'status' => 'active',
            'started_at' => now(),
        ]);

        $agentResponse = $this->agentService->startSession(
            sessionId: $session->id,
            userId: $request->user()->id,
            interviewType: $session->interview_type,
            jobRole: $session->job_role,
            questionCount: $session->question_count,
        );

        $session->update(['room_name' => $agentResponse['room_name']]);

        return Inertia::render('Interview', [
            'session' => $session,
            'livekitToken' => $agentResponse['livekit_token'],
            'roomName' => $agentResponse['room_name'],
        ]);
    }

    public function end(Request $request, InterviewSession $session)
    {
        abort_if($session->user_id !== $request->user()->id, 403);

        $this->agentService->endSession($session->id);
        $session->update(['status' => 'ended', 'ended_at' => now()]);

        return redirect()->route('dashboard');
    }

    public function show(Request $request, InterviewSession $session)
    {
        abort_if($session->user_id !== $request->user()->id, 403);
        abort_if($session->status !== 'active', 404);

        return Inertia::render('Interview', [
            'session' => $session,
            'roomName' => $session->room_name,
            'livekitToken' => null,
        ]);
    }

    public function complete(Request $request, string $id)
    {
        $session = InterviewSession::findOrFail($id);

        $session->update(['status' => 'completed', 'ended_at' => now()]);
        GenerateFeedbackReport::dispatch($session->id);

        return response()->json(['status' => 'ok']);
    }
}
