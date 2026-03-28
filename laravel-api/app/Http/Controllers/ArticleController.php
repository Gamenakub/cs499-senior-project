<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Journal;
use App\Models\JournalApi;
use App\Models\Volume;
use App\Enums\ArticleStatus;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function updateStatus(Request $request, Article $article)
    {
        $article->update([
            'status' => $request->boolean('include')
                ? ArticleStatus::INCLUDE
                : ArticleStatus::EXCLUDE,
        ]);

        return back();
    }

    public function saveImported(JournalApi $journalApi)
    {
        Article::query()
            ->where('journal_api_id', $journalApi->id)
            ->where('sync_status', 'pending')
            ->update([
                'sync_status' => 'saved',
            ]);

        $journalApi->update([
            'sync_status' => 'idle',
        ]);

        return redirect()->route('journal-apis.index')->with('success', 'Articles saved successfully.');
    }
    /**
     * List articles by journal + volume
     */

    public function indexByVolume(Journal $journal, Volume $volume)
    {
        $articles = Article::query()
            ->where('journal_id', $journal->id)
            ->where('volume_id', $volume->id)
            ->where('sync_status', 'saved')
            ->latest()
            ->get();

        return view('articles.index', compact(
            'journal',
            'volume',
            'articles'
        ));
    }

    public function indexBySync(JournalApi $journalApi)
    {
        $articles = Article::query()
            ->where('journal_api_id', $journalApi->id)
            ->where('sync_status', 'pending')
            ->latest()
            ->get();

        return view('articles.index', compact(
            'journalApi',
            'articles'
        ));
    }


    /**
     * Show article detail
     */
    public function show(Journal $journal, Volume $volume, Article $article)
    {
        return view('articles.show', compact(
            'journal',
            'volume',
            'article'
        ));
    }

    public function showBySync(JournalApi $journalApi, Article $article)
    {
        return view('articles.show', compact('journalApi', 'article'));
    }



    /**
     * Edit article (status only)
     */
    public function edit(Journal $journal, Volume $volume, Article $article)
    {
        return view('articles.edit', compact(
            'journal',
            'volume',
            'article'
        ));
    }

    /**
     * Update article (ONLY status)
     * called from EDIT page
     */
    public function update(
        Request $request,
        Journal $journal,
        Volume $volume,
        Article $article
    ) {
        $validated = $request->validate([
            'status' => ['required', 'in:include,exclude'],
        ]);

        $article->update([
            'status' => ArticleStatus::from($validated['status']),
        ]);

        return redirect()
            ->route('articles.show', [$journal, $volume, $article])
            ->with('success', 'Article updated successfully.');
    }
    /**
     * Delete article
     */
    public function destroy(Journal $journal, Volume $volume, Article $article)
    {
        $article->delete();

        return redirect()
            ->route('articles.index', [$journal, $volume])
            ->with('success', 'Article deleted successfully.');
    }
}
