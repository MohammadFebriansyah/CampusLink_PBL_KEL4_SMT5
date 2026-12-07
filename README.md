# CampusLink

Platform informasi karier, pengembangan diri, dan direktori talenta khusus sivitas akademika **Politeknik Negeri Malang (Polinema)** yang menghubungkan **Mahasiswa**, **Dosen**, **Mitra Industri**, dan **Admin**.

Dibangun sebagai proyek **Project Based Learning (PBL) Semester 5 — Kelompok 4**.

---

## Daftar Isi

- [Fitur Utama](#-fitur-utama)
- [Tech Stack](#-tech-stack)
- [Struktur Proyek](#-struktur-proyek)
- [Prasyarat](#-prasyarat)
- [Instalasi & Menjalankan Secara Lokal](#-instalasi--menjalankan-secara-lokal)
- [Akun Contoh (Development)](#-akun-contoh-development)
- [Pengujian & Kualitas Kode](#-pengujian--kualitas-kode)
- [Dokumentasi Tambahan](#-dokumentasi-tambahan)

---

## Fitur Utama

### Autentikasi & Keamanan
- **Registrasi Email + Verifikasi OTP**: Pendaftaran mahasiswa, dosen, dan mitra dengan validasi domain kampus (`@student.polinema.ac.id` untuk mahasiswa, `@polinema.ac.id` untuk dosen) serta pembatasan pengiriman kode OTP per email dan per IP.
- **Login & Google SSO**: Autentikasi berbasis Laravel Fortify dan Google OAuth (Laravel Socialite) beserta alur pelengkapan profil setelah login Google.
- **Kontrol Akses Peran (RBAC)**: Middleware `EnsureRole` memastikan setiap rute hanya dapat diakses oleh peran yang berhak serta akun aktif/terverifikasi.
- **Security Headers & Structured Logging**: Perlindungan header HTTP (`SecurityHeaders`), pembatasan panjang parameter ID route (`[0-9]{1,18}`), pelacakan Request ID (`X-Request-ID`), dan pencatatan log JSON terstruktur.

### Mahasiswa
- **Portal Informasi**: Menjelajahi, mencari, dan melihat detail lowongan **Magang**, **Lomba**, dan **Beasiswa**.
- **Pendaftaran Kegiatan (`/kegiatan-saya`)**: Mendaftar kegiatan internal CampusLink dengan unggah CV (atau melalui tautan eksternal sesuai cara daftar kegiatan) serta membatalkan/memantau status pendaftaran.
- **Pengajuan Bimbingan**: Mengajukan bimbingan magang atau lomba kepada dosen pembimbing beserta unggah bukti penerimaan.
- **Profil & Riwayat Portofolio (`/profil`)**: Mengelola bio, foto profil, keahlian, serta riwayat sertifikasi, pelatihan, proyek, dan pencapaian.
- **Direktori Kampus (`/direktori`)**: Mencari profil mahasiswa dan dosen berdasarkan program studi, keahlian, dan filter terkait.

### Dosen
- **Dasbor & Profil Pembimbing**: Mengelola profil, keahlian, serta status kesediaan membimbing magang dan/atau lomba.
- **Manajemen Bimbingan (`/bimbingan`)**: Melihat pengajuan bimbingan mahasiswa, memeriksa bukti penerimaan, serta menyetujui atau menolak pengajuan.
- **Akses Direktori & Informasi**: Mengakses daftar informasi magang, lomba, beasiswa, dan direktori warga kampus.

### Mitra Industri
- **Verifikasi Mitra**: Akun mitra baru ditinjau dan disetujui terlebih dahulu oleh admin sebelum mengelola informasi di platform.
- **Dasbor & Profil Organisasi (`/mitra/profil`)**: Mengelola informasi profil organisasi/perusahaan.
- **Kelola Informasi (`/mitra/{kategori}`)**: Membuat, mengubah, dan menghapus publikasi magang, lomba, dan beasiswa milik mitra.
- **Peninjauan Pendaftar (`/mitra/pendaftar`)**: Memeriksa daftar pelamar, mengunduh/melihat CV pendaftar, serta menerima atau menolak pendaftaran.

### Admin
- **Dasbor Admin (`/admin`)**: Ringkasan data pengguna, mitra, informasi, dan aktivitas platform.
- **Verifikasi Mitra (`/admin/mitra`)**: Menyetujui atau menolak pendaftaran mitra industri.
- **Manajemen Pengguna (`/admin/pengguna`)**: Melihat detail, mengubah data pengguna, mengaktifkan/menonaktifkan akun, serta menyembunyikan/menampilkan profil di direktori.
- **Kelola & Moderasi Informasi (`/admin/{kategori}`)**: Membuat informasi kegiatan kampus, memperbarui, menghapus, serta menyembunyikan/menampilkan publikasi.
- **Peninjauan Pendaftar Kampus (`/admin/pendaftar`)** & **Master Keahlian (`/admin/keahlian`)**.

---

## Tech Stack

| Lapisan | Teknologi |
|---|---|
| **Backend** | PHP `^8.3`, Laravel Framework `^13.17` |
| **Autentikasi** | Laravel Fortify `^1.41`, Laravel Socialite `^5.31` |
| **Frontend** | Blade Templates, Tailwind CSS `^4.0`, Alpine.js `^3.17.4`, Vite `^8.0` |
| **Database** | PostgreSQL / Supabase (dengan migrasi RLS), SQLite `:memory:` (testing) |
| **Testing & Linting** | PHPUnit `^12.5.12`, Laravel Pint `^1.27` |

---

## Struktur Proyek

```text
├── app/
│   ├── Http/
│   │   ├── Controllers/     # Controller fitur (Auth, Informasi, Direktori, Bimbingan, Mitra, Admin)
│   │   ├── Middleware/      # EnsureRole, SecurityHeaders, IdPermintaan, CatatGalatHttp
│   │   └── Requests/        # FormRequest validasi input berbahasa Indonesia
│   ├── Logging/             # Formatter JSON dan sanitasi data sensitif log
│   ├── Models/              # User, Mahasiswa, Dosen, Mitra, Magang, Lomba, Beasiswa, dll.
│   └── Support/             # Helper domain (Kampus, Informasi, Cari, Akses)
├── config/
│   └── kampus.php           # Konfigurasi domain email kampus, jurusan/prodi, batas OTP IP
├── database/
│   ├── migrations/          # Skema tabel & Row Level Security (RLS) PostgreSQL
│   └── seeders/             # PenggunaSeeder, KeahlianSeeder, InformasiSeeder
├── docs/
│   └── LOGGING.md           # Panduan pencatatan error & logging JSON produksi
├── lang/id/                 # Pesan validasi berbahasa Indonesia
├── resources/views/         # Tampilan Blade (auth, dasbor, direktori, informasi, mitra, admin)
├── routes/web.php           # Definisi rute web & pengelompokan middleware peran
├── tests/                   # Pengujian Feature & Unit PHPUnit
└── SERAH-TERIMA.md          # Checklist produksi, batasan sistem, dan catatan teknis
```

---

## Prasyarat

- **PHP >= 8.3** dengan ekstensi `pdo_pgsql`, `mbstring`, `gd`, `intl`, `zip` (serta `pdo_sqlite` untuk menjalankan test)
- **Composer**
- **Node.js >= 20** dan **npm**
- **PostgreSQL / Supabase** (atau database yang dikonfigurasi di `.env`)

---

## Instalasi & Menjalankan Secara Lokal

1. **Clone repositori dan masuk ke direktori proyek**
   ```bash
   git clone https://github.com/MohammadFebriansyah/CampusLink_PBL_KEL4_SMT5.git
   cd CampusLink_PBL_KEL4_SMT5
   ```

2. **Install dependensi backend dan frontend**
   ```bash
   composer install
   npm install
   npm run build
   ```

3. **Salin berkas environment dan buat `APP_KEY`**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Konfigurasi `.env`**
   Sesuaikan variabel berikut pada `.env`:
   - **Database (`DB_*`)**: Koneksi PostgreSQL / Supabase (`DB_CONNECTION=pgsql`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`, `DB_SSLMODE=require`).
   - **Google SSO (`GOOGLE_*`)**: `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET`, dan `GOOGLE_REDIRECT_URI` (misalnya `http://localhost:8000/auth/google/callback`).
   - **Email / OTP (`MAIL_*`)**: Konfigurasi SMTP untuk pengiriman kode OTP pendaftaran.

5. **Jalankan migrasi & seeder (khusus lingkungan pengembangan)**
   > **Perhatian:** Jangan menjalankan `--seed` di lingkungan produksi karena akan membuat akun contoh dengan kata sandi bawaan.
   ```bash
   php artisan migrate --seed
   php artisan storage:link
   ```

6. **Jalankan aplikasi**
   ```bash
   php artisan serve
   ```
   Akses aplikasi di **http://localhost:8000** (gunakan `localhost`, bukan `127.0.0.1`, agar sesuai dengan redirect URI Google SSO).

   Jika sedang mengubah tampilan CSS/JS dan ingin hot-reload, jalankan di terminal terpisah:
   ```bash
   npm run dev
   ```

---

## Akun Contoh (Development)

Jika menjalankan `php artisan migrate --seed`, tersedia akun contoh berikut (seluruhnya menggunakan password: `password`):

| Peran | Email | Keterangan |
|---|---|---|
| **Admin** | `admin@campuslink.test` | Akun pengelola sistem |
| **Mahasiswa** | `alya.putri@student.polinema.ac.id` | Mahasiswa Sistem Informasi Bisnis |
| **Dosen** | `rina.kusumawati@polinema.ac.id` | Dosen Sistem Informasi Bisnis |
| **Mitra (Disetujui)** | `hrd@nusantaratech.example` | PT Nusantara Teknologi |
| **Mitra (Pending)** | `info@kreasimuda.example` | Yayasan Kreasi Muda |

---

## Pengujian & Kualitas Kode

Pengujian otomatis menggunakan konfigurasi `phpunit.xml` dengan database **SQLite in-memory** (`:memory:`) sehingga aman dijalankan tanpa menyentuh database Supabase/PostgreSQL di `.env`.

```bash
# Menjalankan seluruh test suite
php artisan test
# atau
php vendor/phpunit/phpunit/phpunit

# Memeriksa / merapikan gaya kode PHP dengan Laravel Pint
./vendor/bin/pint --test
```

---

## Dokumentasi Tambahan

- **[SERAH-TERIMA.md](SERAH-TERIMA.md)** — Daftar periksa deployment produksi, catatan arsitektur keamanan, dan batasan sistem.
- **[docs/LOGGING.md](docs/LOGGING.md)** — Dokumentasi format log JSON produksi, Request ID tracing, dan sanitasi data sensitif.

---

## Lisensi

Proyek ini dikembangkan untuk keperluan akademik **PBL Semester 5 — Kelompok 4 (Politeknik Negeri Malang)** dan menggunakan lisensi [MIT](https://opensource.org/licenses/MIT).
