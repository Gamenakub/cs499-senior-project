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

        $articleIds = DB::table('user_article_collections')
            ->where('user_id', $user->id)
            ->pluck('article_id')
            ->toArray();

        if (empty($articleIds)) {
            return response()->json([
                'data' => []
            ]);
        }

        $articles = $service->findMany($articleIds);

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

    public function isFavorite($articleId)
    {
        $user = auth()->user();

        $exists = DB::table('user_article_collections')
            ->where('user_id', $user->id)
            ->where('article_id', $articleId)
            ->exists();

        return response()->json([
            'is_favorite' => $exists
        ]);
    }

    public function checkFavorites(Request $request)
    {
        $user = auth()->user();

        $ids = $request->input('article_ids', []);

        if (empty($ids)) {
            return response()->json([
                'data' => []
            ]);
        }

        $favorites = DB::table('user_article_collections')
            ->where('user_id', $user->id)
            ->whereIn('article_id', $ids)
            ->pluck('article_id')
            ->toArray();

        $result = collect($ids)->mapWithKeys(function ($id) use ($favorites) {
            return [$id => in_array($id, $favorites)];
        });

        return response()->json([
            'data' => $result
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
