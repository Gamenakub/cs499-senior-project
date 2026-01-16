@extends('layouts.sidebar')

@section('title', isset($journalApi) ? 'Edit Journal API' : 'Add Journal API')

@section('content')
    <div class="bg-gray-100 flex items-center justify-center">
        <div class="w-full max-w-xl bg-white rounded-2xl shadow-lg p-8">

            <h1 class="text-2xl font-bold text-gray-800 mb-6">
                {{ isset($journalApi) ? 'Edit API' : 'Add New API' }}
            </h1>

            <form
                action="{{ isset($journalApi)
                    ? route('journal-api.update', $journalApi)
                    : route('journal-api.store') }}"
                method="POST"
                class="space-y-5"
            >
                @csrf
                @isset($journalApi)
                    @method('PUT')
                @endisset

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">
                        API Name
                    </label>
                    <input
                        type="text"
                        name="api_name"
                        value="{{ old('api_name', $journalApi->api_name ?? '') }}"
                        placeholder="eg: John Doe"
                        class="w-full rounded-lg border border-gray-200 bg-gray-50 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">
                        API Endpoint
                    </label>
                    <input
                        type="text"
                        name="api_endpoint"
                        value="{{ old('api_endpoint', $journalApi->api_endpoint ?? '') }}"
                        placeholder="eg: https://api.example.com"
                        class="w-full rounded-lg border border-gray-200 bg-gray-50 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">
                        Query parameter (setSpec)
                    </label>
                    <input
                        type="text"
                        name="query_parameter"
                        value="{{ old('query_parameter', $journalApi->query_parameter ?? '') }}"
                        placeholder="eg: user_id"
                        class="w-full rounded-lg border border-gray-200 bg-gray-50 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">
                        Description
                    </label>
                    <textarea
                        name="description"
                        rows="4"
                        class="w-full rounded-lg border border-gray-200 bg-gray-50 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-indigo-500">{{ old('description', $journalApi->description ?? '') }}</textarea>
                </div>

                <div class="flex flex-col-reverse gap-3 pt-4 md:flex-row md:justify-between">
                    <a
                        href="{{ route('journal-api.index') }}"
                        class="w-full md:w-auto text-center px-6 py-3 rounded-full bg-white border border-gray-300 text-gray-700 font-semibold shadow hover:bg-gray-50">
                        Cancel
                    </a>

                    <button
                        type="submit"
                        class="w-full md:w-auto px-8 py-3 rounded-full bg-gradient-to-r from-indigo-500 to-blue-500 text-white font-semibold shadow-lg hover:opacity-90">
                        {{ isset($journalApi) ? 'Update API' : 'Add API' }}
                    </button>
                </div>

            </form>
        </div>
    </div>
@endsection
