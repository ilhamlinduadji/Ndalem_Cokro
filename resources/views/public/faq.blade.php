@extends('layouts.public')

@section('title', 'FAQ — Ndalem Cokro Guest House Banyuraden')

@section('content')
    {{-- Header Banner Hijau Gelap --}}
    <section class="bg-[#153126] text-white py-14 sm:py-16">
        <div class="max-w-4xl mx-auto px-6 text-center">
            <p class="text-xs font-semibold tracking-[0.22em] uppercase text-[#D6A844] mb-3">
                PUSAT BANTUAN
            </p>
            <h1 class="font-serif-display text-3xl sm:text-5xl font-bold leading-tight">
                Pertanyaan yang Sering Diajukan
            </h1>
            <p class="mt-4 text-sm sm:text-base text-white/80 leading-relaxed max-w-2xl mx-auto">
                Temukan jawaban cepat seputar pemesanan online, metode pembayaran Midtrans, fasilitas rumah, hingga ketentuan check-in di Guest House Ndalem Cokro.
            </p>
        </div>
    </section>

    {{-- Daftar Accordion FAQ per Kategori --}}
    <section class="bg-[#F6F3EA] py-14 sm:py-16">
        <div class="max-w-4xl mx-auto px-6 space-y-10">
            @foreach ($faqGroups as $groupIndex => $group)
                <div>
                    <h2 class="font-serif-display text-2xl font-bold text-[#24342B] mb-4 flex items-center gap-3">
                        <span class="inline-flex h-7 w-7 items-center justify-center rounded-full bg-[#26382E] text-xs font-sans font-bold text-[#D6A844]">
                            {{ $groupIndex + 1 }}
                        </span>
                        {{ $group['kategori'] }}
                    </h2>

                    <div class="space-y-3">
                        @foreach ($group['items'] as $itemIndex => $item)
                            @php
                                $panelId = 'faq-panel-' . $groupIndex . '-' . $itemIndex;
                                $isFirst = ($groupIndex === 0 && $itemIndex === 0);
                            @endphp

                            <div class="rounded-2xl border border-[#ECE7DA] bg-white overflow-hidden shadow-sm">
                                <button type="button"
                                        data-faq-toggle
                                        aria-expanded="{{ $isFirst ? 'true' : 'false' }}"
                                        aria-controls="{{ $panelId }}"
                                        class="w-full px-6 py-4.5 py-4 text-left flex items-center justify-between gap-4 hover:bg-[#FAF8F2] transition">
                                    <span class="text-sm sm:text-[15px] font-semibold text-[#24342B]">
                                        {{ $item['q'] }}
                                    </span>
                                    <span data-faq-icon
                                          class="inline-flex h-7 w-7 shrink-0 items-center justify-center rounded-full border border-[#D9D2C0] text-[#26382E] text-base font-bold transition-transform {{ $isFirst ? 'rotate-45 bg-[#26382E] text-white border-[#26382E]' : '' }}">
                                        +
                                    </span>
                                </button>

                                <div id="{{ $panelId }}"
                                     class="{{ $isFirst ? '' : 'hidden' }} px-6 pb-5 pt-1 text-sm leading-7 text-[#4B5851] border-t border-[#F2EFE6]">
                                    {{ $item['a'] }}
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach

            {{-- Kotak Bantuan WhatsApp --}}
            <div class="rounded-2xl bg-[#153126] text-white p-7 sm:p-9 flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
                <div>
                    <p class="text-xs font-semibold tracking-[0.2em] uppercase text-[#D6A844] mb-1.5">
                        MASIH ADA PERTANYAAN?
                    </p>
                    <h2 class="font-serif-display text-2xl font-bold">
                        Hubungi Pengelola Ndalem Cokro Langsung
                    </h2>
                    <p class="mt-2 text-xs sm:text-sm text-white/80 leading-relaxed max-w-xl">
                        Jika ada pertanyaan khusus terkait rombongan, permintaan extra bed, atau konfirmasi reservasi, tim kami siap membantu melalui WhatsApp.
                    </p>
                </div>

                <div class="flex flex-wrap gap-3 shrink-0">
                    <a href="{{ \Illuminate\Support\Facades\Route::has('reservasi.index') ? route('reservasi.index') : url('/reservasi') }}"
                       class="px-5 py-3 rounded-md border border-white/30 hover:bg-white/10 text-xs sm:text-sm font-semibold text-white transition">
                        Cek Kalender
                    </a>
                    <a href="https://wa.me/6281933625044?text={{ rawurlencode('Halo Ndalem Cokro, saya ingin bertanya lebih lanjut mengenai guest house.') }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="px-6 py-3 rounded-md bg-[#D6A844] hover:bg-[#C29534] text-xs sm:text-sm font-semibold text-white transition">
                        Tanya via WhatsApp
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
<script>
    document.querySelectorAll('[data-faq-toggle]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const targetId = btn.getAttribute('aria-controls');
            const panel = document.getElementById(targetId);
            const icon = btn.querySelector('[data-faq-icon]');
            if (!panel) return;

            const isOpen = btn.getAttribute('aria-expanded') === 'true';
            btn.setAttribute('aria-expanded', isOpen ? 'false' : 'true');
            panel.classList.toggle('hidden', isOpen);

            if (icon) {
                icon.classList.toggle('rotate-45', !isOpen);
                icon.classList.toggle('bg-[#26382E]', !isOpen);
                icon.classList.toggle('text-white', !isOpen);
                icon.classList.toggle('border-[#26382E]', !isOpen);
            }
        });
    });
</script>
@endpush