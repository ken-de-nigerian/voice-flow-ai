<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use RuntimeException;

class AgentService
{
    public function startSession(
        string $sessionId,
        int $userId,
        string $interviewType,
        string $jobRole,
        int $questionCount = 5
    ): array {
        $response = Http::withHeaders(['X-Internal-Secret' => config('services.agent.secret')])
            ->timeout(15)
            ->post(config('services.agent.url').'/start-session', [
                'session_id' => $sessionId,
                'user_id' => $userId,
                'interview_type' => $interviewType,
                'job_role' => $jobRole,
                'question_count' => $questionCount,
            ]);

        if (! $response->successful()) {
            throw new RuntimeException('Agent service error: '.$response->body());
        }

        return $response->json();
    }

    public function endSession(string $sessionId): void
    {
        Http::withHeaders(['X-Internal-Secret' => config('services.agent.secret')])
            ->timeout(10)
            ->post(config('services.agent.url').'/end-session', ['session_id' => $sessionId]);
    }
}
