<?php

namespace App\Events;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class TranscriptPartial implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(public string $sessionId, public string $partial)
    {
    }

    public function broadcastOn(): PrivateChannel
    {
        return new PrivateChannel("session.{$this->sessionId}");
    }

    public function broadcastAs(): string
    {
        return 'transcript.partial';
    }

    public function broadcastWith(): array
    {
        return ['partial' => $this->partial, 'session_id' => $this->sessionId];
    }
}
