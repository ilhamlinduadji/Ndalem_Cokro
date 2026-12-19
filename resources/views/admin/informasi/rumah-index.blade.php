@extends('layouts.admin')

@section('title', 'Rumah & Fasilitas — Informasi Website')
@section('header_title', 'Informasi Website')

@section('content')
    @include('admin.informasi._tabs')

    <section class="rounded-2xl border border-[#ECE7DA] bg-white p-6">
        <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-wider text-[#B59A5B]">Katalog Penginapan</p>
                <h2 class="text-base font-bold text-[#24342B]">Daftar Unit Rumah ({{ $houses->count() }})</h2>
            </div>

            <a href="{{ route('admin.informasi.rumah.create') }}"
               class="inline-flex items-center gap-2 px-4 py-2.5 rounded-lg bg-[#26382E] hover:bg-[#1D2C24] text-xs font-semibold text-white transition">
                + Tambah Unit Rumah
            </a>
        </div>

        @if ($houses->isEmpty())
            <div class="py-12 text-center text-sm text-[#6B7268]">
                Belum ada unit rumah yang terdaftar. Klik <strong>+ Tambah Unit Rumah</strong> untuk mulai menambahkan.
            </div>
        @else
            <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-3">
                @foreach ($houses as $house)
                    <article class="flex flex-col rounded-xl border border-[#ECE7DA] overflow-hidden bg-white hover:shadow-sm transition">
                        <div class="relative aspect-[16/10] bg-[#F6F3EA]">
                            @if ($house->cover_url)
                                <img src="{{ $house->cover_url }}" alt="{{ $house->nama_rumah }}"
                                     class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-xs text-[#6B7268]">
                                    Belum ada foto utama
                                </div>
                            @endif

                            <span class="absolute top-3 right-3 px-2.5 py-1 rounded-full text-[10px] font-bold {{ $house->status_aktif ? 'bg-[#E8F4EB] text-[#1E6F43]' : 'bg-gray-200 text-gray-700' }}">
                                {{ $house->status_aktif ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </div>

                        <div class="p-4 flex flex-col flex-1">
                            <h3 class="text-sm font-bold text-[#24342B]">{{ $house->nama_rumah }}</h3>
                            <p class="text-xs font-semibold text-[#B59A5B] mt-0.5">
                                Rp {{ number_format((float) $house->harga_per_malam, 0, ',', '.') }} / malam
                            </p>

                            <p class="text-xs text-[#6B7268] mt-2 leading-relaxed">
                                {{ $house->deskripsi ? \Illuminate\Support\Str::limit($house->deskripsi, 85) : 'Belum ada deskripsi unit.' }}
                            </p>

                            <div class="mt-4 pt-3 border-t border-[#F0EDE4] flex flex-wrap gap-2 text-[11px] text-[#6B7268]">
                                <span class="px-2 py-0.5 rounded bg-[#FAF8F2]">Maks. {{ $house->kapasitas_tamu }} tamu</span>
                                <span class="px-2 py-0.5 rounded bg-[#FAF8F2]">{{ $house->fasilitas_count }} fasilitas</span>
                                <span class="px-2 py-0.5 rounded bg-[#FAF8F2]">{{ $house->foto_rumah_count }} foto galeri</span>
                            </div>

                            <a href="{{ route('admin.informasi.rumah.edit', $house->id_rumah) }}"
                               class="mt-4 inline-flex items-center justify-center w-full py-2.5 px-4 rounded-lg border border-[#26382E] text-xs font-semibold text-[#26382E] hover:bg-[#26382E] hover:text-white transition">
                                Kelola Unit, Fasilitas &amp; Galeri
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </section>
@endsection