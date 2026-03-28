<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Resources\JournalResource;
use App\Models\Article;
use App\Models\Journal;
use App\Enums\ArticleStatus;
use Illuminate\Http\Request;

class JournalController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $journals = Journal::withCount([
            'volumes',
            'articles as articles_count' => fn ($q) =>
            $q->where('sync_status', 'saved'),
        ])
            ->orderBy('name')
            ->paginate(10);

        $stats = Article::where('sync_status', 'saved')
            ->selectRaw('
            COUNT(*) as total,
            SUM(status = ?) as included,
            SUM(status = ?) as excluded
        ', [
                ArticleStatus::INCLUDE->value,
                ArticleStatus::EXCLUDE->value,
            ])
            ->first();

        return response()->json([
            'journals' => JournalResource::collection($journals),
            'stats' => $stats,
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(Journal $journal)
    {
        $journal->load([
            'volumes' => function ($query) {
                $query->withCount([
                    'articles as articles_count' => function ($q) {
                        $q->where('sync_status', 'saved');
                    }
                ])
                    ->orderBy('volume')
                    ->orderBy('issue');
            }
        ]);

        return new JournalResource($journal);
    }
}
