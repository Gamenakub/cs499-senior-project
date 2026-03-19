<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User</title>
    @vite('resources/css/app.css')
</head>
<body class="min-h-screen flex items-center justify-center bg-gray-100">
<h1 class="text-4xl font-bold text-gray-800">
    User
</h1>
<div>
    <form method="POST" action="{{ route('logout') }}">
        @csrf

        <button type="submit"
                class="w-full flex items-center gap-3 px-3 py-2 rounded
               hover:bg-gray-100 text-red-500 text-left">
            Logout
        </button>
    </form>
</div>
</body>
</html>
