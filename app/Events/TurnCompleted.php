<?php

namespace App\Events;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class TurnCompleted implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(public string $sessionId, public array $turnData)
    {
    }

    public function broadcastOn(): PrivateChannel
    {
        return new PrivateChannel("session.{$this->sessionId}");
    }

    public function broadcastAs(): string
    {
        return 'turn.completed';
    }

    public function broadcastWith(): array
    {
        return $this->turnData;
    }
}
