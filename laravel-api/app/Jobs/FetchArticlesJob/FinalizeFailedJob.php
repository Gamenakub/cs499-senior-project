<?php

namespace App\Jobs\FetchArticlesJob;

use App\Events\SyncProgressUpdated;
use App\Models\JournalApi;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Cache;

class FinalizeFailedJob implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(
        public int $journalApiId,
        public string $error
    ) {}

    /**
     * Execute the job.
     */
    public function handle()
    {
        JournalApi::where('id', $this->journalApiId)
            ->update([
                'sync_status' => 'idle'
            ]);

        Cache::put("sync_stage_{$this->journalApiId}", 'failed', now()->addMinutes(30));
        Cache::put("sync_message_{$this->journalApiId}", 'ดึงข้อมูลไม่สำเร็จ', now()->addMinutes(30));

        broadcast(new SyncProgressUpdated(
            $this->journalApiId,
            'failed',
            0,
            'ดึงข้อมูลไม่สำเร็จ'
        ));
    }
}
