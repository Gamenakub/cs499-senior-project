<?php

namespace App\Http\Controllers;

use App\Enums\ArticleStatus;
use App\Models\Article;
use App\Models\Journal;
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

        return view('journals.index', compact(
            'journals',
            'stats'
        ));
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

        return view('journals.show', compact('journal'));
    }

    /**
     * Keep for future features
     */
    public function create() {}
    public function store(Request $request) {}
    public function edit(string $id) {}
    public function update(Request $request, string $id) {}
    public function destroy(string $id) {}
}
