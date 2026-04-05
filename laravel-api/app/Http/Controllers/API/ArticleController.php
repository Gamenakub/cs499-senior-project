<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\JournalApi;
use App\Services\ArticleService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class ArticleController extends Controller
{
    public function index(ArticleService $service)
    {
        return response()->json([
            'data' => $service->getAll()
        ]);
    }

    public function store(Request $request, ArticleService $service)
    {
        $id = $service->create($request->all());

        return response()->json(['id' => $id], 201);
    }

    public function show(string $id, ArticleService $service)
    {
        return response()->json([
            'data' => $service->find($id)
        ]);
    }

    public function update(Request $request, string $id, ArticleService $service)
    {
        $service->updateStatus($id, $request->input('status'));

        Cache::forget("article:{$id}");

        return response()->json(['message' => 'updated']);
    }

    public function destroy(string $id, ArticleService $service)
    {
        $service->delete($id);

        return response()->json(['message' => 'deleted']);
    }

    public function toggle(string $id, ArticleService $service)
    {
        $status = $service->toggleStatus($id);

        Cache::forget("article:{$id}");

        return response()->json([
            'message' => 'status updated',
            'status' => $status
        ]);
    }

    public function saveImported(JournalApi $journalApi, ArticleService $service)
    {
        $result = $service->saveImported($journalApi->id);

        return response()->json($result);
    }

    public function indexByIssue($journal, $issue, ArticleService $service)
    {
        $articles = collect($service->getByIssue($journal, $issue));

        $first = $articles->first();

        if (!$first) {
            return response()->json([
                'id' => null,
                'name' => null,
                'journal' => null,
                'articles' => []
            ]);
        }

        return response()->json([
            'id' => $first['issue']['id'] ?? null,

            'name' => [
                'th' => $first['issue']['name']['th'] ?? null,
                'en' => $first['issue']['name']['en'] ?? null,
            ],

            'journal' => [
                'id' => $first['journal']['id'] ?? null,
                'name' => [
                    'th' => $first['journal']['name']['th'] ?? null,
                    'en' => $first['journal']['name']['en'] ?? null,
                ],
            ],

            'articles' => $articles->map(function ($article) {
                return collect($article)->except([
                    'journal',
                    'issue',
                ]);
            })->values()
        ]);
    }

    public function indexBySync(JournalApi $journalApi, ArticleService $service)
    {
        return response()->json([
            'journal_api' => $journalApi,
            'articles' => $service->getBySync($journalApi->id)
        ]);
    }

    public function showWithRelation($journal, $volume, string $id, ArticleService $service)
    {
        return response()->json([
            'data' => $service->find($id)
        ]);
    }

    public function showBySync(string $id, ArticleService $service)
    {
        return response()->json([
            'data' => $service->find($id)
        ]);
    }
}
