<?php

namespace App\Http\Controllers;

use App\Models\LlmApi;
use App\Enums\LlmApiStatus;
use Illuminate\Validation\Rules\Enum;
use Illuminate\Http\Request;

class LlmApiController extends Controller
{
    public function index()
    {
        $apis = LlmApi::all();
        return view('llm-apis.index', compact('apis'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'model'       => 'required|string|max:255',
            'version'     => 'nullable|string|max:100',
            'api_key'     => 'required|string',
            'description' => 'nullable|string|max:500',
            'prompt'      => 'required|string',
        ]);

        LlmApi::create([
            ...$validated,
            'status' => LlmApiStatus::ACTIVE,
        ]);

        return redirect()
            ->route('llm-apis.index')
            ->with('success', 'API added successfully');
    }

    public function update(Request $request, LlmApi $llmApi)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'model'       => 'required|string|max:255',
            'version'     => 'nullable|string|max:100',
            'api_key'     => 'required|string',
            'description' => 'nullable|string|max:500',
            'prompt'      => 'required|string',
        ]);

        $llmApi->update($validated);

        return redirect()
            ->route('llm-apis.index')
            ->with('success', 'API updated successfully');
    }

    public function destroy(LlmApi $llmApi)
    {
        $llmApi->delete();

        return redirect()
            ->route('llm-apis.index')
            ->with('success', 'API deleted successfully');
    }

    public function toggle(LlmApi $llmApi)
    {
        $llmApi->update([
            'status' => $llmApi->status === LlmApiStatus::ACTIVE
                ? LlmApiStatus::INACTIVE
                : LlmApiStatus::ACTIVE,
        ]);

        return $llmApi;
    }

}
