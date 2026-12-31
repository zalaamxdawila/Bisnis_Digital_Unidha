# PANDUAN DEPLOYMENT CPANEL — WEBSITE S1 BISNIS DIGITAL UNIDHA

Dokumen ini menjelaskan prosedur lengkap deployment aplikasi Laravel 13 ke hosting cPanel berbasis Linux dengan Apache/LiteSpeed dan MySQL/MariaDB.

---

## 1. Persyaratan Hosting & Lingkungan Server

Sebelum memulai, pastikan paket hosting cPanel memenuhi kriteria berikut:
- **Versi PHP**: PHP 8.4 (bisa disetel via menu **Select PHP Version** atau **MultiPHP Manager** di cPanel).
- **Ekstensi PHP Wajib**:
  - `pdo_mysql`
  - `mbstring`
  - `openssl`
  - `tokenizer`
  - `xml` / `simplexml`
  - `ctype`
  - `json`
  - `fileinfo`
  - `gd` atau `imagick`
  - `curl`
  - `zip`
- **Database Engine**: MySQL >= 8.0 atau MariaDB >= 10.4.
- **Akses Terminal / SSH** (opsional namun sangat disarankan) atau fitur **Cron Jobs** di cPanel.

---

## 2. Persiapan Asset & Source Code Lokal

Sebelum mengunggah file ke hosting, lakukan kompilasi asset di komputer lokal:

1. **Jalankan Build Vite Production**:
   ```bash
   npm run build
   ```
   Pastikan folder `public/build/` terbuat dengan file manifest dan bundel CSS/JS.

2. **Bersihkan Cache Lokal**:
   ```bash
   php artisan config:clear
   php artisan route:clear
   php artisan view:clear
   ```

3. **Packaging / Zip File Proyek**:
   Kompres seluruh folder proyek menjadi file `.zip` (misalnya `laravel_unidha.zip`), **dengan mengecualikan**:
   - Folder `node_modules/` (tidak diperlukan di server hosting).
   - File `.env` lokal (akan dibuat baru di server).
   - Folder `.git/` (jika ada).
   - Folder `storage/framework/cache/*` dan `storage/logs/*.log`.

---

## 3. Struktur Direktori yang Dianjurkan di cPanel

Untuk keamanan terbaik, file inti Laravel diletakkan di **luar** `public_html`, sedangkan folder `public` Laravel diarahkan ke `public_html`.

```
/home/username/
├── laravel_app/               <-- Seluruh file inti Laravel diletakkan di sini
│   ├── app/
│   ├── bootstrap/
│   ├── config/
│   ├── database/
│   ├── resources/
│   ├── routes/
│   ├── storage/
│   ├── vendor/
│   ├── composer.json
│   └── .env
└── public_html/               <-- Isi folder public Laravel dipindahkan ke sini
    ├── build/                 <-- Hasil build Vite
    ├── index.php              <-- index.php yang disesuaikan path-nya
    ├── .htaccess              <-- file rewrite Apache Laravel
    ├── robots.txt
    └── storage                <-- Symlink ke /home/username/laravel_app/storage/app/public
```

---

## 4. Langkah Deployment Langkah-demi-Langkah

### Langkah 1: Buat Database di cPanel
1. Buka menu **MySQL Databases** di cPanel.
2. Buat database baru, contoh: `unidha_bisnisdigital`.
3. Buat user database baru, contoh: `unidha_user` dengan password yang kuat dan aman.
4. Hubungkan user ke database dengan mencentang opsi **ALL PRIVILEGES**.

### Langkah 2: Unggah dan Ekstrak File
1. Buka menu **File Manager** di cPanel.
2. Di direktori home (`/home/username/`), buat folder bernama `laravel_app`.
3. Unggah file `laravel_unidha.zip` ke dalam folder `laravel_app`, lalu lakukan **Extract**.
4. Pindahkan seluruh isi folder `laravel_app/public/` ke dalam folder `public_html/`.

### Langkah 3: Konfigurasi `public_html/index.php`
Edit file `public_html/index.php` agar mengarah ke folder inti `laravel_app`:
```php
<?php

use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Menghubungkan ke autoloader di folder laravel_app
if (file_exists($maintenance = __DIR__.'/../laravel_app/storage/framework/maintenance.php')) {
    require $maintenance;
}

require __DIR__.'/../laravel_app/vendor/autoload.php';

// Menghubungkan ke bootstrap/app.php di folder laravel_app
$app = require_once __DIR__.'/../laravel_app/bootstrap/app.php';

$app->handleRequest(Request::capture());
```

### Langkah 4: Konfigurasi File `.env` di Server
Buat file `.env` baru di dalam folder `/home/username/laravel_app/`:
```env
APP_NAME="S1 Bisnis Digital UNIDHA"
APP_ENV=production
APP_KEY=base64:GantiDenganKeyAndaYangDihasilkanArtisan
APP_DEBUG=false
APP_URL=https://bisnisdigital.unidha.ac.id

LOG_CHANNEL=stack
LOG_DEPRECATIONS_CHANNEL=null
LOG_LEVEL=error

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=unidha_bisnisdigital
DB_USERNAME=unidha_user
DB_PASSWORD=PasswordKuatAnda

BROADCAST_CONNECTION=log
FILESYSTEM_DISK=public
QUEUE_CONNECTION=database

SESSION_DRIVER=database
SESSION_LIFETIME=120
SESSION_ENCRYPT=false
SESSION_PATH=/
SESSION_DOMAIN=null
```

### Langkah 5: Set Permissions Direktori
Pastikan web server memiliki hak akses tulis pada folder cache dan storage:
- `/home/username/laravel_app/storage/` -> **Permission 775**
- `/home/username/laravel_app/bootstrap/cache/` -> **Permission 775**

### Langkah 6: Hubungkan Storage Symlink (Foto & Media)
Jalankan perintah ini melalui menu **Terminal** di cPanel:
```bash
cd /home/username/laravel_app
php artisan storage:link
```
*Jika cPanel tidak memiliki SSH/Terminal:*
Buat file sementara `public_html/symlink.php`:
```php
<?php
$target = '/home/username/laravel_app/storage/app/public';
$shortcut = __DIR__ . '/storage';
symlink($target, $shortcut);
echo "Symlink created successfully!";
```
Buka URL `https://domainanda.com/symlink.php` satu kali melalui browser, lalu segera hapus file `symlink.php` tersebut.

### Langkah 7: Jalankan Migrasi Database
Di Terminal cPanel:
```bash
cd /home/username/laravel_app
php artisan migrate --force
```
*(Catatan: flag `--force` wajib digunakan saat menjalankan migrasi di environment production).*

### Langkah 8: Optimasi Kecepatan (Caching Production)
Jalankan perintah optimasi untuk mempercepat loading website:
```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

---

## 5. Pemeliharaan dan Troubleshooting di cPanel

1. **Error 500 (Internal Server Error)**:
   - Periksa file log di: `laravel_app/storage/logs/laravel.log`.
   - Pastikan versi PHP pada hosting adalah PHP 8.4 dan ekstensi `pdo_mysql` aktif.
   - Pastikan permissions folder `storage` dan `bootstrap/cache` sudah `775`.

2. **Gambar Upload Tidak Tampil**:
   - Pastikan symlink `public_html/storage` telah mengarah secara benar ke `laravel_app/storage/app/public`.
   - Pastikan file tersimpan dengan hak akses baca (`644`).

3. **Perubahan Pengaturan CMS Tidak Langsung Terlihat**:
   - Jalankan `php artisan config:clear` dan `php artisan view:clear` melalui terminal hosting jika config caching diaktifkan.
