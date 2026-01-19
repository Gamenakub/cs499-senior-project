<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'ComSci Research AI')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 overflow-hidden">
<div class="flex h-screen">

    <aside
        id="sidebar"
        class="fixed top-0 left-0 z-40 w-64 h-screen
           bg-white border-r border-gray-300
           flex flex-col
           transform -translate-x-full transition-transform duration-300
           md:static md:translate-x-0">

        <div>
            <div class="flex items-center justify-between p-4 md:hidden">
                <div class="font-bold text-blue-600">ComSci Research AI</div>
                <button id="closeSidebar" class="text-2xl">&times;</button>
            </div>

            <div class="hidden md:block p-6 font-bold text-xl text-blue-600">
                ComSci<br>Research AI
            </div>

            <nav class="px-4 space-y-1">
                <a href="{{ route('journal-apis.index') }}"
                   class="flex items-center gap-3 px-3 py-2 rounded bg-blue-50 text-blue-600">
                    Article Sync
                </a>
            </nav>
        </div>

        <div class="mt-auto p-4 border-t border-gray-300">
            <a href="#" class="flex items-center gap-3 px-3 py-2 rounded hover:bg-gray-100 text-red-500">
                Logout
            </a>
        </div>
    </aside>


    <main class="flex-1 p-4 overflow-y-auto">
        <button
            id="openSidebar"
            class="md:hidden mb-4 inline-flex items-center gap-2 px-4 py-2 bg-white rounded-lg shadow">
            ☰ Menu
        </button>
    @yield('content')
    </main>
</div>
</body>
</html>
