@extends('layouts.admin')

@section('title', 'Informasi Website')
@section('page-title', 'Informasi Website')

@section('content')
    <div>
        <h2 class="mb-1.75 text-[22px] font-bold">Kelola informasi website</h2>
        <p class="text-[12px] leading-normal text-admin-muted">Pratinjau profil penginapan, konten beranda, foto, dan katalog unit beserta harga.</p>
    </div>

    <div class="grid gap-4.5 lg:grid-cols-[1fr_270px]">
        <section class="rounded-xl border border-[#2d3b35]/4 bg-white p-5.5">
            <div class="mb-4.25"><p class="mb-1.25 text-[9px] font-bold tracking-[0.13em] text-[#87918a]">KONTEN BERANDA</p><h2 class="text-[16px]">Profil & konten beranda</h2></div>
            <div class="grid gap-2.25">
                <label class="text-[10px] font-bold text-[#49564f]" for="website-name">Nama penginapan</label>
                <input class="min-h-9.75 rounded-[7px] border border-transparent bg-admin-cream px-2.75 text-[11px]" id="website-name" type="text" value="Ndalem Cokro" readonly>
                <label class="text-[10px] font-bold text-[#49564f]" for="website-headline">Judul utama</label>
                <textarea class="min-h-20 rounded-[7px] border border-transparent bg-admin-cream px-2.75 py-2.25 text-[11px]" id="website-headline" rows="2" readonly>{{ $headline }}</textarea>
                <label class="text-[10px] font-bold text-[#49564f]" for="website-description">Deskripsi singkat</label>
                <textarea class="min-h-20 rounded-[7px] border border-transparent bg-admin-cream px-2.75 py-2.25 text-[11px]" id="website-description" rows="3" readonly>{{ $description }}</textarea>
                <div class="grid gap-3.5 sm:grid-cols-2">
                    <div class="grid gap-2.25"><label class="text-[10px] font-bold text-[#49564f]" for="website-location">Lokasi</label><input class="min-h-9.75 rounded-[7px] border border-transparent bg-admin-cream px-2.75 text-[11px]" id="website-location" type="text" value="{{ $location }}" readonly></div>
                    <div class="grid gap-2.25"><label class="text-[10px] font-bold text-[#49564f]" for="website-whatsapp">WhatsApp bisnis</label><input class="min-h-9.75 rounded-[7px] border border-transparent bg-admin-cream px-2.75 text-[11px]" id="website-whatsapp" type="text" value="Belum diatur" readonly></div>
                </div>
                <p class="text-[9px] leading-normal text-[#838d86]">Data ditampilkan dari informasi yang sudah tersedia. Form simpan dan publikasi belum diaktifkan.</p>
            </div>
        </section>

        <section class="rounded-xl border border-[#2d3b35]/4 bg-white p-5.5">
            <div class="mb-4.25"><p class="mb-1.25 text-[9px] font-bold tracking-[0.13em] text-[#87918a]">GAMBAR BERANDA</p><h2 class="text-[16px]">Foto beranda</h2></div>
            @if ($coverImageUrl)
                <img class="aspect-[1.75/1] w-full rounded-[9px] object-cover" src="{{ $coverImageUrl }}" alt="Foto beranda Ndalem Cokro">
            @else
                <div class="grid aspect-[1.75/1] w-full place-items-center rounded-[9px] border border-[#e8e8e1] bg-linear-to-br from-[#eef0e7] via-[#d8ddce] to-[#d2d7ca] text-[11px] leading-normal text-[#737d76]"><span>Foto beranda belum tersedia</span></div>
            @endif
            <div class="my-3"><strong class="text-[10px]">Foto saat ini</strong><p class="mt-1.75 text-[10px] leading-normal text-admin-muted">Gunakan foto lanskap dengan tampilan depan penginapan yang jelas.</p></div>
            <button class="min-h-9.5 w-full rounded-[7px] border border-[#dfe4df] text-[10px] font-bold opacity-60" type="button" disabled>Ganti foto</button>
        </section>
    </div>

    <section class="rounded-xl border border-[#2d3b35]/4 bg-white p-5.5">
        <div class="mb-4.25"><p class="mb-1.25 text-[9px] font-bold tracking-[0.13em] text-[#87918a]">KATALOG PENGINAPAN</p><h2 class="text-[16px]">Unit & harga per malam</h2></div>
        @if ($houses->isEmpty())
            <p class="text-[11px] text-admin-muted">Belum ada unit aktif untuk ditampilkan.</p>
        @else
            <div class="grid gap-3.75 sm:grid-cols-2 xl:grid-cols-3">
                @foreach ($houses as $house)
                    <article class="flex items-center justify-between gap-3"><div class="grid gap-2"><span class="text-[10px]">{{ $house->nama_rumah }}</span><strong class="text-[13px]">Rp {{ number_format($house->harga_per_malam, 0, ',', '.') }}</strong></div><button class="min-h-7.75 rounded-[7px] border border-[#dfe4df] px-2.75 text-[9px] font-bold opacity-60" type="button" disabled>Ubah</button></article>
                @endforeach
            </div>
        @endif
    </section>

    <div class="flex justify-end gap-2.5">
        <button class="min-h-9.5 rounded-[7px] border border-[#dfe4df] px-3.75 text-[10px] font-bold opacity-60" type="button" disabled>Simpan draf</button>
        <button class="min-h-9.5 rounded-[7px] bg-admin-green px-3.75 text-[10px] font-bold text-white opacity-60" type="button" disabled>Publikasikan</button>
    </div>
@endsection
