<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SIWAS') · SIWAS</title>
    <meta name="description" content="@yield('meta_description', 'SIWAS — Sistem Informasi Wisata Alam Semarang. Temukan wisata alam terbaik di Semarang.')">
    <link rel="icon" type="image/png" href="{{ asset('images/siwas-logo.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="visitor-body">
    <div class="visitor-frame">
    <header class="site-header">
        <div class="container nav-wrap">
            <a class="brand" href="{{ route('landing') }}" aria-label="SIWAS, beranda">
                <img class="brand-mark" src="{{ asset('images/siwas-logo.png') }}" alt="" aria-hidden="true">
                <span>SIWAS<small>Sistem Informasi Wisata Alam Semarang</small></span>
            </a>
            <x-history-controls :fallback="route('home')" />
            <button class="menu-toggle" type="button" aria-label="Buka menu" aria-expanded="false" data-menu-toggle>
                <span></span><span></span><span></span>
            </button>
            <nav class="main-nav" data-menu>
                <a href="{{ route('home') }}" @class(['active' => request()->routeIs('home', 'landing')])>Beranda</a>
                <a href="{{ route('tourism.index') }}" @class(['active' => request()->routeIs('tourism.*')])>Jelajahi</a>
                <a href="{{ route('home') }}#about">Tentang SIWAS</a>
                <a href="{{ route('home') }}#contact">Bantuan</a>
                @auth
                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}">Admin</a>
                    @else
                        <a class="nav-profile" href="{{ route('profile.show') }}" @class(['active' => request()->routeIs('profile.*')])>♙ <span>Profil</span></a>
                    @endif
                    <form action="{{ route('logout') }}" method="POST" class="nav-logout">@csrf<button class="nav-login nav-logout-button" type="submit">Keluar</button></form>
                @else
                    <a class="nav-login nav-login-button" href="{{ route('login') }}">♙ <span>Login</span></a>
                @endauth
            </nav>
        </div>
    </header>

    @if (session('success') || session('error'))
        <div class="container flash-wrap">
            <div class="flash {{ session('error') ? 'flash-error' : 'flash-success' }}" role="status">
                {{ session('success') ?? session('error') }}
            </div>
        </div>
    @endif

    <main>
        @yield('content')
    </main>

    <footer class="site-footer" id="contact">
        <div class="container footer-inner">
            <a class="brand brand-light" href="{{ route('landing') }}"><img class="brand-mark" src="{{ asset('images/siwas-logo.png') }}" alt="" aria-hidden="true"><span>SIWAS<small>Sistem Informasi Wisata Alam Semarang</small></span></a>
            <p>Temukan tempat baru, nikmati alam Semarang.</p>
            <a class="admin-entry-link" href="{{ route('admin.login') }}">Masuk sebagai pengelola <span aria-hidden="true">→</span></a>
        </div>
        <div class="container footer-bottom"><span>© {{ now()->year }} SIWAS. Hak cipta dilindungi.</span><span>Sistem Informasi Wisata Alam Semarang</span></div>
    </footer>
    </div>
</body>
</html>
