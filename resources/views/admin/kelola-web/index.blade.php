@extends('layouts.admin')

@section('title', 'Informasi Website')
@section('page-title', 'Informasi Website')

@section('content')
    <div class="page-intro">
        <div>
            <h2>Kelola informasi website</h2>
            <p>Pratinjau profil penginapan, konten beranda, foto, dan katalog unit beserta harga.</p>
        </div>
    </div>

    <div class="website-editor-layout">
        <section class="panel website-profile-panel">
            <div class="section-heading">
                <div>
                    <p class="eyebrow">KONTEN BERANDA</p>
                    <h2>Profil & konten beranda</h2>
                </div>
            </div>

            <div class="form-stack">
                <label for="website-name">Nama penginapan</label>
                <input class="website-readonly" id="website-name" type="text" value="Ndalem Cokro" readonly>

                <label for="website-headline">Judul utama</label>
                <textarea class="website-readonly" id="website-headline" rows="2" readonly>{{ $headline }}</textarea>

                <label for="website-description">Deskripsi singkat</label>
                <textarea class="website-readonly" id="website-description" rows="3" readonly>{{ $description }}</textarea>

                <div class="website-contact-grid">
                    <div class="form-stack">
                        <label for="website-location">Lokasi</label>
                        <input class="website-readonly" id="website-location" type="text" value="{{ $location }}" readonly>
                    </div>
                    <div class="form-stack">
                        <label for="website-whatsapp">WhatsApp bisnis</label>
                        <input class="website-readonly" id="website-whatsapp" type="text" value="Belum diatur" readonly>
                    </div>
                </div>

                <p class="helper-text">Data ditampilkan dari informasi yang sudah tersedia. Form simpan dan publikasi belum diaktifkan.</p>
            </div>
        </section>

        <section class="panel website-photo-panel">
            <div class="section-heading">
                <div>
                    <p class="eyebrow">GAMBAR BERANDA</p>
                    <h2>Foto beranda</h2>
                </div>
            </div>
            @if ($coverImageUrl)
                <img class="website-cover-image" src="{{ $coverImageUrl }}" alt="Foto beranda Ndalem Cokro">
            @else
                <div class="website-cover-placeholder">
                    <span>Foto beranda belum tersedia</span>
                </div>
            @endif
            <div class="website-photo-caption">
                <strong>Foto saat ini</strong>
                <p>Gunakan foto lanskap dengan tampilan depan penginapan yang jelas.</p>
            </div>
            <button class="button button-outline button-wide" type="button" disabled>Ganti foto</button>
            <p class="helper-text">Perubahan foto akan tersedia setelah fitur penyuntingan diaktifkan.</p>
        </section>
    </div>

    <section class="panel website-prices-panel">
        <div class="section-heading">
            <div>
                <p class="eyebrow">KATALOG PENGINAPAN</p>
                <h2>Unit & harga per malam</h2>
            </div>
        </div>
        @if ($houses->isEmpty())
            <p class="empty-copy">Belum ada unit aktif untuk ditampilkan.</p>
        @else
            <div class="website-prices-grid">
                @foreach ($houses as $house)
                    <article class="website-price-item">
                        <div>
                            <span>{{ $house->nama_rumah }}</span>
                            <strong>Rp {{ number_format((float) $house->harga_per_malam, 0, ',', '.') }}</strong>
                        </div>
                        <button class="button button-outline button-small" type="button" disabled>Ubah</button>
                    </article>
                @endforeach
            </div>
        @endif
    </section>

    <div class="website-actions">
        <button class="button button-outline" type="button" disabled>Simpan draf</button>
        <button class="button button-primary" type="button" disabled>Publikasikan</button>
    </div>
@endsection
