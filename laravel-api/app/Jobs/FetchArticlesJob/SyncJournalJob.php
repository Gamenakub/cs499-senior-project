<?php

namespace App\Jobs\FetchArticlesJob;

use App\Models\JournalApi;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Bus;

class SyncJournalJob implements ShouldQueue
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
            'sync_status' => 'syncing'
        ]);

        Bus::chain([
            new FetchOaiRecordsJob($journalApi->id),
            new ProcessRecordsJob($journalApi->id),
            new SaveArticlesJob($journalApi->id),
            new AnalyzeTopicsJob($journalApi->id),
            new FinalizeSyncJob($journalApi->id),
        ])->dispatch();
    }
}
