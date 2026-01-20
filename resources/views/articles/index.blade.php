@extends('layouts.sidebar')

@section('title', 'Articles')

@section('content')

    {{-- Breadcrumb --}}
    <div class="flex items-center gap-2 text-sm mb-3">
        <a href="{{ route('journals.index') }}"
           class="text-blue-600 underline hover:text-blue-400">
            Journal Library
        </a>
        <span class="text-gray-400">/</span>
        <a href="{{ route('journals.show', $journal) }}"
           class="text-blue-600 underline hover:text-blue-400">
            {{ $journal->name }}
        </a>
        <span class="text-gray-400">/</span>
        <span class="text-gray-500">
            {{ $volume->label }}
        </span>
    </div>

    {{-- Header --}}
    <header class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-2xl font-bold">
                Articles
            </h2>
            <p class="text-sm text-gray-500">
                {{ $journal->name }} · {{ $volume->label }}
            </p>
        </div>
    </header>

    <div class="bg-white border rounded-lg overflow-hidden">

        <div class="max-h-[70vh] overflow-y-auto">
            <table class="w-full text-left border-collapse table-fixed">

                <colgroup>
                    <col class="w-3/5">
                    <col class="w-2/5">
                    <col class="w-20">
                </colgroup>

                <thead class="sticky top-0 bg-gray-50 border-b">
                <tr>
                    <th class="px-6 py-3 text-xs font-bold text-gray-500">
                        Title & Abstract
                    </th>
                    <th class="px-6 py-3 text-xs font-bold text-gray-500">
                        Keywords
                    </th>
                    <th class="px-6 py-3 text-xs font-bold text-gray-500 text-right">
                        Include
                    </th>
                </tr>
                </thead>

                <tbody class="divide-y">
                @forelse ($articles as $article)
                    <tr class="hover:bg-gray-50 align-top">

                        {{-- Title + Abstract --}}
                        <td class="px-6 py-4">
                            <a href="{{ route('articles.show', [$journal, $volume, $article]) }}"
                               class="font-semibold text-sm text-gray-900 hover:underline">
                                {{ $article->title ?? '—' }}
                            </a>

                            <div class="text-sm text-gray-600 mt-2 leading-relaxed line-clamp-3">
                                {{ $article->abstract ?? '' }}
                            </div>
                        </td>

                        {{-- Keywords (expanded quota) --}}
                        <td class="px-6 py-4">
                            @if (!empty($article->keywords))
                                <div class="flex flex-wrap gap-1">
                                    @foreach ($article->keywords as $keyword)
                                        <span
                                            class="text-xs bg-gray-100 text-gray-600 px-2 py-0.5 rounded">
                                            {{ $keyword }}
                                        </span>
                                    @endforeach
                                </div>
                            @else
                                <span class="text-xs text-gray-400">-</span>
                            @endif
                        </td>

                        {{-- Include checkbox --}}
                        <td class="px-6 py-4 text-right align-top">
                            <form method="POST"
                                  action="{{ route('articles.updateStatus', $article) }}">
                                @csrf
                                @method('PATCH')

                                <input type="hidden" name="include" value="0">

                                <input
                                    type="checkbox"
                                    name="include"
                                    value="1"
                                    {{ $article->status === \App\Enums\ArticleStatus::INCLUDE ? 'checked' : '' }}
                                    onchange="this.form.submit()"
                                    class="w-4 h-4 accent-blue-600 cursor-pointer mt-1"
                                >
                            </form>
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="px-6 py-10 text-center text-gray-500">
                            No articles found.
                        </td>
                    </tr>
                @endforelse
                </tbody>

            </table>
        </div>

    </div>

    @if ($articles->hasPages())
        <div class="flex justify-end mt-6">
            {{ $articles->links() }}
        </div>
    @endif

@endsection
