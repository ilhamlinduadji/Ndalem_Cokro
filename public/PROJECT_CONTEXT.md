# PROJECT CONTEXT — Sistem Informasi Guest House Ndalem Cokro

File ini adalah acuan tunggal (Single Source of Truth) untuk seluruh anggota tim dan asisten AI agar struktur kode, database, route, dan aturan bisnis tetap 100% sinkron.

---

## 1. Identitas Proyek & Tim (Gamping Tech)
- **Nama Aplikasi:** Sistem Informasi Website Guest House "Ndalem Cokro"
- **Repositori GitHub:** `https://github.com/ilhamlinduadji/Ndalem_Cokro`
- **Tech Stack:** Laravel 13, PHP 8.3+, Laragon, MySQL, Blade/Frontend Responsif
- **Nama Database Lokal:** `db_ndalem_cokro`
- **Integrasi Eksternal:** Google OAuth (`laravel/socialite`), Midtrans Payment Gateway (Snap API + Webhook), WhatsApp URL Scheme & Email Notifikasi

### Pembagian Tugas, Branch, & Wilayah File (Anti Merge Conflict)
| Anggota | Peran & Fokus Fitur | Branch Git | Controller (`app/Http/Controllers/`) | Folder View (`resources/views/`) |
| :--- | :--- | :--- | :--- | :--- |
| **Ilham** (`24.12.3191`) | PM, UI Designer — Login Admin, Dashboard Admin, Kelola Web (Rumah, Fasilitas, Info Web, Diskon), Homepage | `fitur-admin-ilham` | `AdminAuthController`, `DashboardController`, `KelolaWebController`, `HomepageController` | `views/admin/dashboard/`, `views/admin/kelola-web/`, `views/public/` |
| **Arif** (`24.12.3190`) | Analyst, DB Designer — Kalender & Ketersediaan Rumah (Admin & User), Form Reservasi | `fitur-kalender-reservasi-arif` | `KalenderController`, `ReservasiController` | `views/admin/kalender/`, `views/public/reservasi/` |
| **Faruq** (`24.12.3200`) | Web Programmer, Analyst — Kelola Pemesanan & Pembayaran (Admin & User), Integrasi Midtrans & Webhook | `fitur-pembayaran-faruq` | `PemesananController`, `PembayaranController`, `MidtransWebhookController` | `views/admin/pemesanan/`, `views/public/pembayaran/` |

**Aturan `routes/web.php`:**
Setiap anggota hanya menulis route di bawah blok komentar namanya masing-masing (`// === ROUTE ILHAM ===`, `// === ROUTE ARIF ===`, `// === ROUTE FARUQ ===`).

---

## 2. Struktur Database Final (`db_ndalem_cokro` — 12 Tabel, 15 Relasi 1:N)

Seluruh nama tabel dan kolom menggunakan `snake_case`. Primary Key mengikuti format `id_<tabel>` (bukan `id`).

1. **`admin`**
   - `id_admin` (BIGINT PK), `username` VARCHAR(50) UNIQUE, `password` VARCHAR(255), `email` VARCHAR(100) UNIQUE, `role` VARCHAR(30) DEFAULT `'staff'`
2. **`penyewa`**
   - `id_penyewa` (BIGINT PK), `nama` VARCHAR(100), `email` VARCHAR(100) UNIQUE, `no_hp` VARCHAR(20) NULL, `alamat` TEXT NULL, `google_id` VARCHAR(255) UNIQUE
   - *Catatan:* Tidak ada kolom `password` (login penyewa khusus Google OAuth).
3. **`rumah`**
   - `id_rumah` (BIGINT PK), `id_admin` (FK -> `admin`), `nama_rumah` VARCHAR(100), `harga_per_malam` DECIMAL(12,2), `kapasitas_tamu` INT, `status_aktif` BOOLEAN DEFAULT `true`, `foto_utama` VARCHAR(255), `deskripsi` TEXT NULL
4. **`fasilitas`**
   - `id_fasilitas` (BIGINT PK), `id_admin` (FK -> `admin`), `nama_fasilitas` VARCHAR(100) UNIQUE
5. **`diskon`**
   - `id_diskon` (BIGINT PK), `id_admin` (FK -> `admin`), `kode_diskon` VARCHAR(50) UNIQUE NULL, `nama_diskon` VARCHAR(100), `tipe_diskon` ENUM(`'Persen'`, `'Nominal'`), `nilai_potongan` DECIMAL(12,2), `status_aktif` BOOLEAN DEFAULT `true`, `tanggal_mulai` DATE, `tanggal_selesai` DATE
6. **`informasi_web`**
   - `id_informasi` (BIGINT PK), `id_admin` (FK -> `admin`), `kode_halaman` VARCHAR(50) UNIQUE, `judul_halaman` VARCHAR(100), `konten_halaman` TEXT, `gambar` VARCHAR(255) NULL, `waktu_perubahan` DATETIME
7. **`foto_rumah`**
   - `id_foto` (BIGINT PK), `id_rumah` (FK -> `rumah`, cascade delete), `url_foto` VARCHAR(255), `keterangan` VARCHAR(150) NULL
8. **`detail_fasilitas`** *(Pivot pemecah M:N rumah & fasilitas)*
   - `id_detail_fasilitas` (BIGINT PK), `id_rumah` (FK -> `rumah`), `id_fasilitas` (FK -> `fasilitas`), UNIQUE(`id_rumah`, `id_fasilitas`)
9. **`blokir_jadwal`** *(Penutupan tanggal manual oleh admin)*
   - `id_blokir` (BIGINT PK), `id_rumah` (FK -> `rumah`), `id_admin` (FK -> `admin`), `tanggal_mulai` DATE, `tanggal_selesai` DATE, `alasan_blokir` TEXT
10. **`reservasi`** *(Single Source of Truth jadwal terisi oleh penyewa)*
    - `id_reservasi` (BIGINT PK), `id_penyewa` (FK -> `penyewa`), `id_rumah` (FK -> `rumah`), `id_diskon` (FK -> `diskon`, NULLABLE), `id_admin` (FK -> `admin`, NULLABLE), `kode_booking` VARCHAR(50) UNIQUE, `tanggal_ci` DATE, `tanggal_co` DATE, `jumlah_tamu` INT, `total_bayar` DECIMAL(12,2), `harga_per_malam_snapshot` DECIMAL(12,2), `nominal_diskon_snapshot` DECIMAL(12,2) DEFAULT `0`, `status_reservasi` ENUM(`'Pending'`, `'Lunas'`, `'Batal'`) DEFAULT `'Pending'`, `created_at` TIMESTAMP
11. **`pembayaran`** *(Relasi 1:N dari reservasi untuk mendukung retry payment Midtrans)*
    - `id_pembayaran` (BIGINT PK), `id_reservasi` (FK -> `reservasi`), `order_id_midtrans` VARCHAR(100) UNIQUE, `jumlah_bayar` DECIMAL(12,2), `metode_pembayaran` VARCHAR(50) NULL, `status_bayar` ENUM(`'pending'`, `'settlement'`, `'expire'`, `'cancel'`) DEFAULT `'pending'`, `waktu_transaksi` DATETIME NULL, `expired_at` DATETIME, `snap_token` VARCHAR(255) NULL
12. **`log_midtrans`** *(Riwayat webhook asinkron Midtrans)*
    - `id_log` (BIGINT PK), `id_pembayaran` (FK -> `pembayaran`), `transaction_id_midtrans` VARCHAR(100) NULL, `status_notifikasi` VARCHAR(50), `payload_response` JSON, `waktu_diterima` DATETIME

---

## 3. Konvensi Model Eloquent (`app/Models/`)
- Seluruh 12 Model sudah dibuat: `Admin`, `Penyewa`, `Rumah`, `Fasilitas`, `Diskon`, `InformasiWeb`, `FotoRumah`, `DetailFasilitas`, `BlokirJadwal`, `Reservasi`, `Pembayaran`, `LogMidtrans`.
- `Admin` dan `Penyewa` mewarisi `Illuminate\Foundation\Auth\User as Authenticatable`.
- Seluruh model menonaktifkan `$timestamps = false`, **kecuali** `Reservasi` yang memakai `const UPDATED_AT = null;` (hanya `created_at`).
- Relasi utama:
  - `Rumah` ↔ `Fasilitas`: `belongsToMany` via `detail_fasilitas`
  - `Rumah` → `fotoRumah`, `blokirJadwal`, `reservasi` (`hasMany`)
  - `Reservasi` → `pembayaran` (`hasMany`); `Pembayaran` → `logMidtrans` (`hasMany`)

---

## 4. Aturan Bisnis & Validasi Wajib (Sesuai SRS)
1. **Unit Sewa:** Penyewaan dihitung **per rumah** (bukan per kamar satuan).
2. **Autentikasi Dual-Actor:**
   - **Calon Penyewa:** Bebas melihat Homepage/informasi tanpa login; **wajib login Google** untuk reservasi dan mendapatkan promo member.
   - **Admin:** Wajib login (username/email + password `bcrypt`) untuk mengakses Admin Portal; mendukung fitur **Reset Password** via email.
3. **Kalender Ketersediaan (Single Source of Truth):**
   - Ketersediaan real-time dihitung dengan *overlap query* gabungan dari `reservasi` aktif (`status_reservasi = 'Lunas'` atau `'Pending'` yang belum kedaluwarsa) dan `blokir_jadwal`.
   - Jumlah tamu pada form reservasi tidak boleh melebihi `rumah.kapasitas_tamu`.
4. **Integritas Harga (Snapshot):**
   - Setiap kali reservasi dibuat, wajib menyimpan `harga_per_malam_snapshot` dan `nominal_diskon_snapshot` agar perubahan harga/promo di masa depan tidak merusak data transaksi lama.
5. **Alur Midtrans & Webhook:**
   - Satu `reservasi` dapat memiliki lebih dari satu baris `pembayaran` (jika transaksi sebelumnya `expire`/`cancel` lalu user mencoba bayar ulang dengan `order_id_midtrans` baru).
   - Webhook Midtrans wajib memverifikasi *signature key* dan mencocokkan `gross_amount` dengan `pembayaran.jumlah_bayar`, mencatat payload mentah ke `log_midtrans`, lalu memperbarui `pembayaran.status_bayar` dan `reservasi.status_reservasi` (`settlement` → `Lunas`, `expire`/`cancel` → `Batal`).
6. **Upload Gambar:** Format hanya `.jpg`, `.jpeg`, `.png` dengan ukuran maksimal **2 MB**.
7. **Scope yang Ditiadakan:** Tidak ada fitur *The Guestbook* / ulasan dan tidak ada tabel `log_pengunjung` (statistik Dashboard Admin dihitung langsung via query agregasi `COUNT`/`SUM` dari `reservasi` dan `pembayaran`).

---

## 5. Data Seeder Default (`php artisan migrate --seed`)
- **Admin:** username `admin` | email `admin@ndalemcokro.com` | password `password123`
- **Penyewa Dummy:** `budi@example.com`
- **Unit Rumah:** Ndalem Cokro Utama (`Rp850.000/malam`, 8 tamu) & Paviliun Cokro (`Rp450.000/malam`, 4 tamu)
- **Kode Diskon:** `MEMBER10` (Persen, 10%)