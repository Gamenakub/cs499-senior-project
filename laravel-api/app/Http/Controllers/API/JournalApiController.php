<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\JournalApiRequest;
use App\Http\Resources\JournalApiResource;
use App\Jobs\FetchArticlesJob\SyncJournalJob;
use App\Models\JournalApi;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Gate;

class JournalApiController extends Controller
{

    public function index()
    {
        $apis = JournalApi::query()->get();

        $apis = $apis->map(function ($api) {

            $done = Cache::get("sync_done_{$api->id}", 0);
            $total = Cache::get("sync_total_{$api->id}", 0);
            $stage = Cache::get("sync_stage_{$api->id}");
            $message = Cache::get("sync_message_{$api->id}");
            $progress = $total > 0
                ? round(($done / $total) * 100, 2)
                : 0;

            return [
                ...$api->toArray(),
                'progress' => $progress,
                'done' => $done,
                'total' => $total,
                'stage' => $stage,
                'message' => $message,
            ];
        });

        return response()->json([
            'data' => $apis
        ]);
    }

    public function store(JournalApiRequest $request)
    {
        Gate::authorize('create', JournalApi::class);
        $journalApi = JournalApi::create($request->validated());
        return (new JournalApiResource($journalApi))->response()->setStatusCode(201);
    }

    public function show(JournalApi $journalApi)
    {
        Gate::authorize('view', JournalApi::class);
        return new JournalApiResource($journalApi);
    }

    public function update(JournalApiRequest $request, JournalApi $journalApi)
    {
        $journalApi->update($request->validated());
        return new JournalApiResource($journalApi);
    }

    public function destroy(JournalApi $journalApi)
    {
        Gate::authorize('delete', JournalApi::class);
        $journalApi->delete();
        return response()->json(['message' => 'deleted']);
    }

    public function sync(JournalApi $journalApi)
    {
        Gate::authorize('sync', JournalApi::class);

        Cache::forget("sync_stage_{$journalApi->id}");
        Cache::forget("sync_message_{$journalApi->id}");

        dispatch(new SyncJournalJob($journalApi->id));

        return response()->json([
            'message' => 'sync started'
        ]);
    }

    public function progress($id)
    {
        $done = Cache::get("sync_done_$id", 0);
        $total = Cache::get("sync_total_$id", 0);

        return response()->json([
            'done' => $done,
            'total' => $total,
            'progress' => $total > 0 ? round(($done / $total) * 100, 2) : 0,
        ]);
    }
}
