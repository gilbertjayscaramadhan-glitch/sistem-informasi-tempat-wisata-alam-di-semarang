<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Panel admin') · SIWAS Pengelola</title>
    <link rel="icon" type="image/png" href="{{ asset('images/siwas-logo.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="admin-body">
    <div class="admin-shell">
        <aside class="admin-sidebar">
            <a class="admin-brand" href="{{ route('admin.dashboard') }}">
                <img src="{{ asset('images/siwas-logo.png') }}" alt="">
                <span>SIWAS<small>Panel Pengelola</small></span>
            </a>
            <div class="admin-sidebar-label">MENU PENGELOLA</div>
            <nav class="admin-nav">
                <a href="{{ route('admin.dashboard') }}" @class(['active' => request()->routeIs('admin.dashboard')])><span aria-hidden="true">▦</span><span>Ringkasan</span></a>
                <a href="{{ route('admin.wisata.index') }}" @class(['active' => request()->routeIs('admin.wisata.*')])><span aria-hidden="true">⌖</span><span>Data wisata</span></a>
                <a href="{{ route('admin.kategori.index') }}" @class(['active' => request()->routeIs('admin.kategori.*')])><span aria-hidden="true">◈</span><span>Kategori</span></a>
                <a href="{{ route('admin.users.index') }}" @class(['active' => request()->routeIs('admin.users.*')])><span aria-hidden="true">♙</span><span>Pengunjung</span></a>
                <a href="{{ route('admin.reviews.index') }}" @class(['active' => request()->routeIs('admin.reviews.*')])><span aria-hidden="true">☆</span><span>Ulasan</span><span class="admin-nav-count">{{ \App\Models\Review::where('is_approved', false)->count() }}</span></a>
            </nav>
            <div class="admin-sidebar-bottom">
                <a href="{{ route('home') }}"><span aria-hidden="true">↗</span><span>Lihat situs</span></a>
                <form action="{{ route('logout') }}" method="POST">@csrf<button class="admin-logout-button" type="submit"><span aria-hidden="true">⇥</span><span>Keluar</span></button></form>
            </div>
        </aside>
        <div class="admin-main">
            <header class="admin-topbar">
                <div class="admin-topbar-title"><span class="admin-mobile-label">SIWAS</span><span>@yield('breadcrumb', 'Panel pengelola')</span></div>
                <div class="admin-topbar-actions">
                    <x-history-controls :fallback="route('admin.dashboard')" />
                    <a class="admin-site-link" href="{{ route('home') }}"><span aria-hidden="true">↗</span> Lihat situs</a>
                    <div class="admin-user"><span class="admin-user-avatar">{{ mb_substr(auth()->user()->name, 0, 1) }}</span><span>{{ auth()->user()->name }}<small>Administrator</small></span></div>
                    <form action="{{ route('logout') }}" method="POST" class="admin-topbar-logout">@csrf<button class="admin-logout-button" type="submit">Keluar</button></form>
                </div>
            </header>
            <main class="admin-content">
                @if (session('success'))<div class="flash flash-success" role="status">{{ session('success') }}</div>@endif
                @if (session('error'))<div class="flash flash-error" role="alert">{{ session('error') }}</div>@endif
                @if ($errors->any())<div class="flash flash-error" role="alert">{{ $errors->first() }}</div>@endif
                @yield('content')
            </main>
            <footer class="admin-footer"><span>© {{ now()->year }} SIWAS</span><span>Sistem Informasi Wisata Alam Semarang</span></footer>
        </div>
    </div>
</body>
</html>
