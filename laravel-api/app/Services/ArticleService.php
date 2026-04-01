<?php

namespace App\Services;

use App\Enums\ArticleStatus;
use App\Models\JournalApi;
use App\Repositories\ArticleRepository;
use App\Helpers\ArticleMapper;
use Illuminate\Support\Facades\Http;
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
        $data['article_id'] = (string) Str::uuid();

        $id = $data['article_id'];

        $this->repo->upsert($data);

        $check = $this->repo->findById($id);

        return $data['article_id'];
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
        JournalApi::where('id', $journalApiId)
            ->update(['sync_status' => 'syncing']);

        $articles = $this->repo->getBySyncStatus('done');

        $payload = collect($articles)->map(function ($r) {

            $a = $r->get('a')->getProperties()->toArray();

            return [
                'article_id' => $a['article_id'] ?? null,
                'title_en' => $a['title_en'] ?? null,
                'title_th' => $a['title_th'] ?? null,
                'abstract_en' => $a['abstract_en'] ?? null,
                'abstract_th' => $a['abstract_th'] ?? null,
                'keywords' => $a['keywords'] ?? [],
                'article_url' => $a['article_url'] ?? null,
            ];
        })->values();

        Http::timeout(0)
            ->post(env('PYTHON_API_URL') . '/topics/analyze', [
                'journal_api_id' => $journalApiId,
                'articles' => $payload
            ]);

        return [
            'message' => 'LLM processing started',
            'journal_api_status' => 'syncing'
        ];
    }
    public function getBySync()
    {
        return collect($this->repo->getBySyncStatus('done'))->map(function ($r) {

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
