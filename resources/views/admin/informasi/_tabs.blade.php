<div class="flex flex-wrap items-center justify-between gap-4 border-b border-[#ECE7DA] pb-4">
    <div>
        <h1 class="text-2xl font-bold text-[#24342B]">Kelola Informasi Website</h1>
        <p class="text-sm text-[#6B7268] mt-0.5">
            Atur konten publik Beranda, profil Tentang Kami, unit rumah, fasilitas, dan galeri foto.
        </p>
    </div>

    <nav class="flex flex-wrap items-center gap-2 rounded-xl bg-white p-1.5 border border-[#ECE7DA]">
        <a href="{{ route('admin.informasi.index') }}"
           class="px-4 py-2 rounded-lg text-xs font-semibold transition {{ request()->routeIs('admin.informasi.index') ? 'bg-[#26382E] text-white' : 'text-[#6B7268] hover:text-[#24342B] hover:bg-[#F6F3EA]' }}">
            Beranda &amp; Lokasi
        </a>
        <a href="{{ route('admin.informasi.tentang') }}"
           class="px-4 py-2 rounded-lg text-xs font-semibold transition {{ request()->routeIs('admin.informasi.tentang*') ? 'bg-[#26382E] text-white' : 'text-[#6B7268] hover:text-[#24342B] hover:bg-[#F6F3EA]' }}">
            Tentang Kami
        </a>
        <a href="{{ route('admin.informasi.rumah.index') }}"
           class="px-4 py-2 rounded-lg text-xs font-semibold transition {{ request()->routeIs('admin.informasi.rumah.*') ? 'bg-[#26382E] text-white' : 'text-[#6B7268] hover:text-[#24342B] hover:bg-[#F6F3EA]' }}">
            Rumah &amp; Fasilitas
        </a>
    </nav>
</div>