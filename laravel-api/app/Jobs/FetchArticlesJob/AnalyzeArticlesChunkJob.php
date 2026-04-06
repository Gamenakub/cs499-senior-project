<?php

namespace App\Jobs\FetchArticlesJob;

use App\Models\ArticleClassification;
use App\Repositories\ArticleRepository;
use Illuminate\Bus\Batchable;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use App\Events\SyncProgressUpdated;
use Throwable;

class AnalyzeArticlesChunkJob implements ShouldQueue
{
    use Dispatchable, Queueable, SerializesModels, Batchable;

    public $timeout = 300;

    public function __construct(
        public array $articles,
        public int $journalApiId
    ) {}

    public function handle(ArticleRepository $repo): void
    {
        if ($this->batch()?->cancelled()) {
            return;
        }

        $response = Http::timeout(280)->post(
            env('PYTHON_API_URL') . '/analyze',
            $this->articles
        );

        if (!$response->successful()) {
            throw new \Exception('Analyze API failed');
        }

        $data = $response->json();

        if (!is_array($data)) {
            return;
        }

        $processedIds = [];

        foreach ($data as $item) {
            $id = $item['article_id'] ?? null;
            $relevant = $item['relevant'] ?? false;

            if (!$id) continue;

            $processedIds[] = $id;

            ArticleClassification::updateOrCreate(
                [
                    'article_id' => $id,
                    'journal_id' => $this->journalApiId
                ],
                [
                    'status' => $relevant ? 'include' : 'exclude'
                ]
            );
        }

        if (!empty($processedIds)) {
            $repo->markArticlesDone($processedIds);

            $done = Cache::increment(
                "sync_done_{$this->journalApiId}",
                count($processedIds)
            );

            $total = Cache::get("sync_total_{$this->journalApiId}", 1);

            $progress = round(($done / $total) * 100, 2);

            broadcast(new SyncProgressUpdated(
                $this->journalApiId,
                'syncing',
                $progress,
                "กำลังประมวลผล {$done}/{$total}"
            ));

            Cache::put("sync_stage_{$this->journalApiId}", 'syncing', now()->addMinutes(30));
            Cache::put("sync_message_{$this->journalApiId}", "กำลังประมวลผล {$done}/{$total}", now()->addMinutes(30));
        }
    }

    public function failed(Throwable $e)
    {
        $this->batch()?->cancel();
    }
}
