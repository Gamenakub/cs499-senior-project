<?php

namespace App\Jobs\FetchArticlesJob;

use App\Events\SyncProgressUpdated;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Bus;
use App\Repositories\ArticleRepository;
use Illuminate\Support\Facades\Cache;
use Throwable;

class AnalyzeTopicsJob implements ShouldQueue
{
    use Dispatchable, Queueable, SerializesModels;

    public $timeout = 900;

    public function __construct(public int $journalApiId) {}

    public function handle(ArticleRepository $repo): void
    {
        $records = $repo->getBySyncStatus(
            $this->journalApiId,
            'syncing',
        );

        $articles = collect($records)->map(function ($r) {
            return [
                "article_id" => $r->get('article_id'),
                "article_url" => $r->get('article_url'),
                "subject" => $r->get('keywords') ?? [],
            ];
        })->filter(fn($a) => !empty($a['article_url']))
            ->values()
            ->all();

        if (empty($articles)) {
            return;
        }

        $total = count($articles);

        Cache::put("sync_total_{$this->journalApiId}", $total, now()->addMinutes(30));
        Cache::put("sync_done_{$this->journalApiId}", 0, now()->addMinutes(30));

        $chunks = array_chunk($articles, 10);

        $jobs = [];
        broadcast(new SyncProgressUpdated(
            $this->journalApiId,
            'syncing',
            0,
            "กำลังประมวลผลข้อมูล 0/{$total}"
        ));
        Cache::put("sync_stage_{$this->journalApiId}", 'syncing');
        Cache::put("sync_message_{$this->journalApiId}", "กำลังประมวลผลข้อมูล 0/{$total}");

        foreach ($chunks as $chunk) {
            $jobs[] = new MapTopicsChunkJob($chunk);
            $jobs[] = new AnalyzeArticlesChunkJob($chunk, $this->journalApiId);
        }

        $journalApiId = $this->journalApiId;

        Bus::batch($jobs)
            ->then(function () use ($journalApiId) {
                FinalizeSyncJob::dispatch($journalApiId);
            })
            ->catch(function () use ($journalApiId) {
                FinalizeSyncJob::dispatch($journalApiId);
            })
            ->dispatch();
    }
}
