<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Ndalem Cokro — Guest House Banyuraden')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #F6F3EA; color: #24342B; }
    </style>
    @stack('styles')
</head>
<body class="min-h-screen flex flex-col">

    @unless(View::hasSection('hide_navbar'))
        <header class="bg-white border-b border-[#ECE7DA]">
            <div class="max-w-6xl mx-auto px-6 h-16 flex items-center justify-between gap-4">
                {{-- Brand Kiri --}}
                <a href="{{ url('/') }}" class="flex flex-col leading-tight shrink-0">
                    <span class="text-lg font-bold tracking-tight text-[#24342B]">Ndalem Cokro</span>
                    @unless(View::hasSection('minimal_navbar'))
                        <span class="text-[9px] font-semibold tracking-wider text-[#9A9E96] uppercase">GUEST HOUSE BANYURADEN</span>
                    @endunless
                </a>

                {{-- Menu Tengah (Hanya muncul di mode Homepage / bukan minimal_navbar) --}}
                @unless(View::hasSection('minimal_navbar'))
                    <nav class="hidden lg:flex items-center gap-6 text-xs font-medium text-[#4B5851]">
                        <a href="{{ url('/') }}" class="{{ request()->is('/') ? 'font-bold text-[#24342B]' : 'hover:text-[#24342B]' }} transition">Beranda</a>
                        <a href="{{ url('/#tentang') }}" class="hover:text-[#24342B] transition">Tentang Kami</a>
                        <a href="{{ url('/#fasilitas') }}" class="hover:text-[#24342B] transition">Kamar &amp; Fasilitas</a>
                        <a href="{{ \Illuminate\Support\Facades\Route::has('reservasi.index') ? route('reservasi.index') : url('/#katalog') }}" class="hover:text-[#24342B] transition">Kalender Ketersediaan</a>
                        <a href="{{ url('/#kontak') }}" class="hover:text-[#24342B] transition">Kontak</a>
                    </nav>
                @endunless

                {{-- Aksi Kanan --}}
                @if(View::hasSection('navbar_right'))
                    <div>@yield('navbar_right')</div>
                @elseif(!View::hasSection('minimal_navbar'))
                    <div class="flex items-center gap-2.5 shrink-0">
                        @if(auth('penyewa')->check())
                            @if(\Illuminate\Support\Facades\Route::has('penyewa.logout'))
                                <form action="{{ route('penyewa.logout') }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="px-3.5 py-2 rounded-lg border border-[#D9D2C0] hover:bg-[#F5F1E6] text-xs font-medium text-[#24342B] transition" title="Keluar ({{ auth('penyewa')->user()->nama }})">
                                        Keluar
                                    </button>
                                </form>
                            @endif
                        @else
                            <a href="{{ \Illuminate\Support\Facades\Route::has('penyewa.login') ? route('penyewa.login') : '#' }}"
                               class="px-5 py-2 rounded-lg border border-[#24342B] hover:bg-[#F5F1E6] text-xs font-medium text-[#24342B] transition">
                                Login
                            </a>
                        @endif

                        <a href="{{ \Illuminate\Support\Facades\Route::has('reservasi.index') ? route('reservasi.index') : url('/#katalog') }}"
                           class="px-5 py-2 rounded-lg bg-[#26382E] hover:bg-[#1D2C24] text-white text-xs font-medium transition">
                            Pesan Kamar
                        </a>
                    </div>
                @endif
            </div>
        </header>
    @endunless

    <main class="flex-1 flex flex-col">
        @yield('content')
    </main>

    @unless(View::hasSection('hide_footer'))
        <footer class="bg-white border-t border-[#ECE7DA] mt-auto">
            <div class="max-w-6xl mx-auto px-6 py-5 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-[#6B7268]">
                <span>&copy; {{ date('Y') }} Ndalem Cokro — Guest House Banyuraden, Gamping, Sleman.</span>
                <span>Sistem Informasi Reservasi Online</span>
            </div>
        </footer>
    @endunless

    @stack('scripts')
</body>
</html>