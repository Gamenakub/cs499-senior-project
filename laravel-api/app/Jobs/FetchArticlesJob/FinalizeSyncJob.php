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
use Illuminate\Support\Facades\Log;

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

        Cache::forget("sync_raw_{$this->journalApiId}");
        Cache::forget("sync_processed_{$this->journalApiId}");
        Cache::forget("sync_ids_{$this->journalApiId}");
        Cache::forget("sync_total_{$this->journalApiId}");
        Cache::forget("sync_done_{$this->journalApiId}");
        Cache::forget("sync_stage_{$this->journalApiId}");
        Cache::forget("sync_message_{$this->journalApiId}");

        $hasRecords = Cache::get("sync_has_records_{$this->journalApiId}");

        if (!$hasRecords) {
            $status = 'idle';
            $message = 'ไม่มีข้อมูลเพิ่มเติม';
            $journalApi->update([
                'sync_status' => 'idle'
            ]);

        } else {
            $status = 'done';
            $message = 'ดึงข้อมูลเสร็จสิ้น';
            $journalApi->update([
                'sync_status' => 'done'
            ]);

        }
        Log::info('FINALIZE', [
            'hasRecords' => Cache::get("sync_has_records_{$this->journalApiId}"),
        ]);

        broadcast(new SyncProgressUpdated(
            $this->journalApiId,
            $status,
            100,
            $message
        ));
    }
}
