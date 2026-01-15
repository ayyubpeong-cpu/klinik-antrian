<!DOCTYPE html>
<html>
<head>
    <title>Pasien Dashboard</title>
    <style>
        body{background:#020617;color:white;font-family:Arial;padding:40px}
        .card{background:#0f172a;padding:30px;border-radius:16px;box-shadow:0 0 20px cyan}
    </style>
</head>
<body>
<div class="card">
    <h1>Dashboard Pasien</h1>
    <p>Halo, {{ auth()->user()->name }}</p>
    <p>Role: PASIEN</p>
    <form method="POST" action="/logout">@csrf<button>Logout</button></form>
</div>
</body>
</html>
