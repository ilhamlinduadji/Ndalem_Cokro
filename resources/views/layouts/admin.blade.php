<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Panel') · Ndalem Cokro</title>
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body class="admin-body">
    <div class="admin-shell">
        <aside class="sidebar">
            <a class="brand" href="{{ route('admin.dashboard') }}">
                <span class="brand-title">NDALEM COKRO</span>
                <span class="brand-subtitle">GUEST HOUSE BANYURADEN</span>
            </a>
            <div class="sidebar-label">ADMIN PANEL</div>
            <nav class="sidebar-nav" aria-label="Navigasi admin">
                <a href="{{ route('admin.dashboard') }}" @class(['nav-link', 'is-active' => request()->routeIs('admin.dashboard')])>
                    Dashboard Utama
                </a>
                <a href="{{ route('admin.kalender.index') }}" @class(['nav-link', 'is-active' => request()->routeIs('admin.kalender.*')])>
                    Kelola Kalender
                </a>
                <a href="{{ route('admin.reservasi.index') }}" @class(['nav-link', 'is-active' => request()->routeIs('admin.reservasi.*')])>
                    Kelola Reservasi
                </a>
                <a href="{{ route('admin.informasi.index') }}" @class(['nav-link', 'is-active' => request()->routeIs('admin.informasi.*')])>
                    Informasi Website
                </a>
                <a href="{{ route('admin.pembayaran.index') }}" @class(['nav-link', 'is-active' => request()->routeIs('admin.pembayaran.*')])>
                    Log Midtrans
                </a>
            </nav>
            <form method="POST" action="{{ route('admin.logout') }}" class="logout-form">
                @csrf
                <button class="nav-link logout-link" type="submit">Keluar (Logout)</button>
            </form>
            <div class="sidebar-foot">Ndalem Cokro System</div>
        </aside>

        <main class="admin-main">
            <header class="topbar">
                <div>
                    <p class="eyebrow">NDALEM COKRO · ADMIN</p>
                    <h1>@yield('page-title', 'Dashboard')</h1>
                </div>
                <div class="admin-greeting">
                    <span class="avatar">{{ strtoupper(substr(auth('admin')->user()->username, 0, 1)) }}</span>
                    <span>Selamat datang, <strong>{{ auth('admin')->user()->username }}</strong></span>
                </div>
            </header>

            <section class="page-content">
                @if (session('success'))
                    <div class="alert alert-success" role="status">{{ session('success') }}</div>
                @endif
                @if ($errors->any())
                    <div class="alert alert-error" role="alert">
                        <strong>Periksa kembali data berikut:</strong>
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                @yield('content')
            </section>
        </main>
    </div>
</body>
</html>
