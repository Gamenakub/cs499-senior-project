@php
    $isEdit = isset($journalApi);

    $inputBase = 'w-full border border-gray-300 rounded-md px-3 py-2 text-sm
                  focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500';

    $errorBase = 'border-red-500 focus:border-red-500 focus:ring-red-500';

    $labelBase = 'block text-sm font-medium text-gray-600 mb-1';

    $errorText = 'text-xs text-red-600 mt-1';
@endphp

<form method="POST"
      action="{{ $isEdit
          ? route('journal-apis.update', $journalApi)
          : route('journal-apis.store') }}"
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
                value="{{ old('name', $journalApi->name ?? '') }}"
                class="{{ $inputBase }} @error('name') {{ $errorBase }} @enderror"
            >
            @error('name')
            <p class="{{ $errorText }}">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="{{ $labelBase }}">
                Endpoint <span class="text-red-500">*</span>
            </label>
            <input
                name="endpoint"
                value="{{ old('endpoint', $journalApi->endpoint ?? '') }}"
                class="{{ $inputBase }} @error('endpoint') {{ $errorBase }} @enderror"
            >
            @error('endpoint')
            <p class="{{ $errorText }}">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="{{ $labelBase }}">
                Query Parameter <span class="text-red-500">*</span>
            </label>
            <input
                name="query_parameter"
                value="{{ old('query_parameter', $journalApi->query_parameter ?? '') }}"
                class="{{ $inputBase }} @error('query_parameter') {{ $errorBase }} @enderror"
            >
            @error('query_parameter')
            <p class="{{ $errorText }}">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="{{ $labelBase }}">
                Status <span class="text-red-500">*</span>
            </label>
            <select
                name="status"
                class="{{ $inputBase }} @error('status') {{ $errorBase }} @enderror">
                <option value="">-- Select --</option>
                <option value="active"
                    @selected(old('status', $journalApi->status->value ?? '') === 'active')>
                    Active
                </option>
                <option value="inactive"
                    @selected(old('status', $journalApi->status->value ?? '') === 'inactive')>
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
            Description
        </label>
        <textarea
            name="description"
            rows="3"
            class="{{ $inputBase }} @error('description') {{ $errorBase }} @enderror"
        >{{ old('description', $journalApi->description ?? '') }}</textarea>
        @error('description')
        <p class="{{ $errorText }}">{{ $message }}</p>
        @enderror
    </div>

    <div class="px-4 py-3 -mx-4 border-t border-gray-200 flex justify-end gap-2">
        <button
            type="button"
            onclick="window.location.href='{{ $isEdit
                ? route('journal-apis.show', $journalApi)
                : route('journal-apis.index') }}'"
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
