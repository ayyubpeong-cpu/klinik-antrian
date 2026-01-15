<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Klinik' }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen font-sans">
    <nav class="bg-blue-600 p-4 text-white flex justify-between">
        <a href="#" class="font-bold text-lg">Klinik</a>
        @auth
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="bg-red-500 px-3 py-1 rounded hover:bg-red-600">Logout</button>
            </form>
        @endauth
    </nav>

    <div class="container mx-auto p-4">
        @if(session('success'))
            <div class="bg-green-200 text-green-800 p-3 rounded mb-4">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="bg-red-200 text-red-800 p-3 rounded mb-4">{{ session('error') }}</div>
        @endif
        @yield('content')
    </div>
</body>
</html>
