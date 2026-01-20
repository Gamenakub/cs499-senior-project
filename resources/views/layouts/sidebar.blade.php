<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'ComSci Research AI')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>

<body class="bg-gray-100 h-screen overflow-hidden">

<div class="flex h-screen">

    {{-- Sidebar --}}
    <aside class="w-64 bg-white border-r border-gray-300 flex flex-col justify-between">
        <div>
            <div class="p-6 font-bold text-xl text-blue-600">
                ComSci<br>Research AI
            </div>

            <nav class="px-4 space-y-1">
                <a href="{{ route('article-sync') }}"
                   class="block px-3 py-2 rounded
                   {{ request()->routeIs('article-sync')
                        ? 'bg-blue-50 text-blue-600'
                        : 'hover:bg-gray-100' }}">
                    Article Sync
                </a>

                <a href="{{ route('llm-apis.index') }}"
                   class="block px-3 py-2 rounded
                   {{ request()->routeIs('llm-apis.*')
                        ? 'bg-blue-50 text-blue-600'
                        : 'hover:bg-gray-100' }}">
                    LLM API Management
                </a>

                <a href="{{ route('users.index') }}"
                   class="block px-3 py-2 rounded
                    {{ request()->routeIs('users.*')
                        ? 'bg-blue-50 text-blue-600'
                        : 'hover:bg-gray-100' }}">
                    User Management
                </a>
            </nav>
        </div>

        <div class="p-4 border-t border-gray-300">
            <a href="#"
               class="block px-3 py-2 rounded hover:bg-gray-100 text-red-500">
                Logout
            </a>

            <div class="mt-4 text-sm">
                <div class="font-semibold">Administrator</div>
                <div class="text-gray-500">admin01@gmail.com</div>
            </div>
        </div>
    </aside>

    <div class="flex-1 flex flex-col overflow-hidden">

        <main class="flex-1 overflow-y-auto p-6">

            {{-- Success message --}}
            @if (session('success'))
                <div class="mb-4 px-4 py-3 bg-green-100 border border-green-300 text-green-700 rounded">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Error message --}}
            @if (session('error'))
                <div class="mb-4 px-4 py-3 bg-red-100 border border-red-300 text-red-700 rounded">
                    {{ session('error') }}
                </div>
            @endif

            {{-- Validation errors --}}
            @if ($errors->any())
                <div class="mb-4 px-4 py-3 bg-red-100 border border-red-300 text-red-700 rounded">
                    <div class="font-semibold mb-1">
                        Please fix the following errors:
                    </div>
                    <ul class="list-disc list-inside text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')

        </main>


    </div>

</div>

</body>
</html>
