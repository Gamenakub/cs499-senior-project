@extends('layouts.sidebar')

@section('title', 'Edit API')

@section('content')
    <div class="flex items-center gap-2 text-sm mb-3">
        <a href="{{ route('llm-apis.index') }}"
           class="text-blue-600 underline hover:text-blue-400">
            LLM API Management
        </a>

        <span class="text-gray-400">/</span>

        <a href="{{ route('llm-apis.show', $llmApi) }}"
           class="text-blue-600 underline hover:text-blue-400">
            {{ $llmApi->name }}
        </a>

        <span class="text-gray-400">/</span>

        <span class="text-gray-500">Edit</span>
    </div>
    <h1 class="text-2xl font-semibold mb-4">Edit LLM API</h1>

    <div class="bg-white rounded">
        @include('llm-apis._form', ['llmApi' => $llmApi])
    </div>
@endsection
