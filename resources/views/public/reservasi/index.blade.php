@extends('layouts.public')

@section('title', 'Kalender Ketersediaan & Reservasi — Ndalem Cokro')
@section('minimal_navbar', true)
@section('navbar_right')
    <a href="{{ url('/') }}"
       class="inline-flex items-center gap-1.5 rounded-lg border border-[#24342B] hover:bg-[#F5F1E6] px-4 py-2 text-xs font-semibold text-[#24342B] transition">
        <span>← Kembali ke Beranda</span>
    </a>
@endsection

@section('content')
<div class="max-w-6xl w-full mx-auto px-6 py-8">
    <h1 class="text-2xl font-bold text-[#24342B]">Pilih Tanggal & Isi Form Reservasi Tamu</h1>

    @if(session('success'))
        <div class="mt-4 rounded-lg bg-[#E8F5EC] border border-[#86C59A] px-4 py-3 text-sm text-[#1E6F43]">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="mt-4 rounded-lg bg-[#FDECEC] border border-[#E58D8D] px-4 py-3 text-sm text-[#C53030]">
            <ul class="list-disc pl-5 space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @php
        $aktifRumah = $selectedRumah;
        $hargaAktif = $aktifRumah ? (float) $aktifRumah->harga_per_malam : 0;
        $kapasitasAktif = $aktifRumah ? (int) $aktifRumah->kapasitas_tamu : 1;
        $firstCarbon = \Carbon\Carbon::createFromDate($tahun, $bulan, 1);
        $leadingEmpty = ($firstCarbon->dayOfWeek + 6) % 7; // Senin = 0
    @endphp

    <div class="mt-6 grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        {{-- Kolom Kiri: Kalender --}}
        <section class="lg:col-span-7 bg-white rounded-2xl border border-[#ECE7DA] p-7">
            <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
                <h2 id="judulKalender" class="text-lg font-bold text-[#24342B]">
                    Kalender Ketersediaan Kamar ({{ $labelBulan }})
                </h2>
                <div class="flex items-center gap-2">
                    <button type="button" id="btnPrevBulan"
                            class="h-9 w-9 inline-flex items-center justify-center rounded-lg border border-[#DDD7C8] bg-[#F2EFE6] hover:bg-[#E7E2D5] text-sm font-bold text-[#24342B] transition"
                            aria-label="Bulan sebelumnya"><</button>
                    <button type="button" id="btnNextBulan"
                            class="h-9 w-9 inline-flex items-center justify-center rounded-lg border border-[#DDD7C8] bg-[#F2EFE6] hover:bg-[#E7E2D5] text-sm font-bold text-[#24342B] transition"
                            aria-label="Bulan berikutnya">></button>
                </div>
            </div>

            <div class="mb-5">
                <label for="selectUnitKalender" class="block text-xs font-semibold text-[#24342B] mb-1.5">Pilih Unit Rumah</label>
                <select id="selectUnitKalender"
                        class="w-full bg-[#F2EFE6] border border-[#DDD7C8] rounded-lg px-3.5 py-2.5 text-sm text-[#24342B]">
                    @foreach($rumahList as $rumah)
                        <option value="{{ $rumah->id_rumah }}"
                                data-harga="{{ (float) $rumah->harga_per_malam }}"
                                data-kapasitas="{{ (int) $rumah->kapasitas_tamu }}"
                                {{ $aktifRumah && (int) $aktifRumah->id_rumah === (int) $rumah->id_rumah ? 'selected' : '' }}>
                            {{ $rumah->nama_rumah }} — Rp {{ number_format((float) $rumah->harga_per_malam, 0, ',', '.') }}/malam (Maks. {{ $rumah->kapasitas_tamu }} tamu)
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-7 gap-2 text-center text-xs font-semibold text-[#6B7268] mb-2">
                <div>Sen</div><div>Sel</div><div>Rab</div><div>Kam</div><div>Jum</div><div>Sab</div><div>Min</div>
            </div>

            <div id="gridTanggalKalender" class="grid grid-cols-7 gap-2">
                @for($i = 0; $i < $leadingEmpty; $i++)
                    <div class="rounded-lg p-2.5 min-h-[68px] bg-[#FAF8F3] border border-transparent"></div>
                @endfor

                @foreach($kalender as $hari)
                    @php $isAvail = (bool) $hari['tersedia']; @endphp
                    <button type="button"
                            data-tanggal="{{ $hari['tanggal'] }}"
                            data-tersedia="{{ $isAvail ? '1' : '0' }}"
                            @if(!$isAvail) disabled @endif
                            class="cal-day rounded-lg p-2.5 min-h-[68px] flex flex-col justify-between text-left transition {{ $isAvail ? 'bg-[#E8F5EC] border border-[#86C59A] text-[#1E6F43] hover:brightness-95 cursor-pointer' : 'bg-[#FDECEC] border border-[#E58D8D] text-[#C53030] cursor-not-allowed opacity-90' }}">
                        <span class="text-sm font-bold leading-none">{{ $hari['hari'] }}</span>
                        <span class="text-[11px] font-medium leading-tight">{{ $isAvail ? 'Tersedia' : 'Terisi' }}</span>
                    </button>
                @endforeach
            </div>

            <p class="mt-4 text-xs text-[#6B7268]">
                Klik tanggal <strong class="text-[#1E6F43]">Tersedia</strong> pertama sebagai Check-In dan tanggal kedua sebagai Check-Out.
            </p>
        </section>

        {{-- Kolom Kanan: Form Reservasi --}}
        <section class="lg:col-span-5 bg-white rounded-2xl border border-[#ECE7DA] p-7">
            <h2 class="text-lg font-bold text-[#24342B] mb-5">Data Reservasi Tamu</h2>

            <form method="POST" action="{{ route('reservasi.store') }}" id="formReservasiTamu" class="space-y-4">
                @csrf

                <div>
                    <label for="id_rumah" class="block text-xs font-semibold text-[#24342B] mb-1.5">Unit Rumah</label>
                    <select name="id_rumah" id="id_rumah" required
                            class="w-full bg-[#F2EFE6] border border-[#DDD7C8] rounded-lg px-3.5 py-2.5 text-sm text-[#24342B]">
                        @foreach($rumahList as $rumah)
                            <option value="{{ $rumah->id_rumah }}"
                                    data-harga="{{ (float) $rumah->harga_per_malam }}"
                                    data-kapasitas="{{ (int) $rumah->kapasitas_tamu }}"
                                    {{ (string) old('id_rumah', optional($aktifRumah)->id_rumah) === (string) $rumah->id_rumah ? 'selected' : '' }}>
                                {{ $rumah->nama_rumah }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="nama" class="block text-xs font-semibold text-[#24342B] mb-1.5">Nama Lengkap</label>
                    <input type="text" name="nama" id="nama" maxlength="50" required
                           value="{{ old('nama', optional($penyewa)->nama) }}"
                           placeholder="Masukkan nama lengkap tamu"
                           class="w-full bg-[#F2EFE6] border border-[#DDD7C8] rounded-lg px-3.5 py-2.5 text-sm text-[#24342B]">
                </div>

                <div>
                    <label for="no_hp" class="block text-xs font-semibold text-[#24342B] mb-1.5">Nomor WhatsApp</label>
                    <input type="text" name="no_hp" id="no_hp" required
                           value="{{ old('no_hp', optional($penyewa)->no_hp) }}"
                           placeholder="08xxxxxxxxxx atau 62xxxxxxxxxx"
                           class="w-full bg-[#F2EFE6] border border-[#DDD7C8] rounded-lg px-3.5 py-2.5 text-sm text-[#24342B]">
                </div>

                <div>
                    <label for="email" class="block text-xs font-semibold text-[#24342B] mb-1.5">Email Kontak</label>
                    <input type="email" name="email" id="email" maxlength="100" required
                           value="{{ old('email', optional($penyewa)->email) }}"
                           placeholder="nama@email.com"
                           class="w-full bg-[#F2EFE6] border border-[#DDD7C8] rounded-lg px-3.5 py-2.5 text-sm text-[#24342B]">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <div>
                        <label for="tanggal_ci" class="block text-xs font-semibold text-[#24342B] mb-1.5">Tanggal Check-In</label>
                        <input type="date" name="tanggal_ci" id="tanggal_ci" required
                               min="{{ now()->toDateString() }}"
                               value="{{ old('tanggal_ci') }}"
                               class="w-full bg-[#F2EFE6] border border-[#DDD7C8] rounded-lg px-3.5 py-2.5 text-sm text-[#24342B]">
                    </div>
                    <div>
                        <label for="tanggal_co" class="block text-xs font-semibold text-[#24342B] mb-1.5">Tanggal Check-Out</label>
                        <input type="date" name="tanggal_co" id="tanggal_co" required
                               value="{{ old('tanggal_co') }}"
                               class="w-full bg-[#F2EFE6] border border-[#DDD7C8] rounded-lg px-3.5 py-2.5 text-sm text-[#24342B]">
                    </div>
                </div>

                <div>
                    <label for="jumlah_tamu" class="block text-xs font-semibold text-[#24342B] mb-1.5">
                        Jumlah Tamu (<span id="labelKapasitasMax">Maks. {{ $kapasitasAktif }} tamu</span>)
                    </label>
                    <input type="number" name="jumlah_tamu" id="jumlah_tamu" min="1" max="{{ $kapasitasAktif }}" required
                           value="{{ old('jumlah_tamu', 1) }}"
                           class="w-full bg-[#F2EFE6] border border-[#DDD7C8] rounded-lg px-3.5 py-2.5 text-sm text-[#24342B]">
                </div>

                <div>
                    <label for="kode_diskon" class="block text-xs font-semibold text-[#24342B] mb-1.5">Kode Promo</label>
                    <div class="flex gap-2">
                        <input type="text" name="kode_diskon" id="kode_diskon" maxlength="50"
                               value="{{ old('kode_diskon') }}"
                               placeholder="Masukkan kode promo (opsional)"
                               class="flex-1 min-w-0 bg-[#F2EFE6] border border-[#DDD7C8] rounded-lg px-3.5 py-2.5 text-sm text-[#24342B]">
                        <button type="button" id="btnCekDiskon"
                                class="shrink-0 rounded-lg border border-[#24342B] bg-white hover:bg-[#F2EFE6] px-4 py-2.5 text-xs font-semibold text-[#24342B] transition">
                            Cek
                        </button>
                    </div>
                    <p id="pesanDiskon" class="mt-1.5 text-xs text-[#6B7268]"></p>
                </div>

                <div class="rounded-xl bg-[#F6F3EA] border border-[#ECE7DA] p-4 space-y-2 text-xs">
                    <div class="flex justify-between text-[#4B5851]">
                        <span>Harga per malam</span>
                        <span id="ringkasanHargaMalam" class="font-semibold text-[#24342B]">Rp {{ number_format($hargaAktif, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between text-[#4B5851]">
                        <span>Durasi menginap</span>
                        <span id="ringkasanMalam" class="font-semibold text-[#24342B]">0 malam</span>
                    </div>
                    <div class="flex justify-between text-[#4B5851]">
                        <span>Potongan promo</span>
                        <span id="ringkasanDiskon" class="font-semibold text-[#1E6F43]">Rp 0</span>
                    </div>
                    <div class="pt-2 border-t border-[#E2DDD0] flex justify-between text-sm font-bold text-[#24342B]">
                        <span>Estimasi Total Bayar</span>
                        <span id="ringkasanTotal">Rp 0</span>
                    </div>
                </div>

                <button type="submit"
                        class="w-full rounded-lg bg-[#26382E] hover:bg-[#1D2C24] text-white text-sm font-semibold py-3.5 px-5 transition">
                    Pilih metode pembayaran →
                </button>
            </form>
        </section>
    </div>
</div>
@endsection

@push('scripts')
<script>
(() => {
    let tahunAktif = {{ (int) $tahun }};
    let bulanAktif = {{ (int) $bulan }};
    let nominalDiskonAktif = 0;

    const selectKalender = document.getElementById('selectUnitKalender');
    const selectForm = document.getElementById('id_rumah');
    const gridTanggal = document.getElementById('gridTanggalKalender');
    const judulKalender = document.getElementById('judulKalender');
    const inputCi = document.getElementById('tanggal_ci');
    const inputCo = document.getElementById('tanggal_co');
    const inputTamu = document.getElementById('jumlah_tamu');
    const labelKapasitasMax = document.getElementById('labelKapasitasMax');
    const inputKodeDiskon = document.getElementById('kode_diskon');
    const btnCekDiskon = document.getElementById('btnCekDiskon');
    const pesanDiskon = document.getElementById('pesanDiskon');

    const elHargaMalam = document.getElementById('ringkasanHargaMalam');
    const elMalam = document.getElementById('ringkasanMalam');
    const elDiskon = document.getElementById('ringkasanDiskon');
    const elTotal = document.getElementById('ringkasanTotal');

    function formatRupiah(angka) {
        return 'Rp ' + Math.max(0, Math.round(Number(angka) || 0)).toLocaleString('id-ID');
    }

    function getHargaRumahAktif() {
        const opt = selectForm ? selectForm.options[selectForm.selectedIndex] : null;
        return opt ? Number(opt.dataset.harga || 0) : 0;
    }

    function sinkronKapasitasRumah() {
        const opt = selectForm ? selectForm.options[selectForm.selectedIndex] : null;
        const maxTamu = opt ? Math.max(1, Number(opt.dataset.kapasitas || 1)) : 1;
        if (inputTamu) {
            inputTamu.max = String(maxTamu);
            if (Number(inputTamu.value) > maxTamu) {
                inputTamu.value = String(maxTamu);
            }
        }
        if (labelKapasitasMax) {
            labelKapasitasMax.textContent = `Maks. ${maxTamu} tamu`;
        }
    }

    function hitungMalam() {
        if (!inputCi || !inputCo || !inputCi.value || !inputCo.value) return 0;
        const d1 = new Date(inputCi.value + 'T00:00:00');
        const d2 = new Date(inputCo.value + 'T00:00:00');
        const diff = Math.round((d2 - d1) / 86400000);
        return diff > 0 ? diff : 0;
    }

    function updateEstimasi() {
        const harga = getHargaRumahAktif();
        const malam = hitungMalam();
        const subtotal = harga * malam;
        const potongan = Math.min(subtotal, Math.max(0, nominalDiskonAktif));
        const total = Math.max(0, subtotal - potongan);

        if (elHargaMalam) elHargaMalam.textContent = formatRupiah(harga);
        if (elMalam) elMalam.textContent = `${malam} malam`;
        if (elDiskon) elDiskon.textContent = formatRupiah(potongan);
        if (elTotal) elTotal.textContent = formatRupiah(total);
    }

    function tandaiTanggalDipilih() {
        const ci = inputCi ? inputCi.value : '';
        const co = inputCo ? inputCo.value : '';

        document.querySelectorAll('#gridTanggalKalender .cal-day').forEach(btn => {
            const tgl = btn.dataset.tanggal || '';
            const tersedia = btn.dataset.tersedia === '1';
            btn.classList.remove('bg-[#26382E]', 'border-[#26382E]', 'text-white', 'bg-[#E8F5EC]', 'border-[#86C59A]', 'text-[#1E6F43]');

            if (!tersedia) return;

            const isSelected = (ci && co && tgl >= ci && tgl < co) || (ci && !co && tgl === ci);
            if (isSelected) {
                btn.classList.add('bg-[#26382E]', 'border-[#26382E]', 'text-white');
            } else {
                btn.classList.add('bg-[#E8F5EC]', 'border-[#86C59A]', 'text-[#1E6F43]');
            }
        });
    }

    function bindKlikTanggal() {
        document.querySelectorAll('#gridTanggalKalender .cal-day[data-tersedia="1"]').forEach(btn => {
            btn.addEventListener('click', () => {
                const tgl = btn.dataset.tanggal;
                if (!tgl) return;

                if (!inputCi.value || (inputCi.value && inputCo.value)) {
                    inputCi.value = tgl;
                    inputCo.value = '';
                } else if (tgl > inputCi.value) {
                    inputCo.value = tgl;
                } else {
                    inputCi.value = tgl;
                    inputCo.value = '';
                }

                nominalDiskonAktif = 0;
                if (pesanDiskon) pesanDiskon.textContent = '';
                tandaiTanggalDipilih();
                updateEstimasi();
            });
        });
    }

    async function muatKalender() {
        const idRumah = selectKalender ? selectKalender.value : '';
        if (!idRumah || !gridTanggal) return;

        const params = new URLSearchParams({
            id_rumah: idRumah,
            tahun: String(tahunAktif),
            bulan: String(bulanAktif),
        });

        const res = await fetch(`{{ route('reservasi.kalender-data') }}?${params.toString()}`, {
            headers: { 'Accept': 'application/json' }
        });

        if (!res.ok) return;
        const data = await res.json();

        tahunAktif = data.tahun;
        bulanAktif = data.bulan;
        if (judulKalender) {
            judulKalender.textContent = `Kalender Ketersediaan Kamar (${data.label_bulan})`;
        }

        const firstDay = new Date(tahunAktif, bulanAktif - 1, 1);
        const leadingEmpty = (firstDay.getDay() + 6) % 7;
        let html = '';

        for (let i = 0; i < leadingEmpty; i++) {
            html += '<div class="rounded-lg p-2.5 min-h-[68px] bg-[#FAF8F3] border border-transparent"></div>';
        }

        (data.tanggal || []).forEach(hari => {
            const avail = Boolean(hari.tersedia);
            const cls = avail
                ? 'bg-[#E8F5EC] border border-[#86C59A] text-[#1E6F43] hover:brightness-95 cursor-pointer'
                : 'bg-[#FDECEC] border border-[#E58D8D] text-[#C53030] cursor-not-allowed opacity-90';
            const disAttr = avail ? '' : 'disabled';
            html += `<button type="button" data-tanggal="${hari.tanggal}" data-tersedia="${avail ? '1' : '0'}" ${disAttr} class="cal-day rounded-lg p-2.5 min-h-[68px] flex flex-col justify-between text-left transition ${cls}">
                <span class="text-sm font-bold leading-none">${hari.hari}</span>
                <span class="text-[11px] font-medium leading-tight">${avail ? 'Tersedia' : 'Terisi'}</span>
            </button>`;
        });

        gridTanggal.innerHTML = html;
        bindKlikTanggal();
        tandaiTanggalDipilih();
    }

    if (selectKalender && selectForm) {
        selectKalender.addEventListener('change', () => {
            selectForm.value = selectKalender.value;
            nominalDiskonAktif = 0;
            if (pesanDiskon) pesanDiskon.textContent = '';
            sinkronKapasitasRumah();
            updateEstimasi();
            muatKalender();
        });

        selectForm.addEventListener('change', () => {
            selectKalender.value = selectForm.value;
            nominalDiskonAktif = 0;
            if (pesanDiskon) pesanDiskon.textContent = '';
            sinkronKapasitasRumah();
            updateEstimasi();
            muatKalender();
        });
    }

    document.getElementById('btnPrevBulan')?.addEventListener('click', () => {
        bulanAktif -= 1;
        if (bulanAktif < 1) {
            bulanAktif = 12;
            tahunAktif -= 1;
        }
        muatKalender();
    });

    document.getElementById('btnNextBulan')?.addEventListener('click', () => {
        bulanAktif += 1;
        if (bulanAktif > 12) {
            bulanAktif = 1;
            tahunAktif += 1;
        }
        muatKalender();
    });

    inputCi?.addEventListener('change', () => {
        nominalDiskonAktif = 0;
        if (pesanDiskon) pesanDiskon.textContent = '';
        tandaiTanggalDipilih();
        updateEstimasi();
    });

    inputCo?.addEventListener('change', () => {
        nominalDiskonAktif = 0;
        if (pesanDiskon) pesanDiskon.textContent = '';
        tandaiTanggalDipilih();
        updateEstimasi();
    });

    btnCekDiskon?.addEventListener('click', async () => {
        const kode = (inputKodeDiskon?.value || '').trim();
        if (!kode) {
            if (pesanDiskon) {
                pesanDiskon.className = 'mt-1.5 text-xs text-[#C53030]';
                pesanDiskon.textContent = 'Masukkan kode promo terlebih dahulu.';
            }
            return;
        }
        if (!inputCi?.value || !inputCo?.value) {
            if (pesanDiskon) {
                pesanDiskon.className = 'mt-1.5 text-xs text-[#C53030]';
                pesanDiskon.textContent = 'Pilih tanggal Check-In dan Check-Out terlebih dahulu.';
            }
            return;
        }

        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
        const res = await fetch(`{{ route('reservasi.cek-diskon') }}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json',
            },
            body: JSON.stringify({
                kode_diskon: kode,
                id_rumah: selectForm?.value,
                tanggal_ci: inputCi.value,
                tanggal_co: inputCo.value,
            }),
        });

        const data = await res.json();
        if (!res.ok || !data.valid) {
            nominalDiskonAktif = 0;
            if (pesanDiskon) {
                pesanDiskon.className = 'mt-1.5 text-xs text-[#C53030]';
                pesanDiskon.textContent = data.message || 'Kode promo tidak berlaku.';
            }
            updateEstimasi();
            return;
        }

        nominalDiskonAktif = Number(data.nominal_diskon || 0);
        if (pesanDiskon) {
            pesanDiskon.className = 'mt-1.5 text-xs text-[#1E6F43]';
            pesanDiskon.textContent = data.message || 'Kode promo diterapkan.';
        }
        updateEstimasi();
    });

    sinkronKapasitasRumah();
    bindKlikTanggal();
    tandaiTanggalDipilih();
    updateEstimasi();
})();
</script>
@endpush