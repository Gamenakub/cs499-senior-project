@extends('layouts.sidebar')

@section('title', $journal->name)

@section('content')

    {{-- Breadcrumb --}}
    <div class="flex items-center gap-2 text-sm mb-3">
        <a href="{{ route('journals.index') }}"
           class="text-blue-600 underline hover:text-blue-400">
            Journal Library
        </a>
        <span class="text-gray-400">/</span>
        <span class="text-gray-500">
            {{ $journal->name }}
        </span>
    </div>

    {{-- Header --}}
    <div class="mb-6">
        <h1 class="text-2xl font-semibold text-gray-800">
            {{ $journal->name }}
        </h1>

        <p class="text-sm text-gray-500 mt-1">
            ISSN: {{ $journal->issn ?? '—' }}
        </p>
    </div>

    {{-- Volume Table --}}
    <div class="bg-white border rounded-lg overflow-hidden">
        <table class="w-full text-left border-collapse table-fixed">

            <colgroup>
                <col class="w-2/5">
                <col class="w-1/5">
                <col class="w-1/5">
            </colgroup>

            <thead>
            <tr class="bg-gray-50 border-b">
                <th class="px-6 py-3 text-xs font-bold text-gray-500 uppercase">
                    Volume
                </th>
                <th class="px-6 py-3 text-xs font-bold text-gray-500 uppercase">
                    Year
                </th>
                <th class="px-6 py-3 text-xs font-bold text-gray-500 uppercase">
                    Articles
                </th>
            </tr>
            </thead>

            <tbody class="divide-y">
            @forelse ($journal->volumes as $volume)
                <tr class="hover:bg-gray-50">

                    {{-- Volume label (same style as Journal name) --}}
                    <td class="px-6 py-4 overflow-hidden">
                        <a href="{{ route('articles.index', [$journal, $volume]) }}"
                           class="font-semibold text-sm text-gray-900 hover:underline">
                            {{ $volume->label }}
                        </a>
                    </td>

                    {{-- Year --}}
                    <td class="px-6 py-4 text-sm text-gray-700">
                        {{ $volume->year }}
                    </td>

                    {{-- Article count --}}
                    <td class="px-6 py-4 text-sm text-gray-700">
                        {{ $volume->articles_count ?? 0 }}
                    </td>

                </tr>
            @empty
                <tr>
                    <td colspan="3" class="px-6 py-10 text-center text-gray-500">
                        No volumes found.
                    </td>
                </tr>
            @endforelse
            </tbody>

        </table>
    </div>

@endsection
