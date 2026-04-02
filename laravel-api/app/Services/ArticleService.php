<?php

namespace App\Services;

use App\Enums\ArticleStatus;
use App\Models\ArticleClassification;
use App\Models\JournalApi;
use App\Repositories\ArticleRepository;
use App\Helpers\ArticleMapper;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class ArticleService
{
    protected $repo;

    public function __construct(ArticleRepository $repo)
    {
        $this->repo = $repo;
    }

    public function getAll()
    {
        return collect($this->repo->getAll(10))->map(function ($r) {
            $article = $r->get('a')->getProperties()->toArray();

            $article['authors'] = $r->get('authors')->toArray();

            $article['issue'] = [
                'id' => $r->get('issue_id'),
                'name_th' => $r->get('issue_name_th'),
                'name_en' => $r->get('issue_name_en'),
            ];

            $article['journal'] = [
                'id' => $r->get('journal_id'),
                'name_th' => $r->get('journal_name_th'),
                'name_en' => $r->get('journal_name_en'),
            ];

            return ArticleMapper::map($article);
        });
    }

    public function create($data)
    {
        if (empty($data['article_id'])) {
            $data['article_id'] = (string) Str::uuid();
        }

        $id = $data['article_id'];

        $this->repo->upsert($data);

        return $id;
    }

    public function filterDuplicateWithNeo4j(array $records): array
    {
        $urls = collect($records)
            ->map(fn($r) => $r['article_url'] ?? null)
            ->filter()
            ->values()
            ->all();

        if (empty($urls)) {
            return [];
        }

        $existing = $this->repo->findExistingUrls($urls);

        $existingMap = array_flip($existing);
        Log::info('URLS', $urls);
        Log::info('EXISTING', $existing);
        return collect($records)
            ->filter(function ($r) use ($existingMap) {
                $url = $r['article_url'] ?? null;
                return $url && !isset($existingMap[$url]);
            })
            ->values()
            ->all();
    }
    public function find($id)
    {
        $record = $this->repo->findById($id);
        if (!$record) return null;

        $article = $record->get('a')->getProperties()->toArray();

        $article['authors'] = $record->get('authors')->toArray();

        $article['issue'] = [
            'id' => $record->get('issue_id'),
            'name_th' => $record->get('issue_name_th'),
            'name_en' => $record->get('issue_name_en'),
        ];

        $article['journal'] = [
            'id' => $record->get('journal_id'),
            'name_th' => $record->get('journal_name_th'),
            'name_en' => $record->get('journal_name_en'),
        ];

        return ArticleMapper::map($article);
    }

    public function findMany(array $ids)
    {
        $results = $this->repo->findManyByIds($ids);

        return collect($results)->map(function ($record) {

            $article = $record->get('a')->getProperties()->toArray();

            $article['authors'] = $record->get('authors')->toArray();

            $article['issue'] = [
                'id' => $record->get('issue_id'),
                'name_th' => $record->get('issue_name_th'),
                'name_en' => $record->get('issue_name_en'),
            ];

            $article['journal'] = [
                'id' => $record->get('journal_id'),
                'name_th' => $record->get('journal_name_th'),
                'name_en' => $record->get('journal_name_en'),
            ];

            return \App\Helpers\ArticleMapper::map($article);
        })->values();
    }

    public function updateStatus($id, $status)
    {
        $this->repo->updateStatus($id, $status);
    }

    public function toggleStatus($id)
    {
        return $this->repo->toggleStatus($id);
    }

    public function delete($id)
    {
        $this->repo->delete($id);
    }

    public function updateSyncStatus($id, $status)
    {
        $this->repo->updateSyncStatusById($id, $status);
    }

    public function saveImported($journalApiId)
    {
        try {

            JournalApi::where('id', $journalApiId)
                ->update(['sync_status' => 'idle']);

            $classifications = ArticleClassification::where('journal_id', $journalApiId)
                ->get(['article_id', 'status']);

            if ($classifications->isEmpty()) {
                return [
                    'message' => 'No classification data found'
                ];
            }

            $rows = $classifications->map(fn($c) => [
                'article_id' => $c->article_id,
                'status' => $c->status,
            ])->toArray();

            $this->repo->bulkUpdateStatus($rows);

            ArticleClassification::where('journal_id', $journalApiId)->delete();

            return [
                'message' => 'save completed',
                'count' => count($rows),
            ];

        } catch (\Throwable $e) {

            Log::error('SAVE IMPORTED ERROR', [
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'message' => $e->getMessage()
            ], 500);
        }
    }

//    public function getBySync($journalApiId)
//    {
//        return collect($this->repo->getBySyncStatus('done', $journalApiId))
//            ->map(function ($r) {
//
//                $article = $r->get('a')->getProperties()->toArray();
//
//                $article['authors'] = $r->get('authors')->toArray();
//
//                $article['issue'] = [
//                    'id' => $r->get('issue_id'),
//                    'name_th' => $r->get('issue_name_th'),
//                    'name_en' => $r->get('issue_name_en'),
//                ];
//
//                $article['journal'] = [
//                    'id' => $r->get('journal_id'),
//                    'name_th' => $r->get('journal_name_th'),
//                    'name_en' => $r->get('journal_name_en'),
//                ];
//
//                return ArticleMapper::map($article);
//            });
//    }


    public function getBySync($journalApiId)
    {
        $classifications = ArticleClassification::where('journal_id', $journalApiId)
            ->get()
            ->keyBy('article_id');

        $ids = $classifications->keys()->toArray();

        if (empty($ids)) {
            return collect([]);
        }

        $results = $this->repo->findManyByIds($ids);

        return collect($results)->map(function ($r) use ($classifications) {

            $article = $r->get('a')->getProperties()->toArray();

            $articleId = $article['article_id'] ?? null;

            $article['status'] = $classifications[$articleId]->status ?? null;

            $article['authors'] = $r->get('authors')->toArray();

            $article['issue'] = [
                'id' => $r->get('issue_id'),
                'name_th' => $r->get('issue_name_th'),
                'name_en' => $r->get('issue_name_en'),
            ];

            $article['journal'] = [
                'id' => $r->get('journal_id'),
                'name_th' => $r->get('journal_name_th'),
                'name_en' => $r->get('journal_name_en'),
            ];

            return ArticleMapper::map($article);
        })->values();
    }

    public function getByIssue($journal, $issue)
    {
        return collect($this->repo->getByVolume($journal, $issue))->map(function ($r) {
            $article = $r->get('a')->getProperties()->toArray();

            $article['authors'] = $r->get('authors')->toArray();

            $article['issue'] = [
                'id' => $r->get('issue_id'),
                'name_th' => $r->get('issue_name_th'),
                'name_en' => $r->get('issue_name_en'),
            ];

            $article['journal'] = [
                'id' => $r->get('journal_id'),
                'name_th' => $r->get('journal_name_th'),
                'name_en' => $r->get('journal_name_en'),
            ];

            return ArticleMapper::map($article);
        });
    }
}
