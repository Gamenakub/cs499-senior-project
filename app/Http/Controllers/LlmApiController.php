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
        return $apis; // ชั่วคราว ส่ง raw data
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'model' => 'required|string',
            'api_key' => 'required|string',
            'prompt' => 'required|string',
            'status' => ['required', new Enum(LlmApiStatus::class)],
        ]);

        return LlmApi::create($validated);
    }


    public function update(Request $request, LlmApi $llmApi)
    {
        $validated = $request->validate([
            'status' => ['sometimes', new Enum(LlmApiStatus::class)],
        ]);

        $llmApi->update($validated);

        return $llmApi;
    }


    public function destroy(LlmApi $llmApi)
    {
        $llmApi->delete();
        return response()->noContent();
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
