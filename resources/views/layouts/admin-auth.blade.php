<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Login pengelola') · SIWAS Pengelola</title>
    <link rel="icon" type="image/png" href="{{ asset('images/siwas-logo.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="admin-auth-body">
    <div class="admin-auth-shell">
        <header class="admin-auth-header">
            <a class="admin-auth-brand" href="{{ route('admin.login') }}">
                <img src="{{ asset('images/siwas-logo.png') }}" alt="">
                <span>SIWAS<small>Panel Pengelola</small></span>
            </a>
            <a class="admin-auth-back" href="{{ route('landing') }}">Kembali ke situs pengunjung</a>
        </header>
        <main class="admin-auth-main">
            @yield('content')
        </main>
        <footer class="admin-auth-footer">Akses khusus untuk pengelola SIWAS</footer>
    </div>
</body>
</html>
