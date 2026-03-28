<?php

namespace App\Services;

use App\Repositories\ArticleRepository;
use App\Helpers\ArticleMapper;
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
        $mapped = ArticleMapper::map($data);
        $mapped['article_id'] = (string) Str::uuid();

        $this->repo->upsert($mapped);

        return $mapped['article_id'];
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

    public function updateStatus($id, $status)
    {
        $this->repo->updateStatus($id, $status);
    }

    public function toggleInclude($id, $include)
    {
        $status = $include ? 'include' : 'exclude';
        $this->repo->updateStatus($id, $status);
    }

    public function delete($id)
    {
        $this->repo->delete($id);
    }

    public function saveImported()
    {
        $this->repo->updateSyncStatus('pending', 'saved');
    }

    public function getBySync()
    {
        return collect($this->repo->getBySyncStatus('pending'))->map(
            fn($r) => ArticleMapper::map($r->get('a')->getProperties()->toArray())
        );
    }

    public function getByVolume($journal, $volume)
    {
        return collect($this->repo->getByVolume($journal, $volume))->map(function ($r) {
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
