<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Panel — Ndalem Cokro')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #F6F3EA; color: #24342B; }
    </style>
    @stack('styles')
</head>
<body class="min-h-screen flex flex-col lg:flex-row">

    @php
        $adminUser = auth('admin')->user();
        $namaAdmin = $adminUser->nama ?? $adminUser->username ?? 'Admin';
        $inisialAdmin = strtoupper(mb_substr($namaAdmin, 0, 1));

        $menus = [
            [
                'label'  => 'Dashboard',
                'route'  => 'admin.dashboard',
                'active' => request()->routeIs('admin.dashboard'),
            ],
            [
                'label'  => 'Kelola Kalender',
                'route'  => 'admin.kalender.index',
                'active' => request()->routeIs('admin.kalender.*'),
            ],
            [
                'label'  => 'Kelola Reservasi',
                'route'  => 'admin.reservasi.index',
                'active' => request()->routeIs('admin.reservasi.*'),
            ],
            [
                'label'  => 'Informasi Website',
                'route'  => 'admin.informasi.index',
                'active' => request()->routeIs('admin.informasi.*'),
            ],
            [
                'label'  => 'Log Midtrans',
                'route'  => 'admin.log-midtrans.index',
                'active' => request()->routeIs('admin.log-midtrans.*'),
            ],
        ];
    @endphp

    <!-- Sidebar Admin -->
    <aside class="w-full lg:w-64 bg-[#23332B] text-white flex flex-col shrink-0 lg:min-h-screen lg:sticky lg:top-0">
        <div class="px-6 py-5 border-b border-white/10 flex items-center justify-between">
            <a href="{{ \Illuminate\Support\Facades\Route::has('admin.dashboard') ? route('admin.dashboard') : url('/admin/reservasi') }}" class="flex flex-col leading-tight">
                <span class="text-lg font-extrabold tracking-tight text-white">Ndalem Cokro</span>
                <span class="text-[10px] font-semibold tracking-widest text-[#B59A5B] uppercase mt-0.5">ADMIN PORTAL</span>
            </a>

            <button type="button" id="admin-menu-toggle"
                    class="lg:hidden px-2.5 py-1.5 rounded-lg border border-white/20 text-xs text-white/90 hover:bg-white/10">
                Menu
            </button>
        </div>

        <nav id="admin-sidebar-nav" class="hidden lg:flex flex-col flex-1 px-4 py-5 space-y-1.5">
            <p class="px-3 pb-2 text-[10px] font-semibold uppercase tracking-widest text-white/40">Menu Utama</p>

            @foreach($menus as $menu)
                @php
                    $href = \Illuminate\Support\Facades\Route::has($menu['route']) ? route($menu['route']) : '#';
                @endphp
                <a href="{{ $href }}"
                   class="flex items-center px-3.5 py-2.5 rounded-xl text-sm font-medium transition
                          {{ $menu['active']
                              ? 'bg-[#B59A5B] text-[#1D2C24] font-semibold shadow-sm'
                              : 'text-white/80 hover:bg-white/10 hover:text-white' }}">
                    {{ $menu['label'] }}
                </a>
            @endforeach

            <div class="pt-4 mt-auto border-t border-white/10 space-y-2">
                <a href="{{ url('/') }}" target="_blank"
                   class="flex items-center px-3.5 py-2 rounded-xl text-xs font-medium text-white/70 hover:bg-white/10 hover:text-white transition">
                    Lihat Website Publik ↗
                </a>

                @if(\Illuminate\Support\Facades\Route::has('admin.logout'))
                    <form action="{{ route('admin.logout') }}" method="POST">
                        @csrf
                        <button type="submit"
                                class="w-full text-left px-3.5 py-2.5 rounded-xl text-sm font-medium text-red-200 hover:bg-red-500/20 hover:text-white transition">
                            Keluar
                        </button>
                    </form>
                @endif
            </div>
        </nav>
    </aside>

    <!-- Main Area -->
    <div class="flex-1 flex flex-col min-w-0">
        <!-- Topbar -->
        <header class="bg-white border-b border-[#ECE7DA] px-6 h-16 flex items-center justify-between gap-4 sticky top-0 z-10">
            <h1 class="text-base sm:text-lg font-bold text-[#24342B] truncate">
                @yield('header_title', 'Dashboard Admin')
            </h1>

            <div class="flex items-center gap-3 shrink-0">
                <div class="text-right hidden sm:block">
                    <p class="text-xs font-semibold text-[#24342B]">{{ $namaAdmin }}</p>
                    <p class="text-[11px] text-[#6B7268]">Pengelola</p>
                </div>
                <div class="w-9 h-9 rounded-full bg-[#26382E] text-[#F6F3EA] flex items-center justify-center text-sm font-bold">
                    {{ $inisialAdmin }}
                </div>
            </div>
        </header>

        <!-- Content Wrapper -->
        <main class="flex-1 p-6 max-w-7xl w-full mx-auto space-y-6">
            @if(session('success'))
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl text-sm">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm">
                    {{ session('error') }}
                </div>
            @endif

            @if(session('info'))
                <div class="bg-amber-50 border border-amber-200 text-amber-900 px-4 py-3 rounded-xl text-sm">
                    {{ session('info') }}
                </div>
            @endif

            @if($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm">
                    <p class="font-semibold mb-1">Periksa kembali data yang dimasukkan:</p>
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <script>
        const toggleBtn = document.getElementById('admin-menu-toggle');
        const sidebarNav = document.getElementById('admin-sidebar-nav');
        if (toggleBtn && sidebarNav) {
            toggleBtn.addEventListener('click', () => {
                sidebarNav.classList.toggle('hidden');
                sidebarNav.classList.toggle('flex');
            });
        }
    </script>
    @stack('scripts')
</body>
</html>