<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\JournalApiRequest;
use App\Http\Resources\JournalApiResource;
use App\Jobs\FetchArticlesJob\SyncJournalJob;
use App\Models\JournalApi;
use Illuminate\Support\Facades\Gate;

class JournalApiController extends Controller
{
    public function index()
    {
        Gate::authorize('viewAny', JournalApi::class);
        return JournalApiResource::collection(JournalApi::all());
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

        dispatch(new SyncJournalJob($journalApi->id));

        return response()->json([
            'message' => 'sync started'
        ]);
    }
}
