<?php

namespace App\Http\Controllers;

use App\Enums\JournalApiStatus;
use App\Http\Requests\JournalApiRequest;
use App\Jobs\SyncJournalApiJob;
use App\Models\JournalApi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use PhpParser\Node\Scalar\String_;
use SimpleXMLElement;

class JournalApiController extends Controller
{

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $journalApis = JournalApi::query()->get();
        return view('journal-apis.index', [
            'apis' => $journalApis
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('journal-apis.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(JournalApiRequest $request)
    {
        $journalApi = new JournalApi();
        $data = $request->validated();
        $journalApi->fill($data)->save();

        return redirect()->route('journal-apis.index');
    }


    /**
     * Display the specified resource.
     */
    public function show(JournalApi $journalApi)
    {
        return view('journal-apis.show', ['journalApi' => $journalApi]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(JournalApi $journalApi)
    {
        return view('journal-apis.edit',['journalApi' => $journalApi]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(JournalApiRequest $request, JournalApi $journalApi)
    {
        $data = $request->validated();
        $journalApi->fill($data)->save();
        $journalApi->save();

        return redirect()->route('journal-apis.index');
    }

    public function updateStatus(Request $request, JournalApi $journalApi)
    {
        $journalApi->update([
            'status' => $request->boolean('status')
                ? JournalApiStatus::ACTIVE
                : JournalApiStatus::INACTIVE,
        ]);

        return back();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(JournalApi $journalApi)
    {
        $journalApi->delete();
        return redirect()->route('journal-apis.index');
    }

    public function sync(JournalApi $journalApi)
    {
        SyncJournalApiJob::dispatch($journalApi->id);

        return back()->with('status', 'Sync started');
    }


}
