<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login Admin · Ndalem Cokro</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="grid min-h-screen place-items-center bg-[#F6F3EA] p-6">

    <main class="w-full max-w-md rounded-2xl border border-[#ECE7DA] bg-white px-14 pb-10 pt-12 shadow-xl max-md:px-6 max-md:py-8">

        {{-- Brand --}}
        <a href="{{ route('admin.login') }}" class="mb-7 flex flex-col items-center gap-1">
            <span class="text-[42px] font-extrabold tracking-tight text-[#26382E] leading-none">Ndalem Cokro</span>
            <small class="text-[12px] font-extrabold tracking-[0.18em] text-[#B59A5B] uppercase">Admin Portal</small>
        </a>

        <h1 class="mb-1 text-center text-[15px] font-bold text-[#24342B]">Masuk ke Dashboard</h1>
        <p class="mb-6 text-center text-[11px] leading-relaxed text-[#6B7268]">Akses hanya untuk administrator Ndalem Cokro.</p>

        @if (session('success'))
            <div class="mb-4 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800" role="status">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700" role="alert">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('admin.login.submit') }}" class="flex flex-col gap-3">
            @csrf

            <div class="flex flex-col gap-1.5">
                <label for="username" class="text-xs font-semibold text-[#24342B]">Username</label>
                <input
                    id="username" name="username" type="text"
                    value="{{ old('username') }}"
                    autocomplete="username" required autofocus
                    minlength="5" maxlength="20"
                    placeholder="Masukkan username Anda"
                    class="h-10 w-full rounded-lg border border-[#E0DAC8] bg-white px-3 text-sm text-[#24342B] outline-none transition focus:border-[#B59A5B] focus:ring-2 focus:ring-[#B59A5B]/20 {{ $errors->has('username') ? 'border-red-400' : '' }}"
                >
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="password" class="text-xs font-semibold text-[#24342B]">Kata Sandi</label>
                <input
                    id="password" name="password" type="password"
                    autocomplete="current-password" required
                    placeholder="Masukkan kata sandi"
                    class="h-10 w-full rounded-lg border border-[#E0DAC8] bg-white px-3 text-sm text-[#24342B] outline-none transition focus:border-[#B59A5B] focus:ring-2 focus:ring-[#B59A5B]/20"
                >
            </div>

            <button type="submit"
                class="mt-2 h-11 w-full rounded-lg bg-[#26382E] text-sm font-bold text-white transition hover:bg-[#1D2C24]">
                Masuk
            </button>
        </form>

        <div class="mt-5 text-center">
            <a href="{{ route('admin.password.request') }}"
                class="text-xs text-[#B59A5B] underline-offset-2 hover:underline">
                Lupa kata sandi?
            </a>
        </div>

    </main>

</body>
</html>
