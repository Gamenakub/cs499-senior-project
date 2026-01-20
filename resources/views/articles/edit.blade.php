@extends('layouts.sidebar')

@section('title', 'Edit Article')

@section('content')

    {{-- Breadcrumb --}}
    <div class="flex items-center gap-2 text-sm mb-3">
        <a href="{{ route('articles.show', [$journal, $volume, $article]) }}"
           class="text-blue-600 underline hover:text-blue-400">
            Article Detail
        </a>
        <span class="text-gray-400">/</span>
        <span class="text-gray-500">Edit</span>
    </div>

    {{-- Header --}}
    <div class="mb-4">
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

        <p class="text-sm text-gray-500 mt-1">
            Edit article status
        </p>
    </div>

    <div class="bg-white border border-gray-300 rounded-lg overflow-hidden">

        <form method="POST"
              action="{{ route('articles.update', [$journal, $volume, $article]) }}">
            @csrf
            @method('PUT')

            @php
                $readonly = 'w-full border border-gray-300 rounded-md px-3 py-2 text-sm
                             bg-gray-50 text-gray-700 cursor-not-allowed';

                $editable = 'w-full border border-gray-300 rounded-md px-3 py-2 text-sm
                             focus:outline-none focus:border-blue-500
                             focus:ring-1 focus:ring-blue-500';

                $label = 'block text-sm font-medium text-gray-600 mb-1';
            @endphp

            <div class="p-6 space-y-6">

                <div>
                    <label class="{{ $label }}">Title</label>
                    <input value="{{ $article->title }}" disabled class="{{ $readonly }}">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="{{ $label }}">Journal</label>
                        <input value="{{ $journal->name }}" disabled class="{{ $readonly }}">
                    </div>

                    <div>
                        <label class="{{ $label }}">Volume</label>
                        <input value="{{ $volume->label }} ({{ $volume->year }})"
                               disabled class="{{ $readonly }}">
                    </div>
                </div>

                <div>
                    <label class="{{ $label }}">Authors</label>
                    <div class="space-y-2">
                        @forelse($article->authors ?? [] as $author)
                            <input
                                value="{{ str_contains($author, ',')
                                    ? trim(explode(',', $author)[1]) . ' ' . trim(explode(',', $author)[0])
                                    : $author }}"
                                disabled
                                class="{{ $readonly }}">
                        @empty
                            <input value="-" disabled class="{{ $readonly }}">
                        @endforelse
                    </div>
                </div>

                <div>
                    <label class="{{ $label }}">Abstract</label>
                    <textarea rows="6" disabled class="{{ $readonly }}">{{ $article->abstract }}</textarea>
                </div>

                <div>
                    <label class="{{ $label }}">Keywords</label>
                    <div class="space-y-2">
                        @forelse($article->keywords ?? [] as $keyword)
                            <input value="{{ $keyword }}" disabled class="{{ $readonly }}">
                        @empty
                            <input value="-" disabled class="{{ $readonly }}">
                        @endforelse
                    </div>
                </div>

                <div>
                    <label class="{{ $label }}">Article Link</label>
                    <input value="{{ $article->article_url }}" disabled class="{{ $readonly }}">
                </div>

                {{-- Editable --}}
                <div class="max-w-sm">
                    <label class="{{ $label }}">
                        Status <span class="text-red-500">*</span>
                    </label>

                    <select name="status" class="{{ $editable }}">
                        <option value="include"
                            @selected(old('status', $article->status->value) === 'include')>
                            Include
                        </option>
                        <option value="exclude"
                            @selected(old('status', $article->status->value) === 'exclude')>
                            Exclude
                        </option>
                    </select>
                </div>

            </div>

            <div class="px-6 py-4 border-t border-gray-200 flex justify-end gap-2">
                <a href="{{ route('articles.show', [$journal, $volume, $article]) }}"
                   class="px-4 py-2 text-sm border border-gray-300 rounded-md
                          hover:bg-gray-50 transition">
                    Cancel
                </a>

                <button
                    type="submit"
                    class="px-5 py-2 text-sm font-medium bg-blue-600 text-white rounded-md
                           hover:bg-blue-700 transition">
                    Update
                </button>
            </div>

        </form>
    </div>

@endsection
