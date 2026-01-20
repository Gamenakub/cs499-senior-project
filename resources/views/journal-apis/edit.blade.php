@extends('layouts.sidebar')

@section('title', 'Edit API')

@section('content')
    <div class="flex items-center gap-2 text-sm mb-3">
        <a href="{{ route('journal-apis.index') }}"
           class="text-blue-600 underline hover:text-blue-400 hover:cursor-pointer">
            Article Sync
        </a>
        <span class="text-gray-400">/</span>
        <a href="{{ route('journal-apis.show', $journalApi) }}"
           class="text-blue-600 underline hover:text-blue-400 hover:cursor-pointer">
            {{ $journalApi->name }}
        </a>
        <span class="text-gray-400">/</span>
        <span class="text-gray-500">Edit</span>
    </div>
    <h1 class="text-2xl font-semibold mb-4">Edit Journal API</h1>

    <div class="bg-white rounded">
        @include('journal-apis._form', ['journalApi' => $journalApi])
    </div>
@endsection
