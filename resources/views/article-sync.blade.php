@extends('layouts.sidebar')

@section('title', 'Research Data Sync')

@section('content')
    <div class="max-w-5xl mx-auto space-y-6">

        <div class="flex items-center justify-between">
            <h1 class="text-2xl font-semibold">Research Data Sync</h1>

            <div class="flex items-center gap-3">
                <button id="openAddApiModal" class="inline-flex items-center gap-2 px-6 py-3 rounded-full border border-gray-200 bg-white text-gray-800 shadow-sm hover:shadow-md hover:bg-gray-50 transition">
                    <span class="text-lg font-medium">+</span>
                    <span class="font-medium">Add API</span>
                </button>

                <button class="px-6 py-2.5 rounded-full text-white font-medium bg-gradient-to-r from-blue-400 to-indigo-500 hover:from-blue-500 hover:to-indigo-600 shadow-lg shadow-blue-500/30 hover:scale-105 transition">
                    Sync articles
                </button>
            </div>
        </div>
    </div>
    <x-modals.add-article-api />
@endsection
