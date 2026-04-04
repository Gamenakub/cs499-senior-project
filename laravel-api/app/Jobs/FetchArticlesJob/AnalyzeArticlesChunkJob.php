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
        $response = Http::timeout(300)->post(
            env('PYTHON_API_URL') . '/analyze',
            $this->articles
        );

        if (!$response->successful()) {
            return;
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
        }
    }
}
