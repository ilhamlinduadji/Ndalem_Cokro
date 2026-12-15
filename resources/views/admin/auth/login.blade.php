<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login Admin · Ndalem Cokro</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="grid min-h-screen place-items-center bg-admin-cream p-6">
    <main class="w-full max-w-md rounded border border-[#dadbd4] bg-white px-14.5 pb-10.5 pt-13.5 shadow-2xl max-md:px-6.25 max-md:pb-8 max-md:pt-10">
        <a class="mb-7.25 flex flex-col items-center gap-1" href="{{ route('admin.login') }}">
            <span class="text-[46px] font-extrabold tracking-tight text-admin-green max-md:text-[32px]">Ndalem Cokro</span>
            <small class="text-[13px] font-extrabold tracking-wider text-admin-gold">GUEST HOUSE BANYURADEN</small>
        </a>
        <h1 class="m-0 mb-1.75 text-center text-base">Login Admin</h1>
        <p class="mb-5.75 text-center text-[10px] leading-normal text-admin-muted">Masuk untuk mengelola reservasi dan ketersediaan rumah.</p>

        @if ($errors->any())
            <div class="mb-4 rounded-lg border border-[#f0d2cf] bg-[#fff4f2] px-3.75 py-3 text-[11px] text-[#8f3832]" role="alert">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('admin.login.store') }}" class="grid gap-2.75">
            @csrf
            <label class="mt-1.25 text-[10px] font-bold text-[#49564f]" for="identifier">Username atau email</label>
            <input class="min-h-9.75 w-full rounded-md border border-[#e1e5df] px-2.75 py-2.25 text-[11px] text-[#2d3b35] outline-none focus:border-admin-gold focus:ring-3 focus:ring-admin-gold/20" id="identifier" name="identifier" type="text" value="{{ old('identifier') }}" autocomplete="username" required autofocus>
            <label class="mt-1.25 text-[10px] font-bold text-[#49564f]" for="password">Kata sandi</label>
            <input class="min-h-9.75 w-full rounded-md border border-[#e1e5df] px-2.75 py-2.25 text-[11px] text-[#2d3b35] outline-none focus:border-admin-gold focus:ring-3 focus:ring-admin-gold/20" id="password" name="password" type="password" autocomplete="current-password" required>
            <button type="submit" class="mt-2 min-h-11.5 w-full rounded-md bg-admin-green text-xs font-bold text-white hover:bg-admin-green-dark">Masuk ke Dashboard</button>
        </form>
        <p class="mt-5 text-center text-[10px] leading-normal text-admin-muted">Akses hanya untuk administrator Ndalem Cokro.</p>
    </main>
</body>
</html>
