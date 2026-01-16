@extends('layouts.sidebar')

@section('title', 'Research Data Sync')

@section('content')
    <div class="max-w-5xl mx-auto space-y-6">

        <div class="flex items-center justify-between">
            <h1 class="text-2xl font-semibold">Research Data Sync</h1>

            <div class="flex items-center gap-3">
                <button id="addJournalApi" class="inline-flex items-center gap-2 px-6 py-3 rounded-full border border-gray-200 bg-white text-gray-800 shadow-sm hover:shadow-md hover:bg-gray-50 transition">
                    <span class="text-lg font-medium">+</span>
                    <span class="font-medium">Add API</span>
                </button>

                <button class="px-6 py-2.5 rounded-full text-white font-medium bg-gradient-to-r from-blue-400 to-indigo-500 hover:from-blue-500 hover:to-indigo-600 shadow-lg shadow-blue-500/30 hover:scale-105 transition">
                    Sync articles
                </button>
            </div>
        </div>
        <div class="space-y-4">
            @foreach ($journalApis as $api)
                <div class="flex items-center justify-between p-5 bg-white border rounded-xl shadow-sm">
                    <div>
                        <div class="font-medium text-gray-900">
                            {{ $api->api_name }}
                        </div>
                        <div class="text-sm text-gray-500">
                            Last synced: {{ $api->updated_at?->format('j M Y, h:i A') }}
                        </div>
                    </div>

                    <div class="flex items-center gap-2">
                        <button
                            class="editJournalApi p-2 rounded-lg border text-gray-600 hover:bg-gray-100"
                            data-id="{{ $api->id }}"
                        >
                            ✏️
                        </button>

                        <button
                            class="p-2 rounded-lg border text-blue-600 hover:bg-blue-50"
                            data-id="{{ $api->id }}"
                        >
                            🔄
                        </button>

                        <button
                            class="p-2 rounded-lg border text-red-500 hover:bg-red-50"
                            data-id="{{ $api->id }}"
                        >
                            🗑
                        </button>
                    </div>
                </div>
            @endforeach
        </div>

    </div>
    <x-modals.journal-api-modal/>
@endsection
