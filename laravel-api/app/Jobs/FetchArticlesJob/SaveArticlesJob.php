<?php

namespace App\Jobs\FetchArticlesJob;

use App\Models\JournalApi;
use App\Services\ArticleService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Cache;

class SaveArticlesJob implements ShouldQueue
{
    use Dispatchable, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct(public int $journalApiId) {}

    /**
     * Execute the job.
     */
    public function handle(ArticleService $service)
    {
        $journalApi = JournalApi::findOrFail($this->journalApiId);

        $records = Cache::get("sync_processed_{$journalApi->id}", []);

        $ids = [];

        foreach ($records as $r) {

            $r['journal_api_id'] = $this->journalApiId;

            $ids[] = $service->create($r);
        }
        Cache::put("sync_ids_{$journalApi->id}", $ids, now()->addHours(2));
    }
}
