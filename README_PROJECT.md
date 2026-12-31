# Website Resmi Program Studi S1 Bisnis Digital Universitas Dharma Andalas (UNIDHA)

Aplikasi web portal profil program studi dan Content Management System (CMS) terintegrasi untuk Program Studi S1 Bisnis Digital, Fakultas Ekonomi dan Bisnis, Universitas Dharma Andalas Padang.

---

## 1. Deskripsi Proyek

Website ini dibangun untuk menyajikan informasi resmi seputar program studi S1 Bisnis Digital UNIDHA kepada calon mahasiswa, mahasiswa aktif, dosen, alumni, mitra industri, dan masyarakat luas. 

Website memiliki 2 modul utama:
1. **Front-End Publik**: Menyajikan informasi profil prodi, visi & misi, struktur organisasi, kurikulum berbasis Outcome-Based Education (OBE), direktori dosen, fasilitas kampus, publikasi berita/pengumuman/agenda, kegiatan kemahasiswaan, himpunan mahasiswa (HIMBIG), testimoni alumni, serta form kontak interaktif.
2. **Dashboard CMS Admin**: Pusat kendali penuh yang memungkinkan administrator mengelola seluruh konten dan aspek tampilan website (warna tema, logo, favicon, tipografi, susunan navigasi header/footer, status aktif section homepage, hingga data akademik) tanpa perlu mengubah kode sumber.

Desain website mengusung gaya **minimal neumorphism** yang modern, bersih, profesional, dan responsif dari layar smartphone (360px) hingga monitor desktop (1440px).

---

## 2. Teknologi yang Digunakan

- **Framework**: [Laravel 13](https://laravel.com)
- **Runtime Bahasa**: PHP 8.4+
- **Database**: MySQL / MariaDB (bukan SQLite)
- **Templating Engine**: Blade Template Engine
- **Asset Bundler & CSS/JS**: [Vite](https://vitejs.dev)
- **Desain & Gaya**: Custom CSS Neumorphic Architecture & Google Fonts (`Plus Jakarta Sans`, `Inter`)
- **Autentikasi**: Laravel Session-based Authentication & Role Authorization

---

## 3. Kebutuhan Environment

Sebelum menjalankan aplikasi di komputer lokal atau server, pastikan environment berikut telah terpasang:
- PHP >= 8.4 (ekstensi: `pdo_mysql`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`, `fileinfo`)
- MySQL Server >= 8.0 atau MariaDB >= 10.4
- Composer >= 2.6
- Node.js >= 18.x dan npm

---

## 4. Konfigurasi Database

1. Buat database baru di MySQL/MariaDB:
   ```sql
   CREATE DATABASE bisnis_digital_unidha CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```
2. Pastikan file `.env` di root proyek mengarah ke database tersebut:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=bisnis_digital_unidha
   DB_USERNAME=root
   DB_PASSWORD=
   ```

---

## 5. Langkah Menjalankan Aplikasi

1. **Clone / Buka Proyek**:
   Buka folder proyek di terminal / IDE Anda.

2. **Install Dependensi Composer** (jika belum):
   ```bash
   composer install
   ```

3. **Install Dependensi NPM & Build Assets**:
   ```bash
   npm install
   npm run build
   ```

4. **Jalankan Migration**:
   ```bash
   php artisan migrate
   ```
   *(Peringatan: Jangan gunakan `migrate:fresh` pada environment yang telah terisi data).*

5. **Hubungkan Storage Symlink**:
   ```bash
   php artisan storage:link
   ```

6. **Jalankan Server Lokal**:
   ```bash
   php artisan serve
   ```
   Aplikasi dapat diakses melalui browser pada: `http://127.0.0.1:8000`

---

## 6. Akses & Pembuatan Akun Admin Secara Aman

Portal login admin dapat diakses melalui URL: `http://127.0.0.1:8000/login`

Untuk membuat akun administrator baru secara aman tanpa mengekspos password di file kode:
```bash
php artisan tinker
```
Lalu masukkan baris PHP berikut di tinker:
```php
App\Models\User::create([
    'name' => 'Administrator Prodi',
    'email' => 'admin@unidha.ac.id',
    'password' => Illuminate\Support\Facades\Hash::make('PasswordAman123!'),
    'role' => 'admin',
]);
```
Ketik `exit` untuk keluar dari tinker. Gunakan email dan password tersebut untuk masuk ke dashboard CMS admin.
