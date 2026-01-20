@extends('layouts.sidebar')

@section('title', 'User Management')

@section('content')

    <header class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-2xl font-bold">User Management</h2>
            <p class="text-sm text-gray-500">
                View system users
            </p>
        </div>
    </header>

    <div class="bg-white border rounded-lg overflow-hidden">
        <table class="w-full text-left border-collapse table-fixed">

            {{-- 🔒 lock column width --}}
            <colgroup>
                <col class="w-2/5">  {{-- User (40%) --}}
                <col class="w-1/6">  {{-- Role (16%) --}}
                <col class="w-1/6">  {{-- Status (16%) --}}
                <col class="w-1/6">  {{-- Last Seen (16%) --}}
            </colgroup>

            <thead>
            <tr class="bg-gray-50 border-b">
                <th class="px-6 py-3 text-xs font-bold text-gray-500 uppercase">
                    User
                </th>
                <th class="px-6 py-3 text-xs font-bold text-gray-500 uppercase">
                    Role
                </th>
                <th class="px-6 py-3 text-xs font-bold text-gray-500 uppercase">
                    Status
                </th>
                <th class="px-6 py-3 text-xs font-bold text-gray-500 uppercase">
                    Last Seen
                </th>
            </tr>
            </thead>

            <tbody class="divide-y">
            @forelse ($users as $user)
                <tr class="hover:bg-gray-50">

                    {{-- user info --}}
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3 overflow-hidden">
                            <img
                                src="{{ $user->profile_path }}"
                                alt="Profile"
                                class="w-10 h-10 rounded-full object-cover flex-shrink-0"
                            >

                            <div class="overflow-hidden">
                                <a href="{{ route('users.show', $user) }}"
                                   class="font-semibold text-sm text-gray-900 hover:underline">
                                    {{ $user->name }}
                                </a>
                                <div class="text-xs text-gray-500 truncate">
                                    {{ $user->email }}
                                </div>
                            </div>
                        </div>
                    </td>

                    {{-- role --}}
                    <td class="px-6 py-4 text-sm text-gray-700 truncate">
                        {{ $user->role->label() }}
                    </td>

                    {{-- status --}}
                    <td class="px-6 py-4">
                    <span class="inline-block px-2 py-1 text-xs font-semibold rounded
                        {{ $user->status === \App\Enums\UserStatus::ACTIVE
                            ? 'bg-green-100 text-green-700'
                            : 'bg-red-100 text-red-700' }}">
                        {{ $user->status->label() }}
                    </span>
                    </td>

                    {{-- updated_at --}}
                    <td class="px-6 py-4 text-sm text-gray-500 whitespace-nowrap">
                        {{ $user->updated_at->format('d M Y') }}
                    </td>

                </tr>
            @empty
                <tr>
                    <td colspan="4" class="px-6 py-10 text-center text-gray-500">
                        No users found.
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    {{-- pagination --}}
    @if ($users->hasPages())
        @php
            $current = $users->currentPage();
            $last = $users->lastPage();
            $window = 5;
            $half = intdiv($window, 2);

            $start = max(1, $current - $half);
            $end = min($last, $start + $window - 1);
            $start = max(1, $end - $window + 1);
        @endphp

        <div class="flex items-center justify-between mt-6 text-sm text-gray-600">

            {{-- info --}}
            <div>
                Showing
                <span class="font-semibold">{{ $users->firstItem() }}</span>
                –
                <span class="font-semibold">{{ $users->lastItem() }}</span>
                of
                <span class="font-semibold">{{ $users->total() }}</span>
                users
            </div>

            {{-- page links --}}
            <div class="flex items-center space-x-1">

                {{-- Prev --}}
                @if ($users->onFirstPage())
                    <span class="px-3 py-1 text-gray-400 border rounded cursor-not-allowed">
                    Prev
                </span>
                @else
                    <a href="{{ $users->previousPageUrl() }}"
                       class="px-3 py-1 border rounded hover:bg-gray-100">
                        Prev
                    </a>
                @endif

                {{-- Page numbers (fixed 5) --}}
                @for ($page = $start; $page <= $end; $page++)
                    @if ($page === $current)
                        <span class="px-3 py-1 bg-blue-600 text-white border rounded">
                        {{ $page }}
                    </span>
                    @else
                        <a href="{{ $users->url($page) }}"
                           class="px-3 py-1 border rounded hover:bg-gray-100">
                            {{ $page }}
                        </a>
                    @endif
                @endfor

                {{-- Next --}}
                @if ($users->hasMorePages())
                    <a href="{{ $users->nextPageUrl() }}"
                       class="px-3 py-1 border rounded hover:bg-gray-100">
                        Next
                    </a>
                @else
                    <span class="px-3 py-1 text-gray-400 border rounded cursor-not-allowed">
                    Next
                </span>
                @endif

            </div>
        </div>
    @endif

@endsection
