@php
    $isEdit = isset($llmApi);

    $inputBase = 'w-full border border-gray-300 rounded-md px-3 py-2 text-sm
                  focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500';

    $errorBase = 'border-red-500 focus:border-red-500 focus:ring-red-500';

    $labelBase = 'block text-sm font-medium text-gray-600 mb-1';

    $errorText = 'text-xs text-red-600 mt-1';
@endphp

<form method="POST"
      action="{{ $isEdit
          ? route('llm-apis.update', $llmApi)
          : route('llm-apis.store') }}"
      class="p-4 space-y-4 bg-white border border-gray-300 rounded-lg">

    @csrf
    @if($isEdit)
        @method('PUT')
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

        <div>
            <label class="{{ $labelBase }}">
                Name <span class="text-red-500">*</span>
            </label>
            <input
                name="name"
                required
                value="{{ old('name', $llmApi->name ?? '') }}"
                class="{{ $inputBase }} @error('name') {{ $errorBase }} @enderror"
            >
            @error('name')
            <p class="{{ $errorText }}">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="{{ $labelBase }}">
                Model <span class="text-red-500">*</span>
            </label>
            <input
                name="model"
                required
                value="{{ old('model', $llmApi->model ?? '') }}"
                class="{{ $inputBase }} @error('model') {{ $errorBase }} @enderror"
            >
            @error('model')
            <p class="{{ $errorText }}">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="{{ $labelBase }}">
                Version <span class="text-red-500">*</span>
            </label>
            <input
                name="version"
                required
                value="{{ old('version', $llmApi->version ?? '') }}"
                class="{{ $inputBase }} @error('version') {{ $errorBase }} @enderror"
            >
            @error('version')
            <p class="{{ $errorText }}">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="{{ $labelBase }}">
                Status <span class="text-red-500">*</span>
            </label>
            <select
                name="status"
                required
                class="{{ $inputBase }} @error('status') {{ $errorBase }} @enderror">
                <option value="">-- Select --</option>
                <option value="active"
                    @selected(old('status', $llmApi->status->value ?? '') === 'active')>
                    Active
                </option>
                <option value="inactive"
                    @selected(old('status', $llmApi->status->value ?? '') === 'inactive')>
                    Inactive
                </option>
            </select>
            @error('status')
            <p class="{{ $errorText }}">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div>
        <label class="{{ $labelBase }}">
            API Key <span class="text-red-500">*</span>
        </label>
        <input
            name="api_key"
            required
            value="{{ old('api_key', $llmApi->api_key ?? '') }}"
            class="{{ $inputBase }} @error('api_key') {{ $errorBase }} @enderror"
        >
        @error('api_key')
        <p class="{{ $errorText }}">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="{{ $labelBase }}">
            Description
        </label>
        <textarea
            name="description"
            rows="3"
            class="{{ $inputBase }} @error('description') {{ $errorBase }} @enderror"
        >{{ old('description', $llmApi->description ?? '') }}</textarea>
        @error('description')
        <p class="{{ $errorText }}">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="{{ $labelBase }}">
            System Prompt <span class="text-red-500">*</span>
        </label>
        <textarea
            name="prompt"
            rows="8"
            required
            class="{{ $inputBase }} font-mono @error('prompt') {{ $errorBase }} @enderror"
        >{{ old('prompt', $llmApi->prompt ?? '') }}</textarea>
        @error('prompt')
        <p class="{{ $errorText }}">{{ $message }}</p>
        @enderror
    </div>

    <div class="px-4 py-3 -mx-4 border-t border-gray-200 flex justify-end gap-2">
        <button
            type="button"
            onclick="window.location.href='{{ $isEdit
                ? route('llm-apis.show', $llmApi)
                : route('llm-apis.index') }}'"
            class="px-4 py-2 text-sm border border-gray-300 rounded-md
                   hover:bg-gray-50 transition">
            Cancel
        </button>

        <button
            type="submit"
            class="px-5 py-2 text-sm font-medium bg-blue-600 text-white rounded-md
                   hover:bg-blue-700 transition">
            {{ $isEdit ? 'Update' : 'Save' }}
        </button>
    </div>
</form>
