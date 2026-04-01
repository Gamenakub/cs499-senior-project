<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\SearchResult;
use App\Models\SearchSession;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Services\ArticleService;

class SearchSessionController extends Controller
{
    public function search(Request $request)
    {
        $request->validate([
            'query' => 'nullable|string',
            'year_from' => 'nullable|integer',
            'year_to' => 'nullable|integer',
            'authors' => 'nullable|array',
            'journal_id' => 'nullable|string',
            'issue_id' => 'nullable|string',
        ]);

        if (
            !$request->filled('query') &&
            !$request->filled('year_from') &&
            !$request->filled('year_to') &&
            !$request->filled('authors') &&
            !$request->filled('journal_id') &&
            !$request->filled('issue_id')
        ) {
            return response()->json([
                'message' => 'At least one search parameter is required.'
            ], 422);
        }

        $isAdvanced = $this->isAdvanced($request);

        $payload = [
            'query' => $request->input('query'),
            'k' => 20,
            'year_from' => $request->input('year_from'),
            'year_to' => $request->input('year_to'),
            'authors' => $request->input('authors', []),
            'journal_id' => $request->input('journal_id'),
            'issue_id' => $request->input('issue_id'),
        ];

        Log::info("================authors==============");
        Log::info($request->input('authors'));

        $endpoint = $isAdvanced ? '/search-advance' : '/search';

        $response = Http::timeout(0)
            ->post(env('PYTHON_API_URL') . $endpoint, $payload);

        $data = $response->json();

        $results = $data['results'] ?? [];
        $narrower = $data['narrower_topics'] ?? [];
        $broader = $data['broader_topics'] ?? [];

        $payload = [
            'query' => $request->input('query'),
            'year_from' => $request->input('year_from'),
            'year_to' => $request->input('year_to'),
            'authors' => $request->input('authors', []),
            'journal_id' => $request->input('journal_id'),
            'issue_id' => $request->input('issue_id'),
        ];

        $session = SearchSession::create([
            'user_id' => auth()->id(),
            'payload' => $payload,
            'narrower_topics' => $narrower,
            'broader_topics' => $broader,
        ]);

        $data = [];

        foreach ($results as $i => $r) {
            $data[] = [
                'search_session_id' => $session->id,
                'article_id' => $r['id'],
                'score' => $r['score'],
                'rank' => $i + 1,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        SearchResult::insert($data);

        return response()->json([
            'data' => [
                'id' => $session->id,
                'payload' => $session->payload,
                'narrower_topics' => $narrower,
                'broader_topics' => $broader,
                'created_at' => $session->created_at
            ]
        ]);
    }

    private function isAdvanced(Request $request): bool
    {
        return
            $request->filled('year_from') ||
            $request->filled('year_to') ||
            $request->filled('authors') ||
            $request->filled('journal_id') ||
            $request->filled('issue_id');
    }

    public function getResults($sessionId, Request $request, ArticleService $articleService)
    {
        $pageSize = $request->get('pageSize', 10);

        $results = SearchResult::where('search_session_id', $sessionId)
            ->orderBy('rank')
            ->paginate($pageSize);

        $results->getCollection()->transform(function ($item) use ($articleService) {
            $item->article = $articleService->find($item->article_id);
            return $item;
        });

        return response()->json([
            'data' => $results->items(),
            'meta' => [
                'current_page' => $results->currentPage(),
                'last_page' => $results->lastPage(),
                'per_page' => $results->perPage(),
                'total' => $results->total(),
            ]
        ]);
    }

    public function history()
    {
        $sessions = SearchSession::where('user_id', auth()->id())
            ->latest()
            ->paginate(10);

        $data = collect($sessions->items())->map(function ($session) {
            return [
                'id' => $session->id,
                'payload' => $session->payload,
                'narrower_topics' => $session->narrower_topics ?? [],
                'broader_topics' => $session->broader_topics ?? [],
                'created_at' => $session->created_at,
            ];
        });

        return response()->json([
            'data' => $data,
            'meta' => [
                'current_page' => $sessions->currentPage(),
                'last_page' => $sessions->lastPage(),
                'per_page' => $sessions->perPage(),
                'total' => $sessions->total(),
            ]
        ]);
    }

    public function show($id)
    {
        $session = SearchSession::where('user_id', auth()->id())
            ->findOrFail($id);

        return response()->json([
            'data' => [
                'id' => $session->id,
                'payload' => $session->payload,
                'narrower_topics' => $session->narrower_topics ?? [],
                'broader_topics' => $session->broader_topics ?? [],
                'created_at' => $session->created_at
            ]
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
