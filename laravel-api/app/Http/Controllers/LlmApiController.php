<?php

namespace App\Http\Controllers;

use App\Models\LlmApi;
use App\Enums\LlmApiStatus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class LlmApiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        Gate::authorize('viewAny', LlmApi::class);
        $apis = LlmApi::latest()->get();

        return view('llm-apis.index', compact('apis'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        Gate::authorize('create', LlmApi::class);
        return view('llm-apis.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Gate::authorize('create', LlmApi::class);
        LlmApi::create($this->validatedData($request));

        return redirect()
            ->route('llm-apis.index')
            ->with('success', 'API added successfully');
    }


    /**
     * Display the specified resource.
     */
    public function show(LlmApi $llmApi)
    {
        Gate::authorize('view', LlmApi::class);
        return view('llm-apis.show', compact('llmApi'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(LlmApi $llmApi)
    {
        Gate::authorize('update', LlmApi::class);
        return view('llm-apis.edit', compact('llmApi'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, LlmApi $llmApi)
    {
        Gate::authorize('update', LlmApi::class);
        $llmApi->update(
            $this->validatedData($request)
        );

        return redirect()
            ->route('llm-apis.show', $llmApi)
            ->with('success', 'API updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(LlmApi $llmApi)
    {
        Gate::authorize('delete', LlmApi::class);
        $llmApi->delete();

        return redirect()
            ->route('llm-apis.index')
            ->with('success', 'API deleted successfully');
    }

    /**
     * Update active/inactive status (used in index).
     */
    public function updateStatus(Request $request, LlmApi $llmApi)
    {
        Gate::authorize('update', LlmApi::class);
        $llmApi->update([
            'status' => $request->boolean('active')
                ? LlmApiStatus::ACTIVE
                : LlmApiStatus::INACTIVE,
        ]);

        return back();
    }

    /**
     * Validation rules shared between store & update.
     */
    protected function validatedData(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'model' => ['required', 'string', 'max:255'],
            'version' => ['required', 'string', 'max:50'],
            'status' => ['required', 'in:active,inactive'],
            'api_key' => ['required', 'string'],
            'prompt' => ['required', 'string'],
        ]);
    }
}
