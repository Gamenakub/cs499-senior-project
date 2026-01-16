@extends('layouts.sidebar')

@section('title', 'Research Data Sync')

@section('content')
    <div
        class="max-w-5xl mx-auto space-y-6">

        <div class="flex items-center justify-between">
            <h1 class="text-2xl font-semibold">Research Data Sync</h1>
            <div class="flex items-center gap-3">
                <a href="{{ route('journal-api.create') }}" class="
                inline-flex items-center gap-2 px-6 py-3 rounded-full
                border border-gray-200 bg-white text-gray-800
                shadow-sm hover:shadow-md hover:bg-gray-50 transition">
                    <span class="text-lg font-medium">+</span>
                    <span class="font-medium">Add API</span>
                </a>
                <button class="px-6 py-2.5 rounded-full text-white font-medium bg-gradient-to-r from-blue-400 to-indigo-500 hover:from-blue-500 hover:to-indigo-600 shadow-lg shadow-blue-500/30 hover:scale-105 transition">
                    Sync articles
                </button>
            </div>
        </div>
        <div class="space-y-4">
            @foreach ($journalApis as $api)
                <div class="flex items-center justify-between p-5 bg-white rounded-xl shadow-sm">
                    <div>
                        <div class="font-medium text-gray-900">
                            {{ $api->api_name }}
                        </div>
                        <div class="text-sm text-gray-500">
                            Last synced: {{ $api->updated_at?->format('j M Y, h:i A') }}
                        </div>
                    </div>

                    <div class="flex items-center gap-2">
                        <a
                            href="{{ route('journal-api.edit', $api) }}"
                            class="p-2 rounded-lg border text-gray-600 hover:bg-gray-100 inline-flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                 class="h-5 w-5"
                                 fill="none"
                                 viewBox="0 0 24 24"
                                 stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M16.862 3.487a2.1 2.1 0 113.0 3.0L7.125 19.224l-4.5.9.9-4.5L16.862 3.487z" />
                            </svg>
                        </a>
                        <button
                            x-data="{ loading: false }"
                            @click="
                            loading = true;
                            fetch('{{ route('journal-api.sync', $api) }}', {
                                method: 'POST',
                                headers: {
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                    'Accept': 'application/json',
                                }
                            })
                            .then(r => r.json())
                            .then(data => {
                                alert('Fetched ' + data.count + ' articles');
                            })
                            .catch(err => {
                                alert('Sync failed');
                                console.error(err);
                            })
                            .finally(() => loading = false);
                        "
                            class="p-2 rounded-lg border text-blue-600 hover:bg-blue-50"
                            :disabled="loading"
                        >
                            <template x-if="!loading">
                                <svg xmlns="http://www.w3.org/2000/svg"
                                     class="h-5 w-5"
                                     fill="none"
                                     viewBox="0 0 24 24"
                                     stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M16.023 9.348h4.992M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7" />
                                </svg>
                            </template>

                            <span x-show="loading" class="text-sm">⏳</span>
                        </button>


                        <form
                            action="{{ route('journal-api.destroy', $api) }}"
                            method="POST"
                            onsubmit="return confirm('Are you sure you want to delete this API?')">
                            @csrf
                            @method('DELETE')
                            <button
                                type="submit"
                                class="p-2 rounded-lg border text-red-500 hover:bg-red-50">
                                <svg xmlns="http://www.w3.org/2000/svg"
                                     class="h-5 w-5"
                                     fill="none"
                                     viewBox="0 0 24 24"
                                     stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M6 7h12M9 7V4h6v3M10 11v6M14 11v6M5 7l1 12a2 2 0 002 2h8a2 2 0 002-2l1-12" />
                                </svg>
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection
