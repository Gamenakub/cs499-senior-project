@extends('layouts.sidebar')

@section('title', $user->name)

@section('content')

    {{-- Breadcrumb --}}
    <div class="flex items-center gap-2 text-sm mb-3">
        <a href="{{ route('users.index') }}"
           class="text-blue-600 underline hover:text-blue-400">
            User Management
        </a>
        <span class="text-gray-400">/</span>
        <span class="text-gray-500">{{ $user->name }}</span>
    </div>

    {{-- Header --}}
    <div class="mb-4">
        <div class="flex items-center gap-2">
            <h1 class="text-2xl font-semibold text-gray-800">
                {{ $user->name }}
            </h1>

            <span class="text-xs font-medium px-2 py-0.5 rounded-full
                {{ $user->status === \App\Enums\UserStatus::ACTIVE
                    ? 'bg-green-100 text-green-700'
                    : 'bg-red-100 text-red-700' }}">
                {{ $user->status->label() }}
            </span>
        </div>

        <p class="text-sm text-gray-500 mt-1">
            User account details
        </p>
    </div>

    {{-- Main Card --}}
    <div class="bg-white border border-gray-300 rounded-lg overflow-hidden">

        <div class="grid grid-cols-1 md:grid-cols-4">

            {{-- LEFT : Avatar --}}
            <div class="flex flex-col items-center justify-center p-6 border-b md:border-b-0 md:border-r border-gray-200">

                <div class="w-32 h-32 mb-4">
                    @if($user->profile_path)
                        <img
                            src="{{ $user->profile_path }}"
                            alt="{{ $user->name }}"
                            class="w-full h-full rounded-full object-cover border border-gray-300"
                        >
                    @else
                        <div
                            class="w-full h-full rounded-full bg-gray-200 flex items-center justify-center
                                   text-gray-500 text-3xl font-semibold">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                    @endif
                </div>

                <div class="text-sm font-semibold text-gray-800 text-center">
                    {{ $user->name }}
                </div>

                <div class="text-xs text-gray-500 mt-1 text-center break-all">
                    {{ $user->email }}
                </div>
            </div>

            {{-- RIGHT : Detail Info --}}
            <div class="md:col-span-3 p-6">

                <div class="grid grid-cols-[200px_1fr] gap-y-4 text-sm">

                    <div class="text-gray-500">User ID</div>
                    <div class="text-gray-800">#{{ $user->id }}</div>

                    <div class="text-gray-500">Name</div>
                    <div class="text-gray-800">{{ $user->name }}</div>

                    <div class="text-gray-500">Email</div>
                    <div class="text-gray-800">{{ $user->email }}</div>

                    <div class="text-gray-500">Role</div>
                    <div class="text-gray-800">{{ $user->role->label() }}</div>

                    <div class="text-gray-500">Status</div>
                    <div class="text-gray-800">{{ $user->status->label() }}</div>

                    <div class="text-gray-500">Email Verified At</div>
                    <div class="text-gray-800">
                        {{ $user->email_verified_at
                            ? $user->email_verified_at->format('d M Y H:i')
                            : '-' }}
                    </div>

                    <div class="text-gray-500">Created At</div>
                    <div class="text-gray-800">
                        {{ $user->created_at->format('d M Y H:i') }}
                    </div>

                    <div class="text-gray-500">Last Updated</div>
                    <div class="text-gray-800">
                        {{ $user->updated_at->format('d M Y H:i') }}
                    </div>

                    @if($user->deleted_at)
                        <div class="text-gray-500">Deleted At</div>
                        <div class="text-red-600">
                            {{ $user->deleted_at->format('d M Y H:i') }}
                        </div>
                    @endif

                </div>
            </div>
        </div>

        {{-- Actions --}}
        <div class="px-6 py-4 border-t border-gray-200 flex justify-end gap-2">

            <form method="POST"
                  action="{{ route('users.destroy', $user) }}"
                  onsubmit="return confirm('Delete this user?')">
                @csrf
                @method('DELETE')

                <button
                    type="submit"
                    class="px-4 py-2 text-sm border border-red-300 text-red-600 rounded-md
                           hover:bg-red-50 transition">
                    Delete
                </button>
            </form>

            <a href="{{ route('users.edit', $user) }}"
               class="px-5 py-2 text-sm font-medium bg-blue-600 text-white rounded-md
                      hover:bg-blue-700 transition">
                Edit
            </a>
        </div>
    </div>

@endsection
