<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Services\ArticleService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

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

        Cache::forget("favorite:{$user->id}:{$articleId}");

        return response()->json([
            'message' => 'added to favorites'
        ]);
    }

    public function isFavorite($articleId)
    {
        $user = auth()->user();

        $key = "favorite:{$user->id}:{$articleId}";
        if (Cache::has($key)) {
            Log::info("Cache HIT: {$key}");
        } else {
            Log::info("Cache MISS: {$key}");
        }
        $exists = Cache::remember($key, 60 * 60 * 24, function () use ($user, $articleId) {
            return DB::table('user_article_collections')
                ->where('user_id', $user->id)
                ->where('article_id', $articleId)
                ->exists();
        });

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

        Cache::forget("favorite:{$user->id}:{$articleId}");

        return response()->json([
            'message' => 'removed from favorites'
        ]);
    }
}
