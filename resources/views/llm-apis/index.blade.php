@extends('layouts.sidebar')

@section('title', 'LLM API Management')

@section('content')
    <div
        x-data="{
        open: false,
        edit: false,
        api: {}
    }"
        class="space-y-6"
    >

        {{-- Flash --}}
        @if (session('success'))
            <div class="bg-green-100 text-green-700 px-4 py-3 rounded">
                {{ session('success') }}
            </div>
        @endif

        {{-- Header --}}
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-2xl font-bold">LLM API Management</h1>
                <p class="text-gray-500">LLM for Article Searching</p>

            </div>

            <button
                @click="open = true; edit = false; api = {}"
                class="px-5 py-2 rounded-full bg-white border shadow-sm font-medium">
                + Add API
            </button>
        </div>

        {{-- API List --}}
        <div class="space-y-4">
            @foreach ($apis as $api)
                @include('llm-apis._card', ['api' => $api])
            @endforeach
        </div>

        {{-- Modal --}}
        @include('llm-apis._form-modal')

    </div>
@endsection
