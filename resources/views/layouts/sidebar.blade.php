<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'ComSci Research AI')</title>

    @vite('resources/css/app.css')
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-gray-100">
<div class="flex min-h-screen">

    <aside class="w-64 bg-white border-r border-gray-300 flex flex-col justify-between">
        <div>
            <div class="p-6 font-bold text-xl text-blue-600">
                ComSci<br>Research AI
            </div>

            <nav class="px-4 space-y-1">
                <a href="{{ route('article-sync') }}"
                   class="flex items-center gap-3 px-3 py-2 rounded
       {{ request()->routeIs('article-sync') ? 'bg-blue-50 text-blue-600' : 'hover:bg-gray-100' }}">
                    Article Sync
                </a>

                <a href="{{ route('llm-apis.index') }}"
                   class="flex items-center gap-3 px-3 py-2 rounded
       {{ request()->routeIs('llm-apis.index') ? 'bg-blue-50 text-blue-600' : 'hover:bg-gray-100' }}">
                    LLM API Management
                </a>
            </nav>
        </div>

        <div class="p-4 border-t border-gray-300">
            <a href="#" class="flex items-center gap-3 px-3 py-2 rounded hover:bg-gray-100 text-red-500">
                Logout
            </a>

            <div class="flex items-center gap-3 mt-4">
                <div class="text-sm">
                    <div class="font-semibold">Administrator</div>
                    <div class="text-gray-500">admin01@gmail.com</div>
                </div>
            </div>
        </div>
    </aside>

    <main class="flex-1 p-6">
        @yield('content')
    </main>

</div>
</body>
</html>
