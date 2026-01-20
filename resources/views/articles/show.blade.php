@extends('layouts.sidebar')

@section('title', $article->title ?? 'Article')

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
            <a href="{{ route('articles.index', [$journal, $volume]) }}"
               class="text-blue-600 underline hover:text-blue-400">
                {{ $volume->label }}
            </a>
        </div>
    @else
        <div class="flex items-center gap-2 text-sm mb-3">
            <a href="{{ route('journal-apis.index') }}"
               class="text-blue-600 underline hover:text-blue-400">
                Article Sync
            </a>
            <span class="text-gray-400">/</span>
            <a href="{{ route('journal-apis.articles', ['journalApi' => $journalApi]) }}"
               class="text-blue-600 underline hover:text-blue-400">
                {{ $journalApi->name }}
            </a>
        </div>
    @endif

    <div class="mb-6">
        <div class="flex items-center gap-3 flex-wrap">

            <h1 class="text-2xl font-semibold text-gray-800">
                {{ $article->title ?? '—' }}
            </h1>

            <span class="text-xs font-medium px-3 py-1 rounded-full
                {{ $article->status === \App\Enums\ArticleStatus::INCLUDE
                    ? 'bg-green-100 text-green-700'
                    : 'bg-red-100 text-red-700' }}">
                {{ $article->status->label() }}
            </span>

        </div>
    </div>

    <div class="bg-white border border-gray-300 rounded-lg overflow-hidden">

        <div class="p-6 space-y-6 text-sm">

            <div class="grid grid-cols-[180px_1fr] gap-y-3">
                <div class="text-gray-500">Title</div>
                <div class="text-gray-800 font-medium">
                    {{ $article->title ?? '—' }}
                </div>
            </div>
            @if(isset($journal) and isset($volume))
                <div class="grid grid-cols-[180px_1fr] gap-y-3">
                    <div class="text-gray-500">Journal</div>
                    <div class="text-gray-800">{{ $journal->name }}</div>

                    <div class="text-gray-500">Volume</div>
                    <div class="text-gray-800">
                        {{ $volume->label }} ({{ $volume->year }})
                    </div>
                </div>
            @endif

            <div>
                <div class="grid grid-cols-[180px_1fr] gap-y-3">
                    <div class="text-gray-500">Authors</div>
                    <div>
                        <div class="flex flex-wrap gap-1">
                            @forelse($article->authors ?? [] as $author)
                                @php
                                    $clean = trim($author, " \"");
                                    if (str_contains($clean, ',')) {
                                        [$last, $first] = array_map('trim', explode(',', $clean, 2));
                                        $clean = "{$first} {$last}";
                                    }
                                @endphp
                                <span class="text-xs bg-gray-100 text-gray-600 px-2 py-0.5 rounded">
                                {{ $clean }}
                            </span>
                            @empty
                                <span class="text-gray-400">-</span>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-[180px_1fr] gap-y-3">
                <div class="text-gray-500">Abstract</div>
                <div class="bg-gray-50 border border-gray-300 rounded-md p-4 text-sm text-gray-700 leading-relaxed whitespace-pre-line">
                    {{ $article->abstract ?? '-' }}
                </div>
            </div>

            <div class="grid grid-cols-[180px_1fr] gap-y-3">
                <div class="text-gray-500">Keywords</div>
                <div>
                    <div class="flex flex-wrap gap-1">
                        @forelse($article->keywords ?? [] as $keyword)
                            <span class="text-xs bg-gray-100 text-gray-600 px-2 py-0.5 rounded">
                            {{ $keyword }}
                        </span>
                        @empty
                            <span class="text-gray-400">-</span>
                        @endforelse
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-[180px_1fr] gap-y-3">
                <div class="text-gray-500">Article Link</div>
                <div>
                    @if($article->article_url)
                        <a href="{{ $article->article_url }}"
                           target="_blank"
                           class="text-blue-600 underline break-all">
                            {{ $article->article_url }}
                        </a>
                    @else
                        -
                    @endif
                </div>
            </div>

            <div class="grid grid-cols-[180px_1fr] gap-y-3">
                <div class="text-gray-500">
                    Status <span class="text-red-500">*</span>
                </div>
                <div>
                <span class="inline-block text-xs font-medium px-3 py-1 rounded-full
                    {{ $article->status === \App\Enums\ArticleStatus::INCLUDE
                        ? 'bg-green-100 text-green-700'
                        : 'bg-red-100 text-red-700' }}">
                    {{ $article->status->label() }}
                </span>
                </div>
            </div>

        </div>
        @if(isset($journal) and isset($volume))
            <div class="px-6 py-4 border-t border-gray-200 flex justify-end gap-2">
                <form method="POST"
                      action="{{ route('articles.destroy', [$journal, $volume, $article]) }}"
                      onsubmit="return confirm('Delete this article?')">
                    @csrf
                    @method('DELETE')

                    <button
                        type="submit"
                        class="px-4 py-2 text-sm border border-red-300 text-red-600 rounded-md
                           hover:bg-red-50 transition">
                        Delete
                    </button>
                </form>

                <a href="{{ route('articles.edit', [$journal, $volume, $article]) }}"
                   class="px-5 py-2 text-sm font-medium bg-blue-600 text-white rounded-md
                      hover:bg-blue-700 transition">
                    Edit
                </a>
            </div>
        @endif

    </div>


@endsection
