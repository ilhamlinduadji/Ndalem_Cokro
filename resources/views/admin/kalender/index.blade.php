@extends('layouts.admin')

@section('title', 'Kelola Kalender — Ndalem Cokro')
@section('header_title', 'Kelola Kalender & Ketersediaan Rumah')

@section('content')
<div class="min-h-screen bg-[#F6F3EA] p-4 sm:p-6 lg:p-8 space-y-6">

    {{-- Notifikasi Sukses --}}
    @if (session('success'))
        <div class="rounded-xl border border-[#86C59A] bg-[#E8F5EC] px-4 py-3 text-sm font-medium text-[#1E6F43]">
            {{ session('success') }}
        </div>
    @endif

    {{-- Notifikasi Error Validasi / Bentrok Jadwal --}}
    @if ($errors->any())
        <div class="rounded-xl border border-[#E58D8D] bg-[#FDECEC] px-4 py-3.5 text-sm text-[#C53030] space-y-1">
            <p class="font-semibold">Gagal menyimpan blokir jadwal:</p>
            <ul class="list-disc list-inside space-y-0.5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Grid Utama: Kiri (Kalender 7 Kolom), Kanan (Form Tambah Blokir) --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

        {{-- Kolom Kiri: Filter Rumah, Navigasi Bulan/Tahun, dan Grid Kalender --}}
        <div class="lg:col-span-7 bg-white rounded-2xl border border-[#ECE7DA] p-6 space-y-5">

            {{-- Header Kontrol: Pilih Rumah + Navigasi < Bulan Tahun > --}}
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-[#ECE7DA] pb-4">
                <form id="filterKalenderForm" method="GET" action="{{ route('admin.kalender.index') }}" class="flex flex-wrap items-center gap-2">
                    <input type="hidden" name="tahun" id="inputTahun" value="{{ $tahun }}">
                    <input type="hidden" name="bulan" id="inputBulan" value="{{ $bulan }}">

                    <label for="selectRumah" class="text-xs font-semibold uppercase tracking-wider text-[#5C665E]">
                        Unit Rumah
                    </label>
                    <select
                        id="selectRumah"
                        name="id_rumah"
                        onchange="this.form.submit()"
                        class="rounded-lg border border-[#DCD5C3] bg-[#F6F3EA] px-3.5 py-2 text-sm font-medium text-[#1F2D24] focus:border-[#B59A5B] focus:outline-none focus:ring-2 focus:ring-[#B59A5B]/30"
                    >
                        @forelse ($rumahList as $rumah)
                            <option value="{{ $rumah->id_rumah }}" {{ optional($selectedRumah)->id_rumah == $rumah->id_rumah ? 'selected' : '' }}>
                                {{ $rumah->nama_rumah }}
                            </option>
                        @empty
                            <option value="">Belum ada unit rumah</option>
                        @endforelse
                    </select>
                </form>

                {{-- Navigasi Bulan / Tahun --}}
                <div class="flex items-center justify-between sm:justify-end gap-2">
                    <button
                        type="button"
                        id="btnPrevBulan"
                        data-tahun="{{ $prevTahun }}"
                        data-bulan="{{ $prevBulan }}"
                        title="Bulan Sebelumnya"
                        class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-[#DCD5C3] bg-[#F6F3EA] text-[#1F2D24] hover:border-[#B59A5B] hover:bg-[#EFE9D8] transition cursor-pointer"
                    >
                        <
                    </button>

                    <div class="min-w-[140px] text-center text-sm font-semibold text-[#1F2D24]">
                        {{ $labelBulan }}
                    </div>

                    <button
                        type="button"
                        id="btnNextBulan"
                        data-tahun="{{ $nextTahun }}"
                        data-bulan="{{ $nextBulan }}"
                        title="Bulan Berikutnya"
                        class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-[#DCD5C3] bg-[#F6F3EA] text-[#1F2D24] hover:border-[#B59A5B] hover:bg-[#EFE9D8] transition cursor-pointer"
                    >
                        >
                    </button>
                </div>
            </div>

            {{-- Legenda Warna Status --}}
            <div class="flex flex-wrap items-center gap-3 text-xs font-medium">
                <span class="inline-flex items-center gap-1.5 rounded-md bg-[#E8F5EC] border border-[#86C59A] text-[#1E6F43] px-2.5 py-1">
                    <span class="h-2 w-2 rounded-full bg-[#1E6F43]"></span>
                    Tersedia
                </span>
                <span class="inline-flex items-center gap-1.5 rounded-md bg-[#FDECEC] border border-[#E58D8D] text-[#C53030] px-2.5 py-1">
                    <span class="h-2 w-2 rounded-full bg-[#C53030]"></span>
                    Terisi / Booked (Lunas)
                </span>
                <span class="inline-flex items-center gap-1.5 rounded-md bg-[#FEF3C7] border border-[#F59E0B] text-[#92400E] px-2.5 py-1">
                    <span class="h-2 w-2 rounded-full bg-[#92400E]"></span>
                    Tutup / Perbaikan (Blokir)
                </span>
            </div>

            {{-- Panel Detail Tanggal Saat Diklik / Hover --}}
            <div id="infoTanggalBox" class="rounded-xl border border-[#ECE7DA] bg-[#FAF8F3] px-4 py-2.5 text-xs text-[#3C483F] flex items-center justify-between gap-2">
                <span id="infoTanggalText">Klik atau arahkan kursor ke tanggal pada kalender untuk melihat detail reservasi atau alasan blokir.</span>
                <span class="shrink-0 font-semibold text-[#B59A5B]">{{ optional($selectedRumah)->nama_rumah ?? '-' }}</span>
            </div>

            {{-- Header Hari (Sen - Min) --}}
            <div class="grid grid-cols-7 gap-2 text-center text-xs font-semibold text-[#5C665E]">
                <div>Sen</div>
                <div>Sel</div>
                <div>Rab</div>
                <div>Kam</div>
                <div>Jum</div>
                <div>Sab</div>
                <div>Min</div>
            </div>

            {{-- Grid 7 Kolom Tanggal --}}
            @if ($selectedRumah)
                <div class="grid grid-cols-7 gap-2">
                    @foreach ($kalenderGrid as $cell)
                        @if ($cell['kosong'])
                            <div class="h-16 sm:h-20 rounded-xl bg-[#FAF8F3]/60 border border-dashed border-[#ECE7DA]"></div>
                        @else
                            @php
                                $status = $cell['status'];
                                $colorClass = match ($status) {
                                    'terisi' => 'bg-[#FDECEC] border border-[#E58D8D] text-[#C53030]',
                                    'diblokir' => 'bg-[#FEF3C7] border border-[#F59E0B] text-[#92400E]',
                                    default => 'bg-[#E8F5EC] border border-[#86C59A] text-[#1E6F43]',
                                };

                                $badgeLabel = match ($status) {
                                    'terisi' => $cell['kode_booking'] ?? 'Booked',
                                    'diblokir' => 'Tutup',
                                    default => 'Tersedia',
                                };

                                $detailInfo = match ($status) {
                                    'terisi' => "Tanggal {$cell['tanggal']} — Terisi / Booked (Lunas) | Kode: {$cell['kode_booking']} | Tamu: {$cell['nama_tamu']}",
                                    'diblokir' => "Tanggal {$cell['tanggal']} — Tutup / Perbaikan | Alasan: {$cell['alasan_blokir']}",
                                    default => "Tanggal {$cell['tanggal']} — Tersedia untuk reservasi atau blokir jadwal.",
                                };
                            @endphp
                            <button
                                type="button"
                                data-tanggal="{{ $cell['tanggal'] }}"
                                data-status="{{ $status }}"
                                data-detail="{{ $detailInfo }}"
                                class="kalender-day h-16 sm:h-20 rounded-xl p-1.5 sm:p-2 text-left flex flex-col justify-between transition hover:ring-2 hover:ring-[#B59A5B] cursor-pointer {{ $colorClass }} {{ $cell['tanggal'] === $todayDate ? 'ring-2 ring-[#26382E]' : '' }}"
                            >
                                <div class="flex items-center justify-between w-full">
                                    <span class="text-xs sm:text-sm font-bold leading-none">{{ $cell['hari'] }}</span>
                                    @if ($cell['tanggal'] === $todayDate)
                                        <span class="text-[10px] font-semibold uppercase px-1 rounded bg-[#26382E] text-white">Hari Ini</span>
                                    @endif
                                </div>
                                <span class="text-[10px] sm:text-[11px] font-semibold truncate w-full">
                                    {{ $badgeLabel }}
                                </span>
                            </button>
                        @endif
                    @endforeach
                </div>
            @else
                <div class="rounded-xl border border-[#ECE7DA] bg-[#FAF8F3] p-6 text-center text-sm text-[#5C665E]">
                    Belum ada data rumah yang tersedia.
                </div>
            @endif
        </div>

        {{-- Kolom Kanan: Form Tambah Blokir Jadwal --}}
        <div class="lg:col-span-5 bg-white rounded-2xl border border-[#ECE7DA] p-6 space-y-5">
            <div class="border-b border-[#ECE7DA] pb-3">
                <h2 class="text-base font-bold text-[#1F2D24]">Tambah Blokir Jadwal</h2>
                <p class="text-xs text-[#5C665E] mt-0.5">
                    Blokir tanggal manual untuk renovasi/perbaikan atau booking offline/walk-in. Otomatis menolak jika bentrok dengan reservasi Lunas.
                </p>
            </div>

            <form method="POST" action="{{ route('admin.kalender.store') }}" class="space-y-4">
                @csrf

                <div>
                    <label for="formIdRumah" class="block text-xs font-semibold uppercase tracking-wider text-[#3C483F] mb-1.5">
                        Unit Rumah <span class="text-[#C53030]">*</span>
                    </label>
                    <select
                        id="formIdRumah"
                        name="id_rumah"
                        required
                        class="w-full rounded-lg border border-[#DCD5C3] bg-[#FAF8F3] px-3.5 py-2.5 text-sm text-[#1F2D24] focus:border-[#B59A5B] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#B59A5B]/30"
                    >
                        @foreach ($rumahList as $rumah)
                            <option
                                value="{{ $rumah->id_rumah }}"
                                {{ (int) old('id_rumah', optional($selectedRumah)->id_rumah) === (int) $rumah->id_rumah ? 'selected' : '' }}
                            >
                                {{ $rumah->nama_rumah }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="tanggalMulai" class="block text-xs font-semibold uppercase tracking-wider text-[#3C483F] mb-1.5">
                            Tanggal Mulai <span class="text-[#C53030]">*</span>
                        </label>
                        <input
                            type="date"
                            id="tanggalMulai"
                            name="tanggal_mulai"
                            min="{{ $todayDate }}"
                            value="{{ old('tanggal_mulai') }}"
                            required
                            class="w-full rounded-lg border border-[#DCD5C3] bg-[#FAF8F3] px-3.5 py-2.5 text-sm text-[#1F2D24] focus:border-[#B59A5B] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#B59A5B]/30"
                        >
                    </div>

                    <div>
                        <label for="tanggalSelesai" class="block text-xs font-semibold uppercase tracking-wider text-[#3C483F] mb-1.5">
                            Tanggal Selesai <span class="text-[#C53030]">*</span>
                        </label>
                        <input
                            type="date"
                            id="tanggalSelesai"
                            name="tanggal_selesai"
                            min="{{ old('tanggal_mulai', $todayDate) }}"
                            value="{{ old('tanggal_selesai') }}"
                            required
                            class="w-full rounded-lg border border-[#DCD5C3] bg-[#FAF8F3] px-3.5 py-2.5 text-sm text-[#1F2D24] focus:border-[#B59A5B] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#B59A5B]/30"
                        >
                    </div>
                </div>

                <div>
                    <label for="alasanBlokir" class="block text-xs font-semibold uppercase tracking-wider text-[#3C483F] mb-1.5">
                        Keterangan / Alasan Blokir <span class="text-[#C53030]">*</span>
                    </label>
                    <input
                        type="text"
                        id="alasanBlokir"
                        name="alasan_blokir"
                        maxlength="500"
                        value="{{ old('alasan_blokir') }}"
                        placeholder="Contoh: Perbaikan AC atau Booking Walk-in"
                        required
                        class="w-full rounded-lg border border-[#DCD5C3] bg-[#FAF8F3] px-3.5 py-2.5 text-sm text-[#1F2D24] placeholder:text-[#8A948D] focus:border-[#B59A5B] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#B59A5B]/30"
                    >
                </div>

                <button
                    type="submit"
                    class="w-full rounded-lg bg-[#26382E] hover:bg-[#1D2C24] text-white font-semibold text-sm py-2.5 px-4 transition cursor-pointer"
                >
                    Simpan Blokir Jadwal
                </button>
            </form>
        </div>
    </div>

    {{-- Bagian Bawah: Daftar Aturan Blokir Aktif untuk Rumah Terpilih --}}
    <div class="bg-white rounded-2xl border border-[#ECE7DA] p-6 space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 border-b border-[#ECE7DA] pb-3">
            <div>
                <h2 class="text-base font-bold text-[#1F2D24]">
                    Daftar Aturan Blokir Aktif — {{ optional($selectedRumah)->nama_rumah ?? 'Semua Unit' }}
                </h2>
                <p class="text-xs text-[#5C665E]">
                    Menghapus aturan blokir akan langsung membuka kembali tanggal menjadi Tersedia di kalender admin maupun publik.
                </p>
            </div>
            <span class="inline-flex items-center rounded-full bg-[#F6F3EA] border border-[#B59A5B]/50 px-3 py-1 text-xs font-semibold text-[#1F2D24]">
                {{ $blokirAktif->count() }} Aturan Blokir
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="border-b border-[#ECE7DA] text-xs font-semibold uppercase tracking-wider text-[#5C665E] bg-[#FAF8F3]">
                        <th class="py-3 px-4 rounded-tl-lg">Rentang Tanggal</th>
                        <th class="py-3 px-4">Keterangan / Alasan</th>
                        <th class="py-3 px-4">Dicatat Oleh</th>
                        <th class="py-3 px-4 text-right rounded-tr-lg">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#ECE7DA]">
                    @forelse ($blokirAktif as $item)
                        <tr class="hover:bg-[#FAF8F3]/80 transition">
                            <td class="py-3 px-4 font-medium text-[#1F2D24] whitespace-nowrap">
                                <span class="inline-flex items-center rounded-md bg-[#FEF3C7] border border-[#F59E0B] px-2.5 py-0.5 text-xs font-semibold text-[#92400E]">
                                    {{ \Carbon\Carbon::parse($item->tanggal_mulai)->translatedFormat('d M Y') }}
                                    →
                                    {{ \Carbon\Carbon::parse($item->tanggal_selesai)->translatedFormat('d M Y') }}
                                </span>
                            </td>
                            <td class="py-3 px-4 text-[#1F2D24]">
                                {{ $item->alasan_blokir }}
                            </td>
                            <td class="py-3 px-4 text-xs text-[#5C665E]">
                                {{ optional($item->admin)->nama ?? optional($item->admin)->username ?? 'Admin #' . $item->id_admin }}
                            </td>
                            <td class="py-3 px-4 text-right whitespace-nowrap">
                                <form
                                    method="POST"
                                    action="{{ route('admin.kalender.destroy', $item->id_blokir) }}"
                                    onsubmit="return confirm('Buka kembali blokir jadwal tanggal {{ $item->tanggal_mulai }} s/d {{ $item->tanggal_selesai }}?');"
                                    class="inline-block"
                                >
                                    @csrf
                                    @method('DELETE')
                                    <button
                                        type="submit"
                                        class="rounded-lg border border-[#E58D8D] bg-[#FDECEC] hover:bg-[#fbd5d5] px-3 py-1.5 text-xs font-semibold text-[#C53030] transition cursor-pointer"
                                    >
                                        Buka Kembali
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-6 px-4 text-center text-sm text-[#5C665E]">
                                Belum ada aturan blokir jadwal aktif untuk unit ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const filterForm = document.getElementById('filterKalenderForm');
    const inputTahun = document.getElementById('inputTahun');
    const inputBulan = document.getElementById('inputBulan');
    const btnPrev = document.getElementById('btnPrevBulan');
    const btnNext = document.getElementById('btnNextBulan');
    const infoText = document.getElementById('infoTanggalText');
    const tanggalMulai = document.getElementById('tanggalMulai');
    const tanggalSelesai = document.getElementById('tanggalSelesai');

    function navigateMonth(tahun, bulan) {
        if (!filterForm || !inputTahun || !inputBulan) return;
        inputTahun.value = tahun;
        inputBulan.value = bulan;
        filterForm.submit();
    }

    if (btnPrev) {
        btnPrev.addEventListener('click', function () {
            navigateMonth(this.dataset.tahun, this.dataset.bulan);
        });
    }

    if (btnNext) {
        btnNext.addEventListener('click', function () {
            navigateMonth(this.dataset.tahun, this.dataset.bulan);
        });
    }

    document.querySelectorAll('.kalender-day').forEach(function (btn) {
        const showDetail = function () {
            if (infoText && btn.dataset.detail) {
                infoText.textContent = btn.dataset.detail;
            }
        };

        btn.addEventListener('mouseenter', showDetail);
        btn.addEventListener('click', function () {
            showDetail();

            // Jika tanggal Tersedia dan >= hari ini, bantu isi tanggal_mulai jika masih kosong
            const tgl = btn.dataset.tanggal;
            const status = btn.dataset.status;
            const today = "{{ $todayDate }}";

            if (status === 'tersedia' && tgl && tgl >= today && tanggalMulai) {
                if (!tanggalMulai.value) {
                    tanggalMulai.value = tgl;
                }
                if (tanggalSelesai) {
                    tanggalSelesai.min = tanggalMulai.value || today;
                    if (!tanggalSelesai.value || tanggalSelesai.value < tanggalMulai.value) {
                        tanggalSelesai.value = tanggalMulai.value;
                    }
                }
            }
        });
    });

    if (tanggalMulai && tanggalSelesai) {
        tanggalMulai.addEventListener('change', function () {
            tanggalSelesai.min = this.value || "{{ $todayDate }}";
            if (tanggalSelesai.value && tanggalSelesai.value < this.value) {
                tanggalSelesai.value = this.value;
            }
        });
    }
});
</script>
@endpush