<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Panel') · Ndalem Cokro</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="m-0 min-h-screen bg-admin-cream font-sans text-[#2d3b35]">
    <div class="grid min-h-screen lg:grid-cols-[252px_minmax(0,1fr)]">
        <aside class="sticky top-0 flex h-screen flex-col bg-admin-green px-[19px] pb-[18px] pt-[27px] text-white max-lg:static max-lg:h-auto max-lg:p-[15px]">
            <a class="flex flex-col gap-1 px-[11px] pb-[35px] pt-[3px] max-lg:px-1 max-lg:pb-[15px]" href="{{ route('admin.dashboard') }}">
                <span class="text-[15px] font-extrabold tracking-[0.11em]">NDALEM COKRO</span>
                <span class="text-[9px] tracking-[0.13em] text-[#d3bd81]">GUEST HOUSE BANYURADEN</span>
            </a>
            <div class="mx-[11px] mb-[14px] text-[10px] font-bold tracking-[0.15em] text-[#c4cdc8] max-lg:hidden">ADMIN PANEL</div>
            <nav class="grid gap-[7px] max-lg:grid-cols-2 max-lg:gap-1" aria-label="Navigasi admin">
                <a href="{{ route('admin.dashboard') }}" @class(['flex min-h-[42px] items-center rounded-[7px] px-[11px] text-[12px] text-[#f1f3f1] hover:bg-white/10 max-lg:min-h-[38px] max-lg:px-2 max-lg:text-[10px]', 'bg-admin-gold font-bold text-white' => request()->routeIs('admin.dashboard')])>
                    Dashboard Utama
                </a>
                <a href="{{ route('admin.kalender.index') }}" @class(['flex min-h-[42px] items-center rounded-[7px] px-[11px] text-[12px] text-[#f1f3f1] hover:bg-white/10 max-lg:min-h-[38px] max-lg:px-2 max-lg:text-[10px]', 'bg-admin-gold font-bold text-white' => request()->routeIs('admin.kalender.*')])>
                    Kelola Kalender
                </a>
                <a href="{{ route('admin.reservasi.index') }}" @class(['flex min-h-[42px] items-center rounded-[7px] px-[11px] text-[12px] text-[#f1f3f1] hover:bg-white/10 max-lg:min-h-[38px] max-lg:px-2 max-lg:text-[10px]', 'bg-admin-gold font-bold text-white' => request()->routeIs('admin.reservasi.*')])>
                    Kelola Reservasi
                </a>
                <a href="{{ route('admin.informasi.index') }}" @class(['flex min-h-[42px] items-center rounded-[7px] px-[11px] text-[12px] text-[#f1f3f1] hover:bg-white/10 max-lg:min-h-[38px] max-lg:px-2 max-lg:text-[10px]', 'bg-admin-gold font-bold text-white' => request()->routeIs('admin.informasi.*')])>
                    Informasi Website
                </a>
                <a href="{{ route('admin.pembayaran.index') }}" @class(['flex min-h-[42px] items-center rounded-[7px] px-[11px] text-[12px] text-[#f1f3f1] hover:bg-white/10 max-lg:min-h-[38px] max-lg:px-2 max-lg:text-[10px]', 'bg-admin-gold font-bold text-white' => request()->routeIs('admin.pembayaran.*')])>
                    Log Midtrans
                </a>
            </nav>
            <form method="POST" action="{{ route('admin.logout') }}" class="mt-[7px]">
                @csrf
                <button class="flex min-h-[42px] w-full items-center rounded-[7px] px-[11px] text-left text-[12px] text-[#f1f3f1] hover:bg-white/10" type="submit">Keluar (Logout)</button>
            </form>
            <div class="mt-auto px-[11px] pt-4 text-[10px] text-[#aeb9b3] max-lg:hidden">Ndalem Cokro System</div>
        </aside>

        <main class="min-w-0">
            <header class="flex min-h-[79px] items-center justify-between gap-5 border-b border-admin-line bg-white px-[34px] py-[15px] max-lg:px-4">
                <div>
                    <p class="m-0 mb-[7px] text-[9px] font-bold tracking-[0.13em] text-[#87918a]">NDALEM COKRO · ADMIN</p>
                    <h1 class="m-0 mt-[3px] text-[16px] font-bold max-lg:text-[13px]">@yield('page-title', 'Dashboard')</h1>
                </div>
                <div class="flex items-center gap-[10px] whitespace-nowrap text-[11px] text-admin-muted max-lg:text-[9px]">
                    <span class="grid size-[34px] place-items-center rounded-full bg-admin-green text-xs font-bold text-white max-lg:size-7">{{ strtoupper(substr(auth('admin')->user()?->getAttribute('username') ?? 'A', 0, 1)) }}</span>
                    <span>Selamat datang, <strong>{{ auth('admin')->user()?->getAttribute('username') ?? 'Admin' }}</strong></span>
                </div>
            </header>

            <section class="mx-auto grid max-w-[1560px] gap-5 px-[32px] py-[28px] pb-[38px] max-lg:px-5 max-lg:py-6 max-md:px-3 max-md:py-[18px]">
                @if (session('success'))
                    <div class="rounded-lg border border-[#cbe4d0] bg-[#eef8f0] px-[15px] py-[12px] text-[11px] text-[#286d3f]" role="status">{{ session('success') }}</div>
                @endif
                @if ($errors->any())
                    <div class="rounded-lg border border-[#f0d2cf] bg-[#fff4f2] px-[15px] py-[12px] text-[11px] text-[#8f3832]" role="alert">
                        <strong>Periksa kembali data berikut:</strong>
                        <ul class="mt-[7px] pl-[18px]">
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
