<?php

namespace App\Http\Controllers;

use App\Enums\ArticleStatus;
use App\Models\Article;
use App\Models\JournalApi;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function showImported(JournalApi $journalApi)
    {
        $articles = Article::query()
            ->where('journal_api_id', $journalApi->id)
            ->where('sync_status', 'pending')
            ->latest()
            ->get();

        return view('articles.imported', [
            'journalApi' => $journalApi,
            'articles'   => $articles,
        ]);
    }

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
}
