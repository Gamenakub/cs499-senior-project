<?php

namespace App\Jobs\FetchArticlesJob;

use App\Models\JournalApi;
use App\Services\ArticleService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Cache;

class FinalizeSyncJob implements ShouldQueue
{
    use Dispatchable, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct(public int $journalApiId) {}

    /**
     * Execute the job.
     */
    public function handle()
    {
        $journalApi = JournalApi::findOrFail($this->journalApiId);

        $journalApi->update([
            'sync_status' => 'done'
        ]);

        Cache::forget("sync_raw_{$this->journalApiId}");
        Cache::forget("sync_processed_{$this->journalApiId}");
        Cache::forget("sync_ids_{$this->journalApiId}");
    }
}
