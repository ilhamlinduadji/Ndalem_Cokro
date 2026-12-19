<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Reset Password · Ndalem Cokro</title>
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

        <h1 class="mb-1 text-center text-[15px] font-bold text-[#24342B]">Buat Kata Sandi Baru</h1>
        <p class="mb-5 text-center text-[11px] leading-relaxed text-[#6B7268]">
            Akun <strong class="text-[#24342B]">{{ $username }}</strong> terverifikasi.
            Buat kata sandi baru yang kuat.
        </p>

        {{-- Syarat password --}}
        <div class="mb-5 rounded-lg border border-[#ECE7DA] bg-[#F6F3EA] px-4 py-3 text-xs text-[#6B7268]">
            <p class="mb-1.5 font-bold text-[#24342B]">Syarat kata sandi:</p>
            <ul class="list-disc space-y-0.5 pl-4">
                <li>Minimal 8 karakter</li>
                <li>Huruf kapital (A–Z)</li>
                <li>Huruf kecil (a–z)</li>
                <li>Angka (0–9)</li>
                <li>Simbol (!, @, #, $, dll.)</li>
            </ul>
        </div>

        @if ($errors->any())
            <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700" role="alert">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('admin.password.update') }}" class="flex flex-col gap-3">
            @csrf

            <div class="flex flex-col gap-1.5">
                <label for="password" class="text-xs font-semibold text-[#24342B]">Kata Sandi Baru</label>
                <input
                    id="password" name="password" type="password"
                    required autofocus autocomplete="new-password"
                    placeholder="Kata sandi baru"
                    class="h-10 w-full rounded-lg border border-[#E0DAC8] bg-white px-3 text-sm text-[#24342B] outline-none transition focus:border-[#B59A5B] focus:ring-2 focus:ring-[#B59A5B]/20 {{ $errors->has('password') ? 'border-red-400' : '' }}"
                >
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="password_confirmation" class="text-xs font-semibold text-[#24342B]">Konfirmasi Kata Sandi</label>
                <input
                    id="password_confirmation" name="password_confirmation" type="password"
                    required autocomplete="new-password"
                    placeholder="Ulangi kata sandi baru"
                    class="h-10 w-full rounded-lg border border-[#E0DAC8] bg-white px-3 text-sm text-[#24342B] outline-none transition focus:border-[#B59A5B] focus:ring-2 focus:ring-[#B59A5B]/20"
                >
            </div>

            <button type="submit"
                class="mt-2 h-11 w-full rounded-lg bg-[#26382E] text-sm font-bold text-white transition hover:bg-[#1D2C24]">
                Simpan Kata Sandi Baru
            </button>
        </form>

        <div class="mt-5 text-center">
            <a href="{{ route('admin.login') }}" class="text-xs text-[#6B7268] underline-offset-2 hover:underline">
                ← Kembali ke halaman login
            </a>
        </div>

    </main>

</body>
</html>
