<?php

namespace App\Jobs\FetchArticlesJob;

use App\Events\SyncProgressUpdated;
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
        broadcast(new SyncProgressUpdated(
            $this->journalApiId,
            'fetching',
            0,
            'กำลังจัดเก็บข้อมูลก่อนการประมวลผล'
        ));
        Cache::put("sync_stage_{$this->journalApiId}", 'fetching', now()->addMinutes(30));
        Cache::put("sync_message_{$this->journalApiId}", 'กำลังจัดเก็บข้อมูลก่อนการประมวลผล', now()->addMinutes(30));

        $journalApi = JournalApi::findOrFail($this->journalApiId);

        $records = Cache::get("sync_processed_{$journalApi->id}", []);

        $ids = [];

        foreach ($records as $r) {

            $r['journal_api_id'] = $this->journalApiId;

            $ids[] = $service->create($r);
        }
        Cache::put("sync_ids_{$journalApi->id}", $ids, now()->addHours(2));

        broadcast(new SyncProgressUpdated(
            $this->journalApiId,
            'processing',
            0,
            'กำลังประมวลผลข้อมูล'
        ));
        Cache::put("sync_stage_{$this->journalApiId}", 'fetching');
        Cache::put("sync_message_{$this->journalApiId}", 'กำลังประมวลผลข้อมูล');

    }
}
