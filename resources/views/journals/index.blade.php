@extends('layouts.sidebar')

@section('title', 'Journal Library')

@section('content')

    <header class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-2xl font-bold">Journal Library</h2>
            <p class="text-sm text-gray-500">
                Browse available journals
            </p>
        </div>
    </header>

    <div class="bg-white border rounded-lg overflow-hidden">
        <table class="w-full text-left border-collapse table-fixed">

            <colgroup>
                <col class="w-2/5">
                <col class="w-1/5">
                <col class="w-1/5">
                <col class="w-1/5">
            </colgroup>

            <thead>
            <tr class="bg-gray-50 border-b">
                <th class="px-6 py-3 text-xs font-bold text-gray-500 uppercase">
                    Journal
                </th>
                <th class="px-6 py-3 text-xs font-bold text-gray-500 uppercase">
                    ISSN
                </th>
                <th class="px-6 py-3 text-xs font-bold text-gray-500 uppercase">
                    Volumes
                </th>
                <th class="px-6 py-3 text-xs font-bold text-gray-500 uppercase">
                    Articles
                </th>
            </tr>
            </thead>

            <tbody class="divide-y">
            @forelse ($journals as $journal)
                <tr class="hover:bg-gray-50">

                    <td class="px-6 py-4 overflow-hidden">
                        <a href="{{ route('journals.show', $journal) }}"
                           class="font-semibold text-sm text-gray-900 hover:underline">
                            {{ $journal->name ?? '—' }}
                        </a>
                    </td>

                    <td class="px-6 py-4 text-sm text-gray-700">
                        {{ $journal->issn ?? '—' }}
                    </td>

                    <td class="px-6 py-4 text-sm text-gray-700">
                        {{ $journal->volumes_count }}
                    </td>

                    <td class="px-6 py-4 text-sm text-gray-700">
                        {{ $journal->articles_count }}
                    </td>

                </tr>
            @empty
                <tr>
                    <td colspan="4" class="px-6 py-10 text-center text-gray-500">
                        No journals found.
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    @if ($journals->hasPages())
        <div class="flex justify-end mt-6">
            {{ $journals->links() }}
        </div>
    @endif

@endsection
