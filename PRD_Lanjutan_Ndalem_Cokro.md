# PRD Lanjutan — Sistem Informasi Guest House Ndalem Cokro

**Jenis dokumen:** Laporan progres dan Product Requirements Document lanjutan  
**Tanggal snapshot:** 19 Desember 2026  
**Acuan kode:** branch `fitur-admin-ilham`, commit `6f8b4f5` (`Update 15/12/26`)  
**Acuan kebutuhan:** `public/PROJECT_CONTEXT.md` dan permintaan homepage publik pada percakapan proyek

---

## 1. Ringkasan Eksekutif

Pengembangan terbaru berfokus pada portal admin: autentikasi admin, ringkasan dashboard, kalender ketersediaan, daftar/detail reservasi, daftar/detail pembayaran, dan halaman informasi website. Beberapa fitur operasional admin sudah memiliki alur baca dan aksi dasar, khususnya pengelolaan penutupan kalender dan pembatalan reservasi yang masih memenuhi syarat.

Namun snapshot branch yang diperiksa **belum memuat homepage publik**: route `/` saat ini mengarahkan pengguna ke `/admin/login`, dan `HomepageController` serta view `public/home.blade.php` tidak ditemukan. Halaman Informasi Website juga saat ini hanya memiliki route GET; kemampuan untuk menyimpan perubahan konten atau mengunggah gambar belum tersedia pada route/controller yang diperiksa.

Dokumen ini mencatat capaian terverifikasi, batasan, serta kebutuhan prioritas untuk sprint berikutnya. Fitur yang belum terlihat di kode ditulis sebagai kebutuhan lanjutan, bukan sebagai fitur selesai.

## 2. Kondisi Proyek Saat Snapshot

- **Branch aktif:** `fitur-admin-ilham`.
- **Commit terbaru:** `6f8b4f5` — `Update 15/12/26`.
- **Framework/runtime:** Laravel, PHP 8.3.
- **Database acuan:** MySQL, sesuai `PROJECT_CONTEXT.md`.
- **Batasan pekerjaan sebelumnya:** homepage dikerjakan terpisah dari branch fitur admin; integrasi Midtrans ditahan sampai ada keputusan/konfigurasi manual dari pemilik proyek.
- **Catatan repository:** `git status` menampilkan sejumlah file terhapus di jalur bertingkat `Ndalem-Cokro/...`. Perubahan tersebut tidak diperiksa atau diubah dalam penyusunan laporan ini dan perlu dikonfirmasi sebelum commit atau merge.

### Hasil pemeriksaan tes

Perintah `php artisan test --compact` menemukan **18 tes: 2 passed dan 16 errors**. Keenam belas error terjadi saat penyiapan database tes karena driver `sqlite` tidak tersedia (`could not find driver`), bukan karena assertion fitur gagal. Tes perlu diulang setelah ekstensi PDO SQLite diaktifkan atau setelah konfigurasi database tes disesuaikan dengan lingkungan proyek.

## 3. Capaian Terverifikasi

| Area | Kondisi pada branch yang diperiksa |
|---|---|
| Login admin | Tersedia login menggunakan username atau email, logout, pembatasan percobaan login, dan proteksi halaman admin dengan guard admin. |
| Dashboard admin | Menampilkan agregasi reservasi dan pendapatan bulan berjalan, jumlah unit aktif/terisi, pembayaran pending, dan reservasi terbaru. |
| Kalender admin | Menampilkan kalender bulanan; admin dapat membuka atau menutup tanggal/rentang untuk semua unit aktif. Validasi mencegah tanggal lampau dan benturan dengan reservasi atau blokir lain. |
| Reservasi admin | Tersedia daftar dengan pencarian/filter, detail reservasi, status masa inap, serta pembatalan terbatas pada reservasi pending tanpa pembayaran pending/settlement. |
| Pembayaran admin | Tersedia daftar/detail pembayaran, filter/pencarian, ringkasan status settlement, dan riwayat log Midtrans yang tersimpan. |
| Informasi website admin | Tersedia halaman untuk melihat informasi homepage/lokasi serta unit aktif dan harga. Pada route/controller yang diperiksa belum ada endpoint penyimpanan atau upload. |
| Homepage publik | Belum tersedia pada snapshot branch ini. Route `/` masih redirect ke login admin. |
| Tes otomatis | Ada feature tests untuk area admin, tetapi sebagian besar belum dapat dieksekusi di lingkungan saat ini karena driver SQLite hilang. |

### Detail perilaku kalender yang sudah tercakup

- Penutupan tanggal dapat memakai rentang harian atau rentang bulan.
- Pilihan unit kalender dibatasi pada semua unit aktif.
- Alasan kosong memakai nilai default yang sesuai status buka/tutup.
- Jadwal yang bertabrakan dengan reservasi aktif tidak dapat ditutup.
- Pending yang pembayaran gateway-nya telah kedaluwarsa tidak lagi menahan tanggal.

## 4. Tujuan Produk Lanjutan

Menyediakan alur utuh bagi calon penyewa untuk menemukan informasi penginapan, memeriksa ketersediaan rumah, membuat reservasi, dan menyelesaikan pembayaran; sekaligus memberi admin sarana untuk memperbarui konten dan mengelola operasi harian tanpa mengubah data transaksi yang sudah terjadi.

## 5. Ruang Lingkup Sprint Berikutnya

### P0 — Homepage publik

**Pengguna:** calon penyewa yang belum login.  
**Kebutuhan:** melihat profil, unit, fasilitas, lokasi, kontak, dan jalur menuju pemeriksaan jadwal.

**Persyaratan:**

1. Implementasikan homepage pada branch homepage yang disepakati (`fitur-homepage-ilham`), tanpa mencampur perubahan dengan branch admin.
2. Gunakan layout publik yang sudah ada dan jangan membuat ulang navbar/header.
3. Sajikan hero, fasilitas unggulan, katalog rumah aktif, bagian tentang/lokasi, tautan peta, dan kontak WhatsApp sesuai acuan desain yang diberikan.
4. Ambil judul, deskripsi, gambar, dan data rumah dari database; gunakan fallback yang layak jika konten/gambar kosong.
5. Tampilkan harga dengan format rupiah dan ringkasan fasilitas dari relasi rumah-fasilitas.
6. Sediakan CTA ke kalender/reservasi dengan fallback aman jika route penyewa belum tersedia.
7. Jangan menambahkan fitur ulasan/“The Guestbook” atau tabel statistik pengunjung.

**Kriteria penerimaan:**

- `GET /` menampilkan homepage publik untuk pengguna guest dan tidak mengarahkan ke login admin.
- Hanya rumah aktif yang ditampilkan; setiap kartu memiliki nama, harga, fasilitas/deskripsi, dan CTA.
- Konten fallback tetap ditampilkan saat informasi atau gambar belum diisi.
- Tampilan mengikuti layout publik dan desain yang telah disepakati, termasuk responsivitas desktop/mobile.
- Tes feature memverifikasi respons homepage, konten dinamis, filter rumah aktif, dan kondisi fallback.

### P0 — Simpan konten informasi website dan unggah gambar

**Pengguna:** admin berwenang.  
**Kebutuhan:** mengubah konten yang benar-benar ditampilkan di homepage tanpa mengedit kode.

**Persyaratan:**

1. Tambahkan aksi simpan untuk informasi homepage, tentang, dan lokasi; pertahankan identitas halaman (`kode_halaman`) yang sudah ada.
2. Validasi input teks sesuai batas kolom database.
3. Izinkan upload `.jpg`, `.jpeg`, dan `.png` maksimal 2 MB; tolak file lain dan ukuran berlebih dengan pesan validasi yang jelas.
4. Simpan file pada storage publik yang sesuai dan tampilkan kembali gambar setelah tersimpan.
5. Jangan menghapus gambar lama sebelum file baru berhasil disimpan.
6. Lindungi seluruh aksi perubahan dengan autentikasi admin dan validasi server-side.

**Kriteria penerimaan:**

- Admin dapat menyimpan perubahan; halaman tampil dengan nilai baru setelah redirect/refresh.
- File valid tersimpan dan dapat ditampilkan; file tidak valid tidak mengubah konten atau gambar yang sudah ada.
- Pengguna tanpa autentikasi admin tidak dapat menyimpan perubahan.
- Tes mencakup penyimpanan teks, upload valid, batas ukuran/format, dan kegagalan validasi.

### P1 — Pengelolaan katalog rumah dan fasilitas

Lengkapi alur tambah, ubah, dan nonaktifkan rumah serta relasi fasilitas. Data transaksi lama harus tetap konsisten; harga baru tidak boleh mengubah `harga_per_malam_snapshot` pada reservasi yang sudah dibuat. Hindari penghapusan permanen rumah yang masih memiliki histori reservasi.

**Kriteria penerimaan:**

- Perubahan data rumah/fasilitas tersimpan dan tercermin di homepage serta halaman admin.
- Rumah nonaktif tidak muncul di katalog publik dan tidak tersedia untuk reservasi baru.
- Riwayat reservasi tetap dapat dibaca meskipun rumah sudah dinonaktifkan.

### P1 — Alur penyewa: autentikasi, kalender, dan reservasi

Implementasikan atau integrasikan alur publik sesuai pembagian tanggung jawab proyek:

1. Pengunjung dapat melihat homepage dan katalog tanpa login.
2. Penyewa wajib login Google sebelum membuat reservasi.
3. Kalender publik menggunakan satu sumber ketersediaan: reservasi aktif dan `blokir_jadwal`.
4. Validasi kapasitas tamu tidak melebihi `rumah.kapasitas_tamu`.
5. Reservasi menyimpan snapshot harga dan diskon.
6. Validasi tanggal, benturan jadwal, dan status pembayaran dilakukan di server.

### P1/P2 — Pembayaran

Halaman admin saat ini menampilkan pembayaran dan log; jangan menganggap gateway sudah siap produksi. Integrasi Midtrans tetap **ditunda sampai pemilik proyek memberikan persetujuan dan konfigurasi manual**.

Sebelum aktivasi gateway, pastikan rancangan mencakup:

- pembuatan transaksi dan identitas order yang unik untuk setiap percobaan bayar;
- verifikasi signature webhook dan kecocokan nominal;
- pencatatan notifikasi serta penanganan notifikasi berulang secara idempoten;
- perubahan status pembayaran/reservasi yang konsisten;
- retry setelah transaksi `expire`/`cancel`;
- prosedur refund terpisah untuk transaksi settlement.

## 6. Aturan Bisnis yang Wajib Dipertahankan

1. Unit sewa adalah satu rumah, bukan kamar individual.
2. Ketersediaan ditentukan oleh overlap `reservasi` aktif dan `blokir_jadwal`.
3. Reservasi `Pending` hanya menahan ketersediaan selama pembayaran terkait masih aktif/belum kedaluwarsa.
4. Harga dan potongan pada transaksi disimpan sebagai snapshot.
5. Satu reservasi dapat memiliki beberapa percobaan pembayaran.
6. Login admin terpisah dari login penyewa; halaman publik dapat dilihat tanpa login.
7. Gambar yang diunggah dibatasi pada JPG/JPEG/PNG dengan ukuran maksimal 2 MB.
8. Tidak ada fitur ulasan tamu dan tidak ada tabel `log_pengunjung`.

## 7. Di Luar Ruang Lingkup

- Mengubah atau menggabungkan branch secara otomatis.
- Mengaktifkan transaksi Midtrans produksi sebelum ada persetujuan/konfigurasi.
- Membuat fitur guestbook/ulasan.
- Mengubah skema database tanpa kebutuhan dan persetujuan yang jelas.
- Mengubah tampilan halaman admin yang tidak berkaitan langsung dengan kebutuhan sprint.

## 8. Prioritas dan Urutan Implementasi

1. **P0:** pastikan branch homepage yang benar aktif; implementasikan homepage publik dan tes dasarnya.
2. **P0:** lengkapi aksi simpan konten dan upload di Informasi Website agar konten homepage dapat dikelola admin.
3. **P0:** aktifkan driver SQLite untuk tes lokal/CI dan jalankan ulang seluruh feature tests.
4. **P1:** lengkapi katalog rumah/fasilitas dan integrasikan kalender publik dengan sumber ketersediaan yang sama.
5. **P1:** implementasikan autentikasi Google serta form dan validasi reservasi.
6. **P2:** lanjutkan pembayaran gateway setelah kredensial, environment, dan persetujuan manual tersedia.

## 9. Risiko dan Ketergantungan

| Risiko/ketergantungan | Dampak | Tindak lanjut |
|---|---|---|
| Branch aktif saat snapshot adalah `fitur-admin-ilham`, bukan branch homepage | Perubahan homepage berisiko masuk ke branch yang salah | Konfirmasi dan pindah secara aman ke branch homepage sebelum implementasi. |
| `PDO SQLite` tidak tersedia pada PHP aktif | Feature tests gagal sebelum memvalidasi perilaku aplikasi | Aktifkan ekstensi SQLite untuk PHP/Laragon atau gunakan konfigurasi test database yang disepakati. |
| Perubahan konten website belum memiliki route penyimpanan | Admin belum dapat menerbitkan perubahan dari halaman informasi | Tambahkan endpoint update tervalidasi dan tes akses/upload. |
| Midtrans memerlukan konfigurasi dan verifikasi eksternal | Pembayaran produksi tidak dapat diuji dengan aman | Tahan integrasi produksi sampai konfigurasi dan persetujuan tersedia. |
| Status Git menunjukkan file terhapus di `Ndalem-Cokro/...` | Risiko membawa penghapusan tidak disengaja ke commit | Tinjau status dan pastikan apakah penghapusan tersebut memang disengaja sebelum commit. |

## 10. Definisi Selesai (Definition of Done)

- Implementasi berada di branch dan area route yang sesuai pembagian tugas.
- Validasi server-side dan otorisasi tersedia untuk setiap aksi tulis.
- Data homepage berasal dari database dengan fallback yang diuji.
- Tampilan responsif dan tidak merusak layout publik yang sudah ada.
- Feature tests terkait berjalan lulus pada lingkungan yang memiliki driver database tes.
- Tidak ada rahasia/kredensial gateway di repository.
- Perubahan Git yang tidak terkait sudah ditinjau sebelum commit atau merge.

## 11. Referensi Implementasi Snapshot

- `routes/web.php`: route homepage belum ada; `/` masih redirect ke `/admin/login`.
- `app/Http/Controllers/DashboardController.php`: agregasi dashboard admin.
- `app/Http/Controllers/KalenderController.php`: pembacaan kalender dan aksi buka/tutup jadwal.
- `app/Http/Controllers/PemesananController.php`: pencarian, detail, dan pembatalan reservasi.
- `app/Http/Controllers/PembayaranController.php`: daftar dan detail pembayaran.
- `app/Http/Controllers/KelolaWebController.php`: pembacaan informasi website dan katalog unit aktif.
- `tests/Feature/AdminPortalTest.php`: feature tests portal admin.
- `public/PROJECT_CONTEXT.md`: skema data, aturan bisnis, pembagian tugas, dan batasan proyek.

---

**Catatan:** Dokumen ini merupakan baseline lanjutan berdasarkan branch/commit yang sedang diperiksa pada tanggal snapshot. Perbarui status tiap kebutuhan setelah branch target dan kondisi repository dikonfirmasi.
