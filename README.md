# JamMasjid

Sistem display digital untuk masjid yang menampilkan jadwal shalat, adzan/iqomah, jadwal imam, jadwal kajian, petugas Jumat, teks berjalan, dan konten tengah layar pada monitor/TV berukuran 1920×1080, lengkap dengan panel admin untuk mengelolanya.

Dibangun dengan **Laravel 13**, **Livewire 4**, **Tailwind CSS 4**, dan **Alpine.js**.

## Fitur

### Tampilan Depan (Layar TV)
- Jadwal shalat harian (Subuh, Terbit, Zuhur, Asar, Magrib, Isya) dengan perhitungan astronomis + penyesuaian per waktu, lengkap dengan nama imam hari ini di dalam masing-masing kartu shalat.
- Hitung mundur adzan dan iqomah per waktu shalat.
- Jadwal kajian (swiper), mendukung penceramah dari petugas terdaftar maupun input manual penceramah luar.
- Tampilan khusus Petugas Jumat (Khatib, Imam, Muadzin, Bilal) yang muncul otomatis setiap hari Jumat pukul 10:00–12:59 WIB.
- Running text / teks berjalan di bagian bawah layar.
- Konten tengah layar (teks Arab, terjemahan, dan sumber) dengan durasi tayang per slide.
- Background gambar atau video full-screen (jika keduanya aktif, video diprioritaskan).
- Tanggal Masehi (bahasa Indonesia) dan Hijriah.

### Panel Admin
- Autentikasi dengan `uid` + password (role admin).
- Dashboard dengan ringkasan jadwal shalat hari ini, kajian terdekat, petugas Jumat terdekat, serta pratinjau layar depan.
- Manajemen User, Petugas, Konten Tengah, Running Text, Petugas Jumat, Jadwal Imam, dan Jadwal Kajian.
- Pengaturan Masjid, Waktu Shalat, Penyesuaian Waktu, General, dan Background.
- Mendukung Light/Dark mode serta navigasi responsif untuk layar desktop maupun mobile.

## Persyaratan

- PHP ^8.3 (ekstensi `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `gd`/`intl` aktif)
- Composer
- Node.js & npm
- MySQL 8+ atau MariaDB 10.6+

## Instalasi

### 1. Clone Repository

```bash
git clone <url-repository> jammasjid
cd jammasjid
```

### 2. Install Dependensi

```bash
composer install
npm install
```

### 3. Konfigurasi Environment (`.env`)

Salin file contoh lalu buat application key:

```bash
cp .env.example .env
php artisan key:generate
```

Sesuaikan bagian berikut pada file `.env` untuk koneksi MySQL / MariaDB:

```env
APP_NAME="Jam Masjid"
APP_URL=https://jammasjid.test
APP_LOCALE=id
APP_TIMEZONE=Asia/Jakarta

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=jammasjid
DB_USERNAME=root
DB_PASSWORD=

# Opsional: isi jika ingin melindungi endpoint tulis (/api/reload, /api/reset-reload)
# DISPLAY_API_SECRET=
```

### 4. Buat Database, Migrasi & Seeder

Buat database kosong di MySQL/MariaDB terlebih dahulu:

```sql
CREATE DATABASE jammasjid CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Lalu jalankan migrasi, seeder data awal, dan symlink storage:

```bash
php artisan migrate --seed
php artisan storage:link
```

Akun admin default hasil seeder: **admin** / **admin** (segera ubah setelah login pertama).

### 5. Build Aset Frontend

```bash
npm run build
```

### 6. Izin Folder Upload & Konfigurasi PHP

- Pastikan folder `public/uploads/images` dan `public/uploads/videos` ada dan dapat ditulisi (*writable*) oleh web server/PHP.
- Jika mengunggah background video berukuran besar (mendukung hingga 50 MB), sesuaikan batas upload di `php.ini`:

```ini
upload_max_filesize = 64M
post_max_size = 64M
```

## Menjalankan

Untuk pengembangan lokal:

```bash
composer dev
```

atau jalankan secara terpisah:

```bash
php artisan serve
php artisan queue:listen --tries=1 --timeout=0
npm run dev
```

Untuk lingkungan produksi (Laragon / Apache / Nginx), arahkan DocumentRoot web server ke folder `public/`.

## URL Akses

- `/` : Layar display utama (disarankan dibuka fullscreen `F11` pada browser TV).
- `/jumat` : Halaman Petugas Jumat (otomatis tampil setiap Jumat pukul 10:00–12:59 WIB).
- `/login` : Halaman login admin.
- `/dashboard` : Panel admin (otomatis mengarahkan ke `/login` jika belum masuk).

## Langkah Awal Setelah Instalasi

1. Buka `/login` dan masuk dengan **admin** / **admin**, lalu ubah password pada menu **User**.
2. Buka **Pengaturan > Masjid** untuk mengisi nama dan alamat masjid.
3. Buka **Pengaturan > Waktu Shalat** untuk mengisi koordinat (`Latitude`, `Longitude`, `Zona Waktu`, `Mazhab`) sesuai lokasi masjid.
4. Isi daftar **Petugas**, **Jadwal Imam**, **Petugas Jumat**, serta **Konten Tengah** dan **Running Text**.
5. Unggah gambar atau video di **Pengaturan > Background**, lalu aktifkan pada **Pengaturan > General**.

## API Display

Layar depan berkomunikasi dengan endpoint `/api/*` yang dibatasi rate limit. Endpoint yang bersifat baca (*read-only*) tidak memerlukan token, sedangkan endpoint tulis (`/api/reload`, `/api/reset-reload`) mendukung pengamanan opsional melalui header `X-Display-Secret` jika `DISPLAY_API_SECRET` diisi pada `.env`.

## Pengujian

```bash
composer test
```

## Struktur

- `app/Services/PrayerTimeService.php`: perhitungan waktu shalat.
- `app/Livewire/*`: komponen Livewire panel admin.
- `app/Http/Controllers/FrontApiController.php`: endpoint API layar depan.
- `resources/views/front/*`: tampilan display (1920×1080).
- `resources/views/admin/*`: tampilan panel admin.
