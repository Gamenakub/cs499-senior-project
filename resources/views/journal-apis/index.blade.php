@extends('layouts.sidebar')

@section('title', 'Journal API Management')

@section('content')

    <header class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-2xl font-bold">Journal API Management</h2>
            <p class="text-sm text-gray-500">Manage Journal API and Sync Research Data</p>
        </div>

        <a href="{{ route('journal-apis.create') }}"
           class="bg-blue-600 text-white px-4 py-2 rounded font-semibold">
            +  Add New Journal API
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
                    <td class="px-6 py-4">
                        <a href="{{ route('journal-apis.show', $api) }}"
                           class="font-semibold text-sm text-gray-900 hover:underline">
                            {{ $api->name }}
                        </a>
                    </td>

                    <td class="px-6 py-4 text-sm text-gray-600 max-w-md">
                        {{ $api->description ?: '-' }}
                    </td>

                    <td class="px-6 py-4">
                        <div class="flex justify-end">
                            <form method="POST"
                                  action="{{ route('journal-apis.updateStatus', $api) }}">
                                @csrf
                                @method('PATCH')

                                <input type="hidden" name="status" value="0">

                                <input
                                    type="checkbox"
                                    name="status"
                                    value="1"
                                    {{ $api->status === \App\Enums\JournalApiStatus::class::ACTIVE ? 'checked' : '' }}
                                    onchange="this.form.submit()"
                                    class="w-6 h-6 accent-blue-600 cursor-pointer"
                                >
                            </form>
                        </div>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>

@endsection
