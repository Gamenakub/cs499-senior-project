<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Services\Neo4jService;
use App\Helpers\ArticleMapper;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ArticleController extends Controller
{
    public function index(Neo4jService $neo4j)
    {
        return response()->json([
            'data' => $neo4j->getArticles()
        ]);
    }

    public function store(Request $request, Neo4jService $neo4j)
    {
        $mapped = ArticleMapper::map($request->all());
        $mapped['article_id'] = (string) Str::uuid();

        $neo4j->upsertArticle($mapped);

        return response()->json([
            'id' => $mapped['article_id']
        ], 201);
    }

    public function show(string $article_id, Neo4jService $neo4j)
    {
        return response()->json([
            'data' => $neo4j->findArticleById($article_id)
        ]);
    }

    public function update(Request $request, string $article_id, Neo4jService $neo4j)
    {
        $neo4j->updateArticleStatus(
            $article_id,
            $request->input('status')
        );

        return response()->json(['message' => 'updated']);
    }

    public function destroy(string $article_id, Neo4jService $neo4j)
    {
        $neo4j->deleteArticle($article_id);

        return response()->json(['message' => 'deleted']);
    }

    public function updateStatus(Request $request, string $article_id, Neo4jService $neo4j)
    {
        $status = $request->boolean('include') ? 'include' : 'exclude';

        $neo4j->updateArticleStatus($article_id, $status);

        return response()->json(['message' => 'status updated']);
    }

    public function saveImported(Neo4jService $neo4j)
    {
        $neo4j->updateSyncStatus('pending', 'saved');

        return response()->json([
            'message' => 'Articles saved successfully.'
        ]);
    }

    public function indexByVolume($journal, $volume, Neo4jService $neo4j)
    {
        return response()->json([
            'data' => $neo4j->getArticlesByVolume($journal, $volume)
        ]);
    }

    public function indexBySync($journalApi, Neo4jService $neo4j)
    {
        return response()->json([
            'data' => $neo4j->getArticlesBySyncStatus('pending')
        ]);
    }

    public function showWithRelation($journal, $volume, string $article_id, Neo4jService $neo4j)
    {
        return response()->json([
            'data' => $neo4j->findArticleById($article_id)
        ]);
    }

    public function showBySync($journalApi, string $article_id, Neo4jService $neo4j)
    {
        return response()->json([
            'data' => $neo4j->findArticleById($article_id)
        ]);
    }
}
