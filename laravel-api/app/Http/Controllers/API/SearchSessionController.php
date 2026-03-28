<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\SearchResult;
use App\Models\SearchSession;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Services\Neo4jService;
use Illuminate\Support\Facades\Log;

class SearchSessionController extends Controller
{
    public function search(Request $request)
    {
        $request->validate([
            'query' => 'required|string',
        ]);

        $query = $request->input('query');

        $response = Http::timeout(0)
        ->post(env('PYTHON_API_URL') . '/search', [
            'query' => $query,
            'k' => 20
        ]);

        $results = $response->json();

        $session = SearchSession::create([
            'user_id' => auth()->id(),
            'query' => $query
        ]);

        foreach ($results as $i => $r) {
            SearchResult::create([
                'search_session_id' => $session->id,
                'article_id' => $r['id'],
                'score' => $r['score'],
                'rank' => $i + 1
            ]);
        }

        return response()->json([
            'id' => $session->id,
            'query' => $session->query,
            'created_at' => $session->created_at
        ]);
    }

    public function getResults($sessionId, Request $request, Neo4jService $neo4j)
    {
        $pageSize = $request->get('pageSize', 10);

        $results = SearchResult::where('search_session_id', $sessionId)
            ->orderBy('rank')
            ->paginate($pageSize);

        Log::info($results);
        $results->getCollection()->transform(function ($item) use ($neo4j) {
            $item->article = $neo4j->findArticleById($item->article_id);
            return $item;
        });

        return response()->json($results);
    }

    public function history()
    {
        $sessions = SearchSession::where('user_id', auth()->id())
            ->latest()
            ->paginate(10);

        return response()->json($sessions);
    }

    public function show($id)
    {
        $session = SearchSession::where('user_id', auth()->id())
            ->findOrFail($id);

        return response()->json([
            'id' => $session->id,
            'query' => $session->query,
            'created_at' => $session->created_at
        ]);
    }

    public function destroy($id)
    {
        $session = SearchSession::where('user_id', auth()->id())
            ->findOrFail($id);

        $session->delete();

        return response()->json([
            'message' => 'Deleted'
        ]);
    }
}
