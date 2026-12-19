@extends('layouts.public')

@section('title', 'Kontak & Lokasi — Ndalem Cokro Guest House Banyuraden')

@section('content')
    {{-- Header Banner Hijau Gelap --}}
    <section class="bg-[#153126] text-white py-14 sm:py-16">
        <div class="max-w-6xl mx-auto px-6">
            <p class="text-xs font-semibold tracking-[0.22em] uppercase text-[#D6A844] mb-3">
                HUBUNGI KAMI
            </p>
            <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6">
                <div class="max-w-2xl">
                    <h1 class="font-serif-display text-3xl sm:text-5xl font-bold leading-tight">
                        Kontak &amp; Lokasi Ndalem Cokro
                    </h1>
                    <p class="mt-4 text-sm sm:text-base text-white/80 leading-relaxed">
                        Punya pertanyaan seputar jadwal menginap, fasilitas rumah, extra bed, atau kebutuhan rombongan? Hubungi pengelola kami secara langsung.
                    </p>
                </div>

                <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer"
                   class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-md bg-[#D6A844] hover:bg-[#C29534] text-white text-xs sm:text-sm font-semibold transition shrink-0">
                    Chat WhatsApp Sekarang →
                </a>
            </div>
        </div>
    </section>

    {{-- Konten Utama: Kartu Info Kontak + Form Pesan Cepat WhatsApp --}}
    <section class="bg-[#F6F3EA] py-14 sm:py-16">
        <div class="max-w-6xl mx-auto px-6 space-y-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                {{-- Kolom Kiri: Saluran Kontak Langsung --}}
                <div class="lg:col-span-5 space-y-5">
                    <div class="rounded-2xl border border-[#ECE7DA] bg-white p-6 sm:p-7 shadow-sm space-y-6">
                        <div class="border-b border-[#F0EDE4] pb-4">
                            <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-[#B59A5B]">INFORMASI PENGELOLA</p>
                            <h2 class="font-serif-display text-2xl font-bold text-[#24342B] mt-1">Saluran Resmi</h2>
                        </div>

                        <ul class="space-y-5 text-sm">
                            <li>
                                <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer"
                                   class="flex items-start gap-4 group">
                                    <span class="w-11 h-11 rounded-xl bg-[#26382E] text-[#D6A844] flex items-center justify-center shrink-0">
                                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M6.62 10.79a15.05 15.05 0 0 0 6.59 6.59l2.2-2.2a1 1 0 0 1 1.01-.24c1.12.37 2.33.57 3.58.57a1 1 0 0 1 1 1V20a1 1 0 0 1-1 1C10.61 21 3 13.39 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.25.2 2.46.57 3.58a1 1 0 0 1-.25 1.01l-2.2 2.2z"/>
                                        </svg>
                                    </span>
                                    <div>
                                        <p class="text-xs font-bold uppercase tracking-wider text-[#6B7268]">WhatsApp / Telepon</p>
                                        <p class="font-bold text-[#24342B] group-hover:text-[#B59A5B] transition mt-0.5">{{ $waDisplay }}</p>
                                        <p class="text-xs text-[#6B7268] mt-0.5">Klik untuk mulai obrolan WhatsApp</p>
                                    </div>
                                </a>
                            </li>

                            <li>
                                <a href="{{ $mailUrl }}" class="flex items-start gap-4 group">
                                    <span class="w-11 h-11 rounded-xl bg-[#26382E] text-[#D6A844] flex items-center justify-center shrink-0">
                                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M20 4H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2zm0 4-8 5-8-5V6l8 5 8-5v2z"/>
                                        </svg>
                                    </span>
                                    <div>
                                        <p class="text-xs font-bold uppercase tracking-wider text-[#6B7268]">Email</p>
                                        <p class="font-bold text-[#24342B] group-hover:text-[#B59A5B] transition mt-0.5 break-all">{{ $email }}</p>
                                        <p class="text-xs text-[#6B7268] mt-0.5">Untuk pertanyaan umum &amp; kerja sama</p>
                                    </div>
                                </a>
                            </li>

                            <li>
                                <a href="{{ $mapsUrl }}" target="_blank" rel="noopener noreferrer"
                                   class="flex items-start gap-4 group">
                                    <span class="w-11 h-11 rounded-xl bg-[#26382E] text-[#D6A844] flex items-center justify-center shrink-0">
                                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5A2.5 2.5 0 1 1 12 6.5a2.5 2.5 0 0 1 0 5z"/>
                                        </svg>
                                    </span>
                                    <div>
                                        <p class="text-xs font-bold uppercase tracking-wider text-[#6B7268]">Alamat Guest House</p>
                                        <p class="font-semibold text-[#24342B] group-hover:text-[#B59A5B] transition mt-0.5 leading-relaxed">{{ $address }}</p>
                                        <p class="text-xs text-[#6B7268] mt-0.5">± 12 menit dari Malioboro</p>
                                    </div>
                                </a>
                            </li>
                        </ul>

                        <div class="pt-5 border-t border-[#F0EDE4] grid grid-cols-2 gap-3 text-xs">
                            <div class="rounded-xl bg-[#FAF8F2] border border-[#ECE7DA] p-3.5">
                                <p class="text-[#6B7268] font-semibold">Jam Check-In</p>
                                <p class="text-sm font-bold text-[#24342B] mt-1">14:00 WIB</p>
                            </div>
                            <div class="rounded-xl bg-[#FAF8F2] border border-[#ECE7DA] p-3.5">
                                <p class="text-[#6B7268] font-semibold">Jam Check-Out</p>
                                <p class="text-sm font-bold text-[#24342B] mt-1">11:00 WIB</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Kolom Kanan: Form Kirim Pesan Cepat ke WhatsApp --}}
                <div class="lg:col-span-7 rounded-2xl border border-[#ECE7DA] bg-white p-6 sm:p-8 shadow-sm">
                    <div class="border-b border-[#F0EDE4] pb-4 mb-6">
                        <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-[#B59A5B]">PESAN CEPAT</p>
                        <h2 class="font-serif-display text-2xl font-bold text-[#24342B] mt-1">Kirim Pertanyaan via WhatsApp</h2>
                        <p class="text-xs sm:text-sm text-[#6B7268] mt-1">
                            Isi form singkat di bawah ini, lalu sistem akan otomatis menyusun pesan dan mengalihkannya ke WhatsApp pengelola.
                        </p>
                    </div>

                    <form id="form-wa-kontak" data-wa-number="{{ $waNumber }}" class="space-y-4">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="wa_nama" class="block text-xs font-bold text-[#24342B] mb-1.5">
                                    Nama Anda <span class="text-[#B59A5B]">*</span>
                                </label>
                                <input id="wa_nama" type="text" maxlength="60" required
                                       placeholder="Masukkan nama lengkap"
                                       class="w-full rounded-lg border border-[#DDD7C8] bg-[#FAF8F2] px-3.5 py-2.5 text-sm text-[#24342B] focus:bg-white focus:border-[#B59A5B] focus:outline-none">
                            </div>

                            <div>
                                <label for="wa_topik" class="block text-xs font-bold text-[#24342B] mb-1.5">
                                    Topik Pertanyaan
                                </label>
                                <select id="wa_topik"
                                        class="w-full rounded-lg border border-[#DDD7C8] bg-[#FAF8F2] px-3.5 py-2.5 text-sm text-[#24342B] focus:bg-white focus:border-[#B59A5B] focus:outline-none">
                                    <option value="Cek Ketersediaan & Harga">Cek Ketersediaan &amp; Harga</option>
                                    <option value="Fasilitas & Extra Bed">Fasilitas &amp; Extra Bed</option>
                                    <option value="Konfirmasi Pembayaran / Kode Booking">Konfirmasi Pembayaran / Kode Booking</option>
                                    <option value="Perubahan Jadwal / Pembatalan">Perubahan Jadwal / Pembatalan</option>
                                    <option value="Pertanyaan Lainnya">Pertanyaan Lainnya</option>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label for="wa_pesan" class="block text-xs font-bold text-[#24342B] mb-1.5">
                                Pesan <span class="text-[#B59A5B]">*</span>
                            </label>
                            <textarea id="wa_pesan" rows="5" maxlength="500" required
                                      placeholder="Tuliskan tanggal rencana menginap, jumlah tamu, atau pertanyaan Anda..."
                                      class="w-full rounded-lg border border-[#DDD7C8] bg-[#FAF8F2] px-3.5 py-2.5 text-sm text-[#24342B] focus:bg-white focus:border-[#B59A5B] focus:outline-none"></textarea>
                        </div>

                        <div class="pt-2 flex flex-wrap items-center justify-between gap-3">
                            <p class="text-xs text-[#6B7268]">
                                Ingin langsung cek jadwal kosong?
                                <a href="{{ \Illuminate\Support\Facades\Route::has('reservasi.index') ? route('reservasi.index') : url('/reservasi') }}"
                                   class="font-semibold text-[#26382E] hover:text-[#B59A5B] underline">
                                    Buka Kalender Reservasi
                                </a>
                            </p>

                            <button type="submit"
                                    class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-lg bg-[#26382E] hover:bg-[#1D2C24] text-white text-sm font-semibold shadow-sm transition">
                                Kirim via WhatsApp →
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Peta Lokasi & Panduan Rute --}}
            <div class="rounded-2xl border border-[#ECE7DA] bg-white overflow-hidden shadow-sm">
                <div class="grid grid-cols-1 lg:grid-cols-12">
                    <div class="lg:col-span-7 min-h-[320px] bg-[#FAF8F2]">
                        <iframe
                            title="Peta Lokasi Guest House Ndalem Cokro"
                            src="{{ $mapsEmbedUrl }}"
                            class="w-full h-full min-h-[320px] border-0"
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade">
                        </iframe>
                    </div>

                    <div class="lg:col-span-5 p-6 sm:p-8 flex flex-col justify-between gap-6">
                        <div>
                            <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-[#B59A5B]">PETUNJUK ARAH</p>
                            <h2 class="font-serif-display text-2xl font-bold text-[#24342B] mt-1">Rute dari Tugu Jogja</h2>
                            <ol class="mt-4 list-decimal list-inside space-y-2.5 text-xs sm:text-sm leading-6 text-[#4B5851]">
                                @foreach($ruteLangkah as $step)
                                    <li>{{ $step }}</li>
                                @endforeach
                            </ol>
                        </div>

                        <a href="{{ $mapsUrl }}" target="_blank" rel="noopener noreferrer"
                           class="inline-flex items-center justify-center w-full py-3 px-5 rounded-lg border border-[#26382E] text-sm font-semibold text-[#24342B] hover:bg-[#26382E] hover:text-white transition">
                            Buka Rute di Google Maps
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
<script>
    const waForm = document.getElementById('form-wa-kontak');
    waForm?.addEventListener('submit', (e) => {
        e.preventDefault();

        const waNumber = waForm.dataset.waNumber || '6281933625044';
        const nama = (document.getElementById('wa_nama')?.value || '').trim();
        const topik = (document.getElementById('wa_topik')?.value || '').trim();
        const pesan = (document.getElementById('wa_pesan')?.value || '').trim();

        if (!nama || !pesan) return;

        const text = `Halo Admin Ndalem Cokro,\n\nNama: ${nama}\nTopik: ${topik}\nPesan:\n${pesan}`;
        const url = `https://wa.me/${encodeURIComponent(waNumber)}?text=${encodeURIComponent(text)}`;
        window.open(url, '_blank', 'noopener,noreferrer');
    });
</script>
@endpush