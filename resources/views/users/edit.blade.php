@extends('layouts.sidebar')

@section('title', 'Edit User')

@section('content')

    <div class="flex items-center gap-2 text-sm mb-3">
        <a href="{{ route('users.index') }}"
           class="text-blue-600 underline hover:text-blue-400">
            User Management
        </a>
        <span class="text-gray-400">/</span>
        <a href="{{ route('users.show', $user) }}"
           class="text-blue-600 underline hover:text-blue-400">
            {{ $user->name }}
        </a>
        <span class="text-gray-400">/</span>
        <span class="text-gray-500">Edit</span>
    </div>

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
            Edit user status
        </p>
    </div>

    <div class="bg-white border border-gray-300 rounded-lg overflow-hidden">

        <form method="POST" action="{{ route('users.update', $user) }}">
            @csrf
            @method('PUT')

            @php
                $inputReadonly = 'w-full border border-gray-300 rounded-md px-3 py-2 text-sm
                                  bg-gray-50 text-gray-700 cursor-not-allowed';

                $inputEditable = 'w-full border border-gray-300 rounded-md px-3 py-2 text-sm
                                  focus:outline-none focus:border-blue-500
                                  focus:ring-1 focus:ring-blue-500';

                $errorBase = 'border-red-500 focus:border-red-500 focus:ring-red-500';

                $labelBase = 'block text-sm font-medium text-gray-600 mb-1';

                $errorText = 'text-xs text-red-600 mt-1';
            @endphp

            <div class="grid grid-cols-1 md:grid-cols-4">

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

                <div class="md:col-span-3 p-6">

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                        <div>
                            <label class="{{ $labelBase }}">User ID</label>
                            <input value="#{{ $user->id }}" disabled class="{{ $inputReadonly }}">
                        </div>

                        <div>
                            <label class="{{ $labelBase }}">Name</label>
                            <input value="{{ $user->name }}" disabled class="{{ $inputReadonly }}">
                        </div>

                        <div>
                            <label class="{{ $labelBase }}">Email</label>
                            <input value="{{ $user->email }}" disabled class="{{ $inputReadonly }}">
                        </div>

                        <div>
                            <label class="{{ $labelBase }}">Role</label>
                            <input value="{{ $user->role->label() }}" disabled class="{{ $inputReadonly }}">
                        </div>

                        <div>
                            <label class="{{ $labelBase }}">
                                Status <span class="text-red-500">*</span>
                            </label>

                            @php
                                $cannotBan =
                                    $user->role === \App\Enums\UserRole::ADMIN ||
                                    $user->id === auth()->id();
                            @endphp

                            <select
                                name="status"
                                required
                                class="{{ $inputEditable }} @error('status') {{ $errorBase }} @enderror">

                                <option value="active"
                                    @selected(old('status', $user->status->value) === 'active')>
                                    Active
                                </option>

                                <option value="banned"
                                    @disabled($cannotBan)
                                    @selected(old('status', $user->status->value) === 'banned')>
                                    Banned
                                </option>
                            </select>

                            @if($cannotBan)
                                <p class="text-xs text-gray-500 mt-1">
                                    This account cannot be banned.
                                </p>
                            @endif

                            @error('status')
                            <p class="{{ $errorText }}">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="{{ $labelBase }}">Email Verified At</label>
                            <input
                                value="{{ $user->email_verified_at
                ? $user->email_verified_at->format('d M Y H:i')
                : '-' }}"
                                disabled
                                class="{{ $inputReadonly }}">
                        </div>

                        <div>
                            <label class="{{ $labelBase }}">Created At</label>
                            <input
                                value="{{ $user->created_at->format('d M Y H:i') }}"
                                disabled
                                class="{{ $inputReadonly }}">
                        </div>

                        <div>
                            <label class="{{ $labelBase }}">Last Updated</label>
                            <input
                                value="{{ $user->updated_at->format('d M Y H:i') }}"
                                disabled
                                class="{{ $inputReadonly }}">
                        </div>

                    </div>
                </div>
            </div>

            <div class="px-6 py-4 border-t border-gray-200 flex justify-end gap-2">

                <a href="{{ route('users.show', $user) }}"
                   class="px-4 py-2 text-sm border border-gray-300 rounded-md
                          hover:bg-gray-50 transition">
                    Cancel
                </a>

                <button
                    type="submit"
                    class="px-5 py-2 text-sm font-medium bg-blue-600 text-white rounded-md
                           hover:bg-blue-700 transition">
                    Update
                </button>
            </div>

        </form>
    </div>

@endsection
