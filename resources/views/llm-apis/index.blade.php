@extends('layouts.sidebar')

@section('title', 'LLM API Management')

@section('content')

    <header class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-2xl font-bold">LLM API Management</h2>
            <p class="text-sm text-gray-500">Enable or disable APIs used by the system</p>
        </div>

        <a href="{{ route('llm-apis.create') }}"
           class="bg-blue-600 text-white px-4 py-2 rounded font-semibold">
            +  Add New LLM API
        </a>
    </header>

    <div class="bg-white border rounded-lg overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead>
            <tr class="bg-gray-50 border-b">
                <th class="px-6 py-3 text-xs font-bold text-gray-500 uppercase">
                    API Name & Model
                </th>
                <th class="px-6 py-3 text-xs font-bold text-gray-500 uppercase">
                    Description
                </th>
                <th class="px-6 py-3 text-xs font-bold text-gray-500 uppercase text-right">
                    Active
                </th>
            </tr>
            </thead>

            <tbody class="divide-y">
            @foreach ($apis as $api)
                <tr class="hover:bg-gray-50">
                    {{-- API name & model --}}
                    <td class="px-6 py-4">
                        <a href="{{ route('llm-apis.show', $api) }}"
                           class="font-semibold text-sm text-gray-900 hover:underline">
                            {{ $api->name }}
                        </a>
                        <div class="text-xs text-gray-500">
                            {{ $api->model }}
                        </div>
                    </td>

                    {{-- description --}}
                    <td class="px-6 py-4 text-sm text-gray-600 max-w-md">
                        {{ $api->description ?: '-' }}
                    </td>

                    {{-- checkbox --}}
                    <td class="px-6 py-4">
                        <div class="flex justify-end">
                            <form method="POST"
                                  action="{{ route('llm-apis.status', $api) }}">
                                @csrf
                                @method('PATCH')

                                <input type="hidden" name="active" value="0">

                                <input
                                    type="checkbox"
                                    name="active"
                                    value="1"
                                    {{ $api->status === \App\Enums\LlmApiStatus::ACTIVE ? 'checked' : '' }}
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
