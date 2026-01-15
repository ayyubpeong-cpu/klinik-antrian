<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Klinik Antrian</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="min-h-screen flex items-center justify-center">

<div class="text-center">
    <h1 class="text-6xl title-sonic mb-6">🏥 KLINIK ANTRIAN</h1>
    <p class="text-gray-300 mb-10">Sistem antrian klinik modern</p>

    <div class="flex gap-6 justify-center">
        <a href="{{ route('login') }}" class="btn-sonic">LOGIN</a>
        <a href="{{ route('register') }}"
           class="btn-sonic bg-transparent border border-cyan-400 text-cyan-400 hover:bg-cyan-400 hover:text-black">
            REGISTER
        </a>
    </div>
</div>

</body>
</html>