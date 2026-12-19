<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Ndalem Cokro — Guest House Banyuraden')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #F6F3EA; color: #24342B; }
        .font-serif-display { font-family: 'Playfair Display', Georgia, serif; }
    </style>
    @stack('styles')
</head>
<body class="min-h-screen flex flex-col">

    @unless(View::hasSection('hide_navbar'))
        <header class="bg-white/95 backdrop-blur border-b border-[#ECE7DA] sticky top-0 z-30">
            <div class="max-w-6xl mx-auto px-6 h-18 py-3.5 flex items-center justify-between gap-4">
                {{-- Brand Kiri --}}
                <a href="{{ url('/') }}" class="flex flex-col leading-tight shrink-0">
                    <span class="font-serif-display text-xl font-bold tracking-tight text-[#24342B]">Ndalem Cokro</span>
                    <span class="text-[9px] font-semibold tracking-[0.18em] text-[#B59A5B] uppercase">GUEST HOUSE BANYURADEN</span>
                </a>

                {{-- Menu Tengah (5 Menu Baru) --}}
                @unless(View::hasSection('minimal_navbar'))
                    <nav class="hidden lg:flex items-center gap-7 text-xs font-medium text-[#4B5851]">
                        <a href="{{ \Illuminate\Support\Facades\Route::has('home') ? route('home') : url('/') }}"
                           class="{{ request()->routeIs('home') ? 'font-bold text-[#B59A5B]' : 'hover:text-[#24342B]' }} transition">
                            Beranda
                        </a>
                        <a href="{{ \Illuminate\Support\Facades\Route::has('public.tentang') ? route('public.tentang') : url('/tentang-kami') }}"
                           class="{{ request()->routeIs('public.tentang') ? 'font-bold text-[#B59A5B]' : 'hover:text-[#24342B]' }} transition">
                            Tentang Kami
                        </a>
                        <a href="{{ \Illuminate\Support\Facades\Route::has('public.rumah') ? route('public.rumah') : url('/rumah-fasilitas') }}"
                           class="{{ request()->routeIs('public.rumah') ? 'font-bold text-[#B59A5B]' : 'hover:text-[#24342B]' }} transition">
                            Rumah &amp; Fasilitas
                        </a>
                        <a href="{{ \Illuminate\Support\Facades\Route::has('public.faq') ? route('public.faq') : url('/faq') }}"
                           class="{{ request()->routeIs('public.faq') ? 'font-bold text-[#B59A5B]' : 'hover:text-[#24342B]' }} transition">
                            FAQ
                        </a>
                        <a href="{{ \Illuminate\Support\Facades\Route::has('public.kontak') ? route('public.kontak') : url('/kontak') }}"
                           class="{{ request()->routeIs('public.kontak') ? 'font-bold text-[#B59A5B]' : 'hover:text-[#24342B]' }} transition">
                            Kontak
                        </a>
                    </nav>
                @endunless

                {{-- Aksi Kanan --}}
                @if(View::hasSection('navbar_right'))
                    <div>@yield('navbar_right')</div>
                @elseif(!View::hasSection('minimal_navbar'))
                    <div class="flex items-center gap-2.5 shrink-0">
                        @if(auth('penyewa')->check())
                            <span class="hidden xl:inline text-xs font-medium text-[#6B7268] max-w-[130px] truncate">
                                {{ auth('penyewa')->user()->nama }}
                            </span>
                            @if(\Illuminate\Support\Facades\Route::has('penyewa.logout'))
                                <form action="{{ route('penyewa.logout') }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit"
                                            class="px-3.5 py-2 rounded-lg border border-[#D9D2C0] hover:bg-[#F5F1E6] text-xs font-medium text-[#24342B] transition"
                                            title="Keluar ({{ auth('penyewa')->user()->nama }})">
                                        Keluar
                                    </button>
                                </form>
                            @endif
                        @else
                            <a href="{{ \Illuminate\Support\Facades\Route::has('penyewa.login') ? route('penyewa.login') : '#' }}"
                               class="px-4 py-2 rounded-lg border border-[#24342B] hover:bg-[#F5F1E6] text-xs font-medium text-[#24342B] transition">
                                Login
                            </a>
                        @endif

                        <a href="{{ \Illuminate\Support\Facades\Route::has('reservasi.index') ? route('reservasi.index') : url('/reservasi') }}"
                           class="px-4 sm:px-5 py-2 rounded-lg bg-[#26382E] hover:bg-[#1D2C24] text-white text-xs font-semibold transition">
                            Pesan Sekarang
                        </a>

                        {{-- Tombol Menu Mobile --}}
                        <button type="button" id="public-mobile-toggle"
                                class="lg:hidden p-2 rounded-lg border border-[#D9D2C0] text-[#24342B] hover:bg-[#F5F1E6]"
                                aria-label="Buka menu navigasi">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                            </svg>
                        </button>
                    </div>
                @endif
            </div>

            {{-- Dropdown Menu Mobile --}}
            @unless(View::hasSection('minimal_navbar'))
                <div id="public-mobile-menu" class="hidden lg:hidden border-t border-[#ECE7DA] bg-white px-6 py-4 space-y-2.5 text-sm">
                    <a href="{{ \Illuminate\Support\Facades\Route::has('home') ? route('home') : url('/') }}" class="block py-1 {{ request()->routeIs('home') ? 'font-bold text-[#B59A5B]' : 'text-[#24342B]' }}">Beranda</a>
                    <a href="{{ \Illuminate\Support\Facades\Route::has('public.tentang') ? route('public.tentang') : url('/tentang-kami') }}" class="block py-1 {{ request()->routeIs('public.tentang') ? 'font-bold text-[#B59A5B]' : 'text-[#24342B]' }}">Tentang Kami</a>
                    <a href="{{ \Illuminate\Support\Facades\Route::has('public.rumah') ? route('public.rumah') : url('/rumah-fasilitas') }}" class="block py-1 {{ request()->routeIs('public.rumah') ? 'font-bold text-[#B59A5B]' : 'text-[#24342B]' }}">Rumah &amp; Fasilitas</a>
                    <a href="{{ \Illuminate\Support\Facades\Route::has('public.faq') ? route('public.faq') : url('/faq') }}" class="block py-1 {{ request()->routeIs('public.faq') ? 'font-bold text-[#B59A5B]' : 'text-[#24342B]' }}">FAQ</a>
                    <a href="{{ \Illuminate\Support\Facades\Route::has('public.kontak') ? route('public.kontak') : url('/kontak') }}" class="block py-1 {{ request()->routeIs('public.kontak') ? 'font-bold text-[#B59A5B]' : 'text-[#24342B]' }}">Kontak</a>
                </div>
            @endunless
        </header>
    @endunless

    <main class="flex-1 flex flex-col">
        @yield('content')
    </main>

    @unless(View::hasSection('hide_footer'))
        @php
            // === UBAH DATA KONTAK STATIS DI SINI ===
            $footerWaNumber  = '6281933625044'; // Format internasional tanpa + atau 0 di depan
            $footerWaDisplay = '+62 819-3362-5044';
            $footerEmail     = 'ndalemcokro.jogja@gmail.com';
            $footerAddress   = 'Ndalem Cokro Guesthouse, Cokrowijayan, Banyuraden, Kec. Gamping, Kabupaten Sleman, Daerah Istimewa Yogyakarta 55293';
            $footerMapsUrl   = 'https://www.google.com/maps/search/?api=1&query=' . urlencode($footerAddress);
            $footerWaUrl     = 'https://wa.me/' . $footerWaNumber . '?text=' . rawurlencode('Halo Ndalem Cokro, saya ingin bertanya mengenai ketersediaan dan reservasi guest house.');
            $footerMailUrl   = 'mailto:' . $footerEmail . '?subject=' . rawurlencode('Pertanyaan Reservasi Guest House Ndalem Cokro');
        @endphp

        <footer class="bg-[#153126] text-white mt-auto">
            <div class="max-w-6xl mx-auto px-6 pt-14 pb-10">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-10 pb-12 border-b border-white/15">
                    {{-- Kolom 1: Tautan Cepat --}}
                    <div class="lg:col-span-2">
                        <h3 class="font-serif-display text-lg font-semibold text-[#D6A844] mb-5">Tautan Cepat</h3>
                        <ul class="space-y-3 text-sm text-white/85">
                            <li>
                                <a href="{{ \Illuminate\Support\Facades\Route::has('home') ? route('home') : url('/') }}" class="hover:text-[#D6A844] transition">Beranda</a>
                            </li>
                            <li>
                                <a href="{{ \Illuminate\Support\Facades\Route::has('public.tentang') ? route('public.tentang') : url('/tentang-kami') }}" class="hover:text-[#D6A844] transition">Tentang Kami</a>
                            </li>
                            <li>
                                <a href="{{ \Illuminate\Support\Facades\Route::has('public.rumah') ? route('public.rumah') : url('/rumah-fasilitas') }}" class="hover:text-[#D6A844] transition">Rumah &amp; Fasilitas</a>
                            </li>
                            <li>
                                <a href="{{ \Illuminate\Support\Facades\Route::has('public.kontak') ? route('public.kontak') : url('/kontak') }}" class="hover:text-[#D6A844] transition">Kontak</a>
                            </li>
                        </ul>
                    </div>

                    {{-- Kolom 2: Informasi Lainnya --}}
                    <div class="lg:col-span-3">
                        <h3 class="font-serif-display text-lg font-semibold text-[#D6A844] mb-5">Informasi Lainnya</h3>
                        <ul class="space-y-3 text-sm text-white/85">
                            <li>
                                <a href="{{ \Illuminate\Support\Facades\Route::has('reservasi.index') ? route('reservasi.index') : url('/reservasi') }}" class="hover:text-[#D6A844] transition">Cek Ketersediaan</a>
                            </li>
                            <li>
                                <a href="{{ \Illuminate\Support\Facades\Route::has('public.faq') ? route('public.faq') : url('/faq') }}" class="hover:text-[#D6A844] transition">FAQ &amp; Cara Pesan</a>
                            </li>
                            <li>
                                <a href="{{ \Illuminate\Support\Facades\Route::has('penyewa.login') ? route('penyewa.login') : url('/login') }}" class="hover:text-[#D6A844] transition">Login Akun Tamu</a>
                            </li>
                            <li>
                                <a href="{{ $footerMapsUrl }}" target="_blank" rel="noopener noreferrer" class="hover:text-[#D6A844] transition">Peta Lokasi Google Maps</a>
                            </li>
                        </ul>
                    </div>

                    {{-- Kolom 3: Info Kontak (Semua Item Clickable) --}}
                    <div class="lg:col-span-3">
                        <h3 class="font-serif-display text-lg font-semibold text-[#D6A844] mb-5">Info Kontak</h3>
                        <ul class="space-y-4 text-sm text-white/85">
                            <li>
                                <a href="{{ $footerMapsUrl }}" target="_blank" rel="noopener noreferrer"
                                   class="flex items-start gap-3 hover:text-[#D6A844] transition group">
                                    <svg class="w-4 h-4 text-[#D6A844] shrink-0 mt-1" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5A2.5 2.5 0 1 1 12 6.5a2.5 2.5 0 0 1 0 5z"/>
                                    </svg>
                                    <span class="leading-relaxed group-hover:underline">Cokrowijayan, Banyuraden, Gamping, Sleman, DI Yogyakarta</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ $footerWaUrl }}" target="_blank" rel="noopener noreferrer"
                                   class="flex items-center gap-3 hover:text-[#D6A844] transition group">
                                    <svg class="w-4 h-4 text-[#D6A844] shrink-0" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M6.62 10.79a15.05 15.05 0 0 0 6.59 6.59l2.2-2.2a1 1 0 0 1 1.01-.24c1.12.37 2.33.57 3.58.57a1 1 0 0 1 1 1V20a1 1 0 0 1-1 1C10.61 21 3 13.39 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.25.2 2.46.57 3.58a1 1 0 0 1-.25 1.01l-2.2 2.2z"/>
                                    </svg>
                                    <span class="group-hover:underline">{{ $footerWaDisplay }}</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ $footerMailUrl }}"
                                   class="flex items-center gap-3 hover:text-[#D6A844] transition group">
                                    <svg class="w-4 h-4 text-[#D6A844] shrink-0" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M20 4H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2zm0 4-8 5-8-5V6l8 5 8-5v2z"/>
                                    </svg>
                                    <span class="group-hover:underline break-all">{{ $footerEmail }}</span>
                                </a>
                            </li>
                        </ul>
                    </div>

                    {{-- Kolom 4: Buat Reservasi --}}
                    <div class="lg:col-span-4">
                        <h3 class="font-serif-display text-lg font-semibold text-[#D6A844] mb-5">Buat Reservasi</h3>
                        <p class="text-sm text-white/80 leading-relaxed mb-6">
                            Tim pengelola Ndalem Cokro siap membantu pertanyaan ketersediaan unit, fasilitas, maupun konfirmasi reservasi Anda.
                        </p>
                        <a href="{{ $footerWaUrl }}" target="_blank" rel="noopener noreferrer"
                           class="inline-flex items-center justify-center gap-2.5 w-full sm:w-auto px-7 py-3.5 bg-[#D6A844] hover:bg-[#C29534] text-white text-sm font-semibold rounded-md shadow-sm transition">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M6.62 10.79a15.05 15.05 0 0 0 6.59 6.59l2.2-2.2a1 1 0 0 1 1.01-.24c1.12.37 2.33.57 3.58.57a1 1 0 0 1 1 1V20a1 1 0 0 1-1 1C10.61 21 3 13.39 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.25.2 2.46.57 3.58a1 1 0 0 1-.25 1.01l-2.2 2.2z"/>
                            </svg>
                            {{ $footerWaDisplay }}
                        </a>
                    </div>
                </div>

                {{-- Bottom Bar Copyright --}}
                <div class="pt-7 flex flex-col md:flex-row items-center justify-between gap-4 text-xs text-white/75">
                    <div class="flex items-center gap-3">
                        <span class="inline-flex items-center justify-center w-8 h-8 rounded border border-[#D6A844]/60 font-serif-display font-bold text-[#D6A844] text-sm">
                            NC
                        </span>
                        <span class="font-serif-display text-base tracking-wide text-white">NDALEM COKRO</span>
                    </div>

                    <p class="text-white/70 text-center">Guest House Banyuraden — Sistem Informasi Reservasi Online</p>

                    <p class="text-white/75">Copyright &copy; {{ date('Y') }} Ndalem Cokro. All rights reserved.</p>
                </div>
            </div>
        </footer>
    @endunless

    <script>
        const publicMobileToggle = document.getElementById('public-mobile-toggle');
        const publicMobileMenu = document.getElementById('public-mobile-menu');
        if (publicMobileToggle && publicMobileMenu) {
            publicMobileToggle.addEventListener('click', () => {
                publicMobileMenu.classList.toggle('hidden');
            });
        }
    </script>
    @stack('scripts')
</body>
</html>