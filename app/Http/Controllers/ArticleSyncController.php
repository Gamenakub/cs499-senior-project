<?php

namespace App\Http\Controllers;

use App\Models\JournalApi;
use Illuminate\Http\Request;

class ArticleSyncController extends Controller
{

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $journalApis = JournalApi::query()->get();
        return view('article-sync.index', [
            'journalApis' => $journalApis
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        JournalApi::create($request->all());

        return redirect()->route('article-sync.index');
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
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
