@extends('layouts.sidebar')

@section('title', 'Create API')

@section('content')
    <h1 class="text-2xl font-semibold mb-4">Add New LLM API</h1>

    <div class="bg-white rounded">
        @include('llm-apis._form')
    </div>
@endsection
