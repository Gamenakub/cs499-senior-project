@extends('layouts.sidebar')

@section('title', 'Edit API')

@section('content')
    <h1 class="text-2xl font-semibold mb-4">Edit LLM API</h1>

    <div class="bg-white rounded">
        @include('llm-apis._form', ['llmApi' => $llmApi])
    </div>
@endsection
