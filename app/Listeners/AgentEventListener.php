<?php

namespace App\Listeners;

use App\Events\AgentStateChanged;
use App\Events\TranscriptPartial;
use App\Events\TurnCompleted;
use App\Models\Turn;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Redis;
use Throwable;

class AgentEventListener
{
    public function listen(): void
    {
        Log::info('[AgentEventListener] Subscribing to Redis...');

        Redis::psubscribe(
            ['session:*:state', 'session:*:transcript', 'session:*:turn'],
            function (string $message, string $channel) {
                $data = json_decode($message, true);
                $sessionId = $this->extractSessionId($channel);

                if (! $sessionId || ! $data) {
                    return;
                }

                if (str_ends_with($channel, ':state')) {
                    broadcast(new AgentStateChanged($sessionId, $data['state']));
                } elseif (str_ends_with($channel, ':transcript')) {
                    broadcast(new TranscriptPartial($sessionId, $data['partial']));
                } elseif (str_ends_with($channel, ':turn')) {
                    try {
                        Turn::create([
                            'session_id' => $sessionId,
                            'turn_index' => $data['turn_index'],
                            'user_transcript' => $data['user_transcript'],
                            'ai_question' => $data['ai_question'],
                            'per_turn_feedback' => $data['per_turn_feedback'] ?? null,
                            'per_turn_score' => $data['per_turn_score'] ?? null,
                        ]);
                    } catch (Throwable $e) {
                        Log::error('[AgentEventListener] Turn persist failed', ['error' => $e->getMessage()]);
                    }

                    broadcast(new TurnCompleted($sessionId, $data));
                }
            }
        );
    }

    private function extractSessionId(string $channel): ?string
    {
        preg_match('/^session:([^:]+):/', $channel, $m);

        return $m[1] ?? null;
    }
}
