<?php

namespace App\Services;

use App\Helpers\IssueMapper;
use App\Helpers\JournalMapper;
use App\Repositories\JournalRepository;

class JournalService
{
    protected $repo;

    public function __construct(JournalRepository $repo)
    {
        $this->repo = $repo;
    }

    public function getAll($page = 1, $limit = 10)
    {
        $skip = ($page - 1) * $limit;

        $records = $this->repo->getAll($limit, $skip);

        $journals = collect($records)->map(function ($r) {
            $j = $r->get('j')->getProperties()->toArray();

            $j['volumes_count'] = $r->get('volumes_count');
            $j['articles_count'] = $r->get('articles_count');

            return JournalMapper::map($j);
        });

        $statsRecord = $this->repo->getStats();

        $stats = [
            'total' => $statsRecord->get('total'),
            'included' => $statsRecord->get('included'),
            'excluded' => $statsRecord->get('excluded'),
        ];

        return compact('journals', 'stats');
    }

    public function find($id)
    {
        $record = $this->repo->findWithVolumes($id);

        if (!$record) return null;

        $j = $record->get('j')->getProperties()->toArray();

        $journal = JournalMapper::map($j);

        $journal['volumes'] = collect($record->get('volumes')->toArray())
            ->map(fn($v) => IssueMapper::map($v->toArray()))
            ->values();

        return $journal;
    }
}
