@extends('layouts.sidebar')

@section('title', 'Imported Articles')

@section('content')

    <header class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-2xl font-bold">
                Imported Articles
            </h2>
            <p class="text-sm text-gray-500">
                Results from Journal API: {{ $journalApi->name }}
            </p>
            <a href="{{ route('journal-apis.index', $journalApi) }}"
               class="text-sm text-blue-600 hover:underline">
                < Back to Journal API
            </a>
        </div>


    </header>
    <script>
        document.querySelectorAll('form').forEach(form => {
            form.addEventListener('submit', () => {
                localStorage.setItem('scrollY', window.scrollY);
            });
        });

        window.addEventListener('load', () => {
            const scrollY = localStorage.getItem('scrollY');
            if (scrollY !== null) {
                window.scrollTo(0, parseInt(scrollY));
                localStorage.removeItem('scrollY');
            }
        });
    </script>
    <div class="bg-white border rounded-lg overflow-hidden">

        <div class="max-h-[600px] overflow-y-auto">
            <table class="w-full text-left border-collapse">
                <thead class="sticky top-0 bg-gray-50 border-b">
                <tr>
                    <th class="px-6 py-3 text-xs font-bold text-gray-500">
                        Title
                    </th>
                    <th class="px-6 py-3 text-xs font-bold text-gray-500">
                        Journal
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
                            <div class="font-semibold text-sm text-gray-900">
                                {{ $article->title }}
                            </div>
                            <div class="text-xs text-gray-500 mt-1 line-clamp-2">
                                {{ $article->abstract }}
                            </div>
                        </td>

                        <td class="px-6 py-4 text-sm text-gray-600">
                            {{ $article->journal->name ?? '-' }}
                        </td>

                        <td class="px-6 py-4">
                            @if (!empty($article->keywords))
                                <div class="flex flex-wrap gap-1">
                                    @foreach ($article->keywords as $keyword)
                                        <span class="text-xs bg-gray-100 text-gray-600 px-2 py-0.5 rounded">
                                        {{ $keyword }}
                                    </span>
                                    @endforeach
                                </div>
                            @else
                                <span class="text-xs text-gray-400">-</span>
                            @endif
                        </td>

                        <td class="px-6 py-4 text-right">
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
                                    class="w-4 h-4 accent-blue-600 cursor-pointer"
                                >
                            </form>
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-6 py-10 text-center text-gray-500">
                            No imported articles found.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

    </div>



@endsection
