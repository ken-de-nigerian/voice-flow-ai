<?php

namespace App\Console\Commands;

use App\Listeners\AgentEventListener;
use Illuminate\Console\Command;

class AgentListen extends Command
{
    protected $signature = 'agent:listen';

    protected $description = 'Listen for LiveKit agent Redis events and relay to clients via Reverb';

    public function handle(): void
    {
        $this->info('[AgentListen] Starting Redis subscription...');

        (new AgentEventListener)->listen();
    }
}
