<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Services\ArticleService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserArticleCollectionController extends Controller
{
    public function index(ArticleService $service)
    {
        $user = auth()->user();

        $collections = DB::table('user_article_collections')
            ->where('user_id', $user->id)
            ->pluck('article_id');
        $articles = collect($collections)
            ->map(fn($id) => $service->find($id))
            ->filter()
            ->values();

        return response()->json([
            'data' => $articles
        ]);
    }
    public function store($articleId)
    {
        $user = auth()->user();

        $user->collectedArticles()->syncWithoutDetaching([$articleId]);

        return response()->json([
            'message' => 'added to favorites'
        ]);
    }

    public function destroy($articleId)
    {
        $user = auth()->user();

        $user->collectedArticles()->detach($articleId);

        return response()->json([
            'message' => 'removed from favorites'
        ]);
    }
}
