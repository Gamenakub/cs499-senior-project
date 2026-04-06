<?php

namespace App\Jobs\FetchArticlesJob;

use App\Exceptions\NoRecordsException;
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

        $id = $journalApi->id;

        Bus::chain([
            new FetchOaiRecordsJob($id),
            new ProcessRecordsJob($id),
            new SaveArticlesJob($id),
            new AnalyzeTopicsJob($id),
            new FinalizeSyncJob($id),
        ])
            ->catch(function ($e) use ($id) {

                if ($e instanceof NoRecordsException) {
                    dispatch(new FinalizeSyncJob($id));
                    return;
                }

                dispatch(new FinalizeFailedJob($id, $e->getMessage()));
            })
            ->dispatch();
    }
}
