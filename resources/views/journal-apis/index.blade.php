@extends('layouts.sidebar')

@section('title', 'Article Sync')

@section('content')

    <header class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-2xl font-bold">Article Sync</h2>
            <p class="text-sm text-gray-500">Manage Journal API and Sync Research Data</p>
        </div>

        <a href="{{ route('journal-apis.create') }}"
           class="bg-blue-600 text-white px-4 py-2 rounded font-semibold">
            + Add New Journal API
        </a>
    </header>

    <div class="bg-white border rounded-lg overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead>
            <tr class="bg-gray-50 border-b">
                <th class="px-6 py-3 text-xs font-bold text-gray-500">
                    API Name
                </th>
                <th class="px-6 py-3 text-xs font-bold text-gray-500">
                    Description
                </th>
                <th class="px-6 py-3 text-xs font-bold text-gray-500 text-right">
                    Action
                </th>
            </tr>
            </thead>

            <tbody class="divide-y">
            @foreach ($apis as $api)
                <tr class="hover:bg-gray-50">
                    <td class="px-6">
                        <a href="{{ route('journal-apis.show', $api) }}"
                           class="font-semibold text-sm text-gray-900 hover:underline">
                            {{ $api->name }}
                        </a>
                    </td>

                    <td class="px-6 py-4 text-sm text-gray-600 max-w-md">
                        {{ $api->description ?: '-' }}
                    </td>
                    <td class="px-6">
                        <div class="flex justify-end items-center gap-4">

                            @if ($api->sync_status === 'done')
                                <a href="{{ route('journal-apis.articles', $api) }}"
                                   class="
                                        relative inline-flex items-center justify-center
                                        w-28 h-10
                                        px-4 rounded-md text-sm font-semibold
                                        bg-green-50 text-green-700
                                        border border-green-200
                                        hover:bg-green-100 hover:border-green-300
                                        transition">
                                    Results
                                </a>
                            @else
                                <form method="POST"
                                      action="{{ route('journal-apis.sync', $api) }}"
                                      onsubmit="
                                        this.querySelector('.spinner').classList.remove('hidden');
                                        this.querySelector('.label').classList.add('hidden');
                                        this.querySelector('button').disabled = true;">
                                    @csrf
                                    <button type="submit"
                                            class="
                                                relative inline-flex items-center justify-center
                                                w-28 h-10
                                                px-4 rounded-md text-sm font-semibold
                                                bg-blue-50 text-blue-700
                                                border border-blue-200
                                                hover:bg-blue-100 hover:border-blue-300
                                                transition
                                                disabled:opacity-60 disabled:cursor-not-allowed">
                                        <span class="label absolute inset-0 flex items-center justify-center">
                                            Sync
                                        </span>
                                        <span class="spinner hidden absolute inset-0 flex items-center justify-center">
                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                 fill="none"
                                                 viewBox="0 0 24 24"
                                                 stroke-width="1.5"
                                                 stroke="currentColor"
                                                 class="w-5 h-5 animate-spin">
                                                <path stroke-linecap="round"
                                                      stroke-linejoin="round"
                                                      d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99" />
                                            </svg>
                                        </span>
                                    </button>
                                </form>
                            @endif
                            <form method="POST"
                                  action="{{ route('journal-apis.updateStatus', $api) }}">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="0">

                                <input
                                    type="checkbox"
                                    name="status"
                                    value="1"
                                    {{ $api->status === \App\Enums\JournalApi\JournalApiStatus::ACTIVE ? 'checked' : '' }}
                                    onchange="this.form.submit()"
                                    class="w-6 h-6 accent-blue-600 cursor-pointer">
                            </form>
                        </div>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>

@endsection
