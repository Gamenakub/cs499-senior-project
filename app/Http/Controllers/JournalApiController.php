<?php

namespace App\Http\Controllers;

use App\Models\JournalApi;
use Illuminate\Http\Request;

class JournalApiController extends Controller
{

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $journalApis = JournalApi::query()->get();
        return view('journal-api.index', [
            'journalApis' => $journalApis
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('journal-api.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $journalAPI = new JournalApi([
            'api_name' => $request->get('api_name'),
            'api_endpoint' => $request->get('api_endpoint'),
            'query_parameter' => $request->get('query_parameter'),
            'description' => $request->get('description')]);
        $journalAPI->save();
        return redirect()->route('journal-api.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(JournalApi $journalApi)
    {
        return view('journal-api.edit',['journalApi' => $journalApi]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, JournalApi $journalApi)
    {
        $journalApi->api_name = $request->get('api_name');
        $journalApi->api_endpoint = $request->get('api_endpoint');
        $journalApi->query_parameter = $request->get('query_parameter');
        $journalApi->description = $request->get('description');

        $journalApi->save();

        return redirect()->route('journal-api.index');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(JournalApi $journalApi)
    {
        $journalApi->delete();
        return redirect()->route('journal-api.index');
    }
}
