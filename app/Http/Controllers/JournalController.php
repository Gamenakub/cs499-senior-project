<?php

namespace App\Http\Controllers;

use App\Models\Journal;
use Illuminate\Http\Request;

class JournalController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $journals = Journal::query()
            ->withCount([
                'volumes',
                'articles as articles_count' => function ($query) {
                    $query->where('sync_status', 'saved');
                },
            ])
            ->orderBy('name')
            ->paginate(10);

        return view('journals.index', compact('journals'));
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
                    ->orderByDesc('year')
                    ->orderByDesc('volume');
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
