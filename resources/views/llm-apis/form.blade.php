@extends('layouts.sidebar')

@section('title', isset($llmApi) ? 'Edit API Key' : 'Add New API Key')

@section('content')
    <div class="bg-gray-100 flex justify-center pt-10">
        <div class="w-full max-w-lg bg-white rounded-2xl shadow-xl p-8">

            <h1 class="text-2xl font-bold mb-6">
                {{ isset($llmApi) ? 'Edit API Key' : 'Add New API Key' }}
            </h1>

            <form
                action="{{ isset($llmApi)
                    ? route('llm-apis.update', $llmApi)
                    : route('llm-apis.store') }}"
                method="POST"
                class="space-y-4"
            >
                @csrf
                @isset($llmApi)
                    @method('PUT')
                @endisset

                <input
                    name="name"
                    value="{{ old('name', $llmApi->name ?? '') }}"
                    class="w-full px-4 py-2 border rounded-lg"
                    placeholder="API Name"
                >

                <input
                    name="model"
                    value="{{ old('model', $llmApi->model ?? '') }}"
                    class="w-full px-4 py-2 border rounded-lg"
                    placeholder="Model"
                >

                <input
                    name="version"
                    value="{{ old('version', $llmApi->version ?? '') }}"
                    class="w-full px-4 py-2 border rounded-lg"
                    placeholder="Version"
                >

                <input
                    name="api_key"
                    value="{{ old('api_key', $llmApi->api_key ?? '') }}"
                    class="w-full px-4 py-2 border rounded-lg"
                    placeholder="API Key"
                >

                <textarea
                    name="description"
                    rows="2"
                    class="w-full px-4 py-2 border rounded-lg"
                    placeholder="Description"
                >{{ old('description', $llmApi->description ?? '') }}</textarea>

                <textarea
                    name="prompt"
                    rows="3"
                    class="w-full px-4 py-2 border rounded-lg"
                    placeholder="Prompt"
                >{{ old('prompt', $llmApi->prompt ?? '') }}</textarea>

                <div class="flex flex-col-reverse gap-3 pt-6 md:flex-row md:justify-between">
                    <a
                        href="{{ route('llm-apis.index') }}"
                        class="px-6 py-3 text-center rounded-full border bg-white"
                    >
                        Cancel
                    </a>

                    <button
                        type="submit"
                        class="px-6 py-3 rounded-full bg-blue-600 text-white font-medium"
                    >
                        {{ isset($llmApi) ? 'Update API' : 'Add API' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
