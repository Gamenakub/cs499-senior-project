<?php

namespace App\Events;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class SyncProgressUpdated implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public int $journalApiId,
        public string $stage,
        public int $progress,
        public string $message
    ) {}

    public function broadcastOn(): array
    {
        return [
            new PrivateChannel("journal-sync.{$this->journalApiId}")
        ];
    }

    public function broadcastAs(): string
    {
        return 'SyncProgressUpdated';
    }
}
