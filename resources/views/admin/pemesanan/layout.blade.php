<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') — Admin Ndalem Cokro</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #F6F3EA; color: #24342B; }
    </style>
</head>
<body class="min-h-screen flex">
    <!-- Sidebar -->
    <aside class="w-60 bg-[#23332B] text-white flex flex-col shrink-0 min-h-screen">
        <div class="px-6 pt-7 pb-8">
            <h1 class="text-lg font-bold tracking-wide text-white">ADMIN PANEL</h1>
            <p class="text-xs text-[#B59A5B] mt-0.5">Ndalem Cokro System</p>
        </div>

        <nav class="px-3 space-y-1.5 text-sm font-medium flex-1">
            @php
                $navClass = fn (bool $active) => $active
                    ? 'block px-4 py-3 rounded-lg bg-[#B59A5B] text-white font-semibold'
                    : 'block px-4 py-3 rounded-lg text-[#E5E7E3] hover:bg-white/10 transition';
            @endphp

            <a href="{{ \Illuminate\Support\Facades\Route::has('admin.dashboard') ? route('admin.dashboard') : '#' }}"
               class="{{ $navClass(request()->routeIs('admin.dashboard')) }}">
                Dashboard Utama
            </a>

            <a href="{{ \Illuminate\Support\Facades\Route::has('admin.kalender.index') ? route('admin.kalender.index') : '#' }}"
               class="{{ $navClass(request()->routeIs('admin.kalender.*')) }}">
                Kelola Kalender
            </a>

            <a href="{{ route('admin.reservasi.index') }}"
               class="{{ $navClass(request()->routeIs('admin.reservasi.*')) }}">
                Kelola Reservasi
            </a>

            <a href="{{ \Illuminate\Support\Facades\Route::has('admin.kelola-web.index') ? route('admin.kelola-web.index') : '#' }}"
               class="{{ $navClass(request()->routeIs('admin.kelola-web.*')) }}">
                Informasi Website
            </a>

            <a href="{{ route('admin.log-midtrans.index') }}"
               class="{{ $navClass(request()->routeIs('admin.log-midtrans.*')) }}">
                Log Midtrans
            </a>

            <div class="pt-3">
                @if(\Illuminate\Support\Facades\Route::has('admin.logout'))
                    <form action="{{ route('admin.logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full text-left px-4 py-3 rounded-lg text-[#E5E7E3] hover:bg-white/10 transition">
                            Keluar (Logout)
                        </button>
                    </form>
                @else
                    <a href="{{ url('/') }}" class="block px-4 py-3 rounded-lg text-[#E5E7E3] hover:bg-white/10 transition">
                        Keluar (Logout)
                    </a>
                @endif
            </div>
        </nav>
    </aside>

    <!-- Main Area -->
    <div class="flex-1 flex flex-col min-w-0">
        <!-- Top Header -->
        <header class="h-16 bg-white border-b border-[#ECE7DA] px-8 flex items-center justify-between">
            <h2 class="text-lg font-bold text-[#24342B]">@yield('header_title')</h2>
            <p class="text-sm text-[#6B7268]">
                Selamat Datang, <span class="font-medium text-[#24342B]">{{ auth('admin')->user()->username ?? 'Admin Cokro' }}</span>
            </p>
        </header>

        <!-- Page Content -->
        <main class="p-8 space-y-6 flex-1">
            @if(session('success'))
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-900 px-5 py-3.5 rounded-xl text-sm">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-50 border border-red-200 text-red-700 px-5 py-3.5 rounded-xl text-sm">
                    {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-700 px-5 py-3.5 rounded-xl text-sm">
                    {{ $errors->first() }}
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</body>
</html>