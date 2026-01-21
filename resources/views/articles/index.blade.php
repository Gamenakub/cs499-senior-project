@extends('layouts.sidebar')

@section('title', 'Articles')

@section('content')

    @if(isset($journal) and isset($volume))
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
    @else
        <div class="flex items-center gap-2 text-sm mb-3">
            <a href="{{ route('journal-apis.index') }}"
               class="text-blue-600 underline hover:text-blue-400">
                Article Sync
            </a>
            <span class="text-gray-400">/</span>
            <span class="text-gray-500">
                {{ $journalApi->name }}
            </span>
        </div>
        <header class="flex items-center justify-between mb-6">
            <div>
                <h2 class="text-2xl font-bold">
                    Articles
                </h2>
            </div>
        </header>
    @endif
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

                        <td class="px-6 py-4">
                            @if(isset($journal) && isset($volume))
                                <a href="{{ route('articles.show', [$journal, $volume, $article]) }}"
                                   class="font-semibold text-sm text-gray-900 hover:underline">
                                    {{ $article->title ?? '—' }}
                                </a>
                            @else
                                <a href="{{ route('journal-apis.articles.show', [$journalApi, $article]) }}"
                                   class="font-semibold text-sm text-gray-900 hover:underline">
                                    {{ $article->title ?? '—' }}
                                </a>
                            @endif


                            <div class="text-sm text-gray-600 mt-2 leading-relaxed line-clamp-3">
                                {{ $article->abstract ?? '' }}
                            </div>
                        </td>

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

                        <td class="px-6 py-4 text-right align-top">
                            <form method="POST"
                                  action="{{ route('articles.updateStatus', $article) }}">
                                @csrf
                                @method('PATCH')

                                <input type="hidden" name="include" value="0">

                                <input
                                    type="checkbox"
                                    {{ $article->status === \App\Enums\ArticleStatus::INCLUDE ? 'checked' : '' }}
                                    onchange="
                                        fetch('{{ route('articles.updateStatus', $article) }}', {
                                            method: 'PATCH',
                                            headers: {
                                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                                'Accept': 'application/json',
                                                'Content-Type': 'application/json',
                                            },
                                            body: JSON.stringify({
                                                include: this.checked ? 1 : 0
                                            })
                                        });
                                    "
                                    class="w-4 h-4 accent-blue-600 cursor-pointer mt-1">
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
    @if(!isset($journal) and !isset($volume))
        <form action="{{ route('articles.saveAll', $journalApi) }}" method="POST" class="mt-6">
            @csrf
            @method('PATCH')
            <div class="flex justify-center">
                <button
                    type="submit"
                    class="w-[50vw] bg-blue-600 hover:bg-blue-700
                       text-white text-lg font-semibold
                       py-2 rounded-lg
                       transition duration-200 ease-in-out
                       shadow hover:shadow-md">
                    Save
                </button>
            </div>
        </form>
    @endif
@endsection
