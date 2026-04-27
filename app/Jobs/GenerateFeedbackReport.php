<?php

namespace App\Jobs;

use App\Events\FeedbackReportReady;
use App\Models\FeedbackReport;
use App\Models\InterviewSession;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GenerateFeedbackReport implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 2;

    public int $timeout = 90;

    public function __construct(private string $sessionId)
    {
    }

    public function handle(): void
    {
        $session = InterviewSession::with('turns')->findOrFail($this->sessionId);

        $transcript = $session->turns->map(fn ($t) => "Q: {$t->ai_question}\nA: {$t->user_transcript}")->join("\n\n");

        $system = <<<PROMPT
You are an expert interview coach evaluating a mock job interview.
Role: {$session->job_role}
Interview type: {$session->interview_type}

Analyse the transcript and respond ONLY with valid JSON. No preamble, no markdown.

Schema:
{
  "overall_score": integer (0-100),
  "summary": string,
  "strengths": [string, string],
  "weaknesses": [string, string],
  "improved_answers": [
    { "turn": integer, "question": string, "original_answer": string, "improved_answer": string }
  ]
}
PROMPT;

        $response = Http::withHeaders([
            'x-api-key' => config('services.anthropic.key'),
            'anthropic-version' => '2023-06-01',
            'content-type' => 'application/json',
        ])->post('https://api.anthropic.com/v1/messages', [
            'model' => 'claude-sonnet-4-20250514',
            'max_tokens' => 1500,
            'system' => $system,
            'messages' => [['role' => 'user', 'content' => "Transcript:\n\n{$transcript}"]],
        ]);

        $data = json_decode($response->json('content.0.text'), true);

        if (! $data || ! isset($data['overall_score'])) {
            Log::error('GenerateFeedbackReport: bad Claude response', [
                'session_id' => $this->sessionId,
                'raw' => $response->json('content.0.text'),
            ]);

            throw new \RuntimeException('Invalid Claude response');
        }

        FeedbackReport::create([
            'session_id' => $session->id,
            'overall_score' => $data['overall_score'],
            'summary' => $data['summary'],
            'strengths' => $data['strengths'],
            'weaknesses' => $data['weaknesses'],
            'improved_answers' => $data['improved_answers'],
        ]);

        broadcast(new FeedbackReportReady($session->id));
    }
}
