<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#111110">
    <title>@yield('title', 'Dashboard') - SSST Coffee Admin</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}?v={{ filemtime(public_path('css/admin.css')) }}">
</head>
<body>
@php
    $navLinks = [
        ['admin.dashboard', 'Ringkasan', 'admin.dashboard'],
        ['admin.menu-items.index', 'Menu kopi', 'admin.menu-items.*'],
        ['admin.products.index', 'Merch', 'admin.products.*'],
        ['admin.ig-events.index', 'Event IG', 'admin.ig-events.*'],
        ['admin.outlets.index', 'Outlet', 'admin.outlets.*'],
        ['admin.orders.index', 'Pesanan', 'admin.orders.*'],
        ['admin.analytics.index', 'Analytics', 'admin.analytics.*'],
    ];
@endphp
<div class="admin-shell">
    <header class="admin-topbar">
        <div class="admin-topbar__brand">
            <img src="{{ asset('images/logo.png') }}" alt="SSST Coffee">
            <span>Dashboard</span>
        </div>
        <button type="button" class="nav-toggle" data-nav-toggle aria-expanded="false" aria-controls="admin-sidebar">Menu</button>
    </header>
    <div class="admin-backdrop" data-nav-close></div>

    <aside class="admin-sidebar" id="admin-sidebar" aria-label="Navigasi dashboard">
        <a class="brand" href="{{ route('admin.dashboard') }}">
            <img src="{{ asset('images/logo.png') }}" alt="SSST Coffee">
            <span>Dashboard</span>
        </a>
        <nav class="admin-nav" aria-label="Menu dashboard">
            @foreach ($navLinks as [$route, $label, $pattern])
                @php $active = request()->routeIs($pattern); @endphp
                <a class="nav-link {{ $active ? 'is-active' : '' }}" href="{{ route($route) }}" @if ($active) aria-current="page" @endif>{{ $label }}</a>
            @endforeach
        </nav>
        <div class="admin-user">
            <span class="admin-user__name">{{ auth()->user()->email }}</span>
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit" class="link-btn">Keluar</button>
            </form>
        </div>
    </aside>

    <div class="admin-main">
        <main class="admin-content">
            @if (session('success'))
                <div class="alert alert--success" role="status">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="alert alert--error" role="alert">{{ session('error') }}</div>
            @endif
            @if ($errors->any())
                <div class="alert alert--error" role="alert">
                    <ul>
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
<script>
    (() => {
        const body = document.body;
        const toggle = document.querySelector('[data-nav-toggle]');
        const close = () => {
            body.classList.remove('nav-open');
            toggle?.setAttribute('aria-expanded', 'false');
        };
        toggle?.addEventListener('click', () => {
            const open = body.classList.toggle('nav-open');
            toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
        document.querySelectorAll('[data-nav-close], .admin-nav a').forEach((el) => el.addEventListener('click', close));
        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') close();
        });
    })();
</script>
</body>
</html>
