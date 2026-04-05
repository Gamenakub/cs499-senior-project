<?php

namespace App\Jobs\FetchArticlesJob;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Bus;
use App\Repositories\ArticleRepository;
use Illuminate\Support\Facades\Cache;

class AnalyzeTopicsJob implements ShouldQueue
{
    use Dispatchable, Queueable, SerializesModels;

    public $timeout = 600;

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

        foreach ($chunks as $chunk) {
            $jobs[] = new MapTopicsChunkJob($chunk);
            $jobs[] = new AnalyzeArticlesChunkJob($chunk, $this->journalApiId);
        }

        Bus::batch($jobs)
            ->then(function () {
                FinalizeSyncJob::dispatch($this->journalApiId);
            })
            ->dispatch();
    }
}
