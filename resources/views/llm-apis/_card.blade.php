@php
    use App\Enums\LlmApiStatus;
@endphp

<div class="flex justify-between items-center bg-white border rounded-xl px-6 py-4 shadow-sm">

    <div>
        <h3 class="text-lg font-semibold">{{ $api->name }}</h3>
        <p class="text-sm text-gray-400">
            {{ $api->description ?: 'No description' }}
        </p>
    </div>

    <div class="flex items-center gap-4">

        <button
            @click="
                open = true;
                edit = true;
                api = {{ $api->toJson() }};
            "
            class="p-2 border rounded-lg hover:bg-gray-50">
            ✏️
        </button>

        <form method="POST"
              action="{{ route('llm-apis.destroy', $api) }}"
              onsubmit="return confirm('Delete this API?')">
            @csrf
            @method('DELETE')

            <button class="p-2 border border-red-300 text-red-500 rounded-lg hover:bg-red-50">
                🗑
            </button>
        </form>

        <x-buttons.toggle-button
            :active="$api->status === LlmApiStatus::ACTIVE"
            :url="route('llm-apis.toggle', $api)"
        />

    </div>
</div>
