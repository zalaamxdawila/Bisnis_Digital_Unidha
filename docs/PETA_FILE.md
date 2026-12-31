# PETA FILE DAN ARSITEKTUR SUMBER KODE

Dokumen ini memetakan seluruh file dan komponen penting dalam proyek website S1 Bisnis Digital UNIDHA beserta fungsi spesifiknya untuk keperluan dokumentasi teknis dan presentasi kepada dosen pengampu.

---

## 1. Routing (`routes/`)

| File | Fungsi |
|---|---|
| `routes/web.php` | Mendefinisikan seluruh route publik (homepage, profil, kurikulum, berita, dosen, fasilitas, galeri, FAQ, kemahasiswaan, kontak), route autentikasi (login/logout), dan route CMS admin berawalan `/admin` dengan middleware `auth` dan `admin`. |
| `routes/console.php` | Mendefinisikan command Artisan kustom berbasis closure jika diperlukan. |

---

## 2. Controllers (`app/Http/Controllers/`)

### A. Public Controllers
| Controller | Lokasi File | Fungsi |
|---|---|---|
| `HomeController` | `app/Http/Controllers/HomeController.php` | Menyiapkan data agregasi untuk halaman beranda: berita terbaru, dosen, fasilitas, FAQ, dan query status section aktif. |
| `ProfilController` | `app/Http/Controllers/ProfilController.php` | Menangani rute profil program studi: gambaran umum prodi (`index`), visi & misi (`visiMisi`), dan struktur organisasi pimpinan (`struktur`). |
| `AkademikController`| `app/Http/Controllers/AkademikController.php`| Mengelola tampilan kurikulum OBE (`kurikulum`), relasi mata kuliah per semester, dan kalender akademik (`kalender`). |
| `PostController` | `app/Http/Controllers/PostController.php` | Mengelola daftar publikasi berita, pengumuman, agenda dengan fitur filter pencarian dan detail postingan (`show`) berserta view counter. |
| `DosenController` | `app/Http/Controllers/DosenController.php` | Menampilkan direktori seluruh tenaga pengajar/dosen aktif program studi. |
| `FasilitasController`| `app/Http/Controllers/FasilitasController.php`| Menampilkan katalog fasilitas pendukung perkuliahan (laboratorium, smart classroom, perpustakaan). |
| `PageController` | `app/Http/Controllers/PageController.php` | Menangani halaman khusus: kegiatan kemahasiswaan, profil organisasi HIMBIG, testimoni alumni, galeri foto, dan FAQ. |
| `ContactController` | `app/Http/Controllers/ContactController.php` | Menyajikan halaman kontak prodi dan memproses form submit pesan pengunjung ke database. |
| `LoginController` | `app/Http/Controllers/Auth/LoginController.php`| Menangani validasi login autentikasi sesi, pengecekan role admin, dan proses logout aman. |

### B. Admin CMS Controllers (`app/Http/Controllers/Admin/`)
| Controller | Lokasi File | Fungsi |
|---|---|---|
| `DashboardController` | `Admin/DashboardController.php` | Menyediakan statistik agregat konten, kurikulum, fasilitas, alumni, dan pesan masuk. |
| `SettingController` | `Admin/SettingController.php` | Mengelola pembaharuan pengaturan CMS: identitas website, warna tema, toggle section, upload logo/favicon, dan reset tema ke default. |
| `NavigationController`| `Admin/NavigationController.php`| Mengatur menu navigasi header/footer, hierarki parent-child (submenu), urutan sort, dan toggle visibilitas. |
| `KurikulumAdminController`| `Admin/KurikulumAdminController.php`| CRUD paket kurikulum dan manajemen daftar mata kuliah per semester 1-8. |
| `PostAdminController` | `Admin/PostAdminController.php` | CRUD postingan berita, pengumuman, dan agenda, penentuan slug otomatis, dan status publikasi. |
| `DosenAdminController`| `Admin/DosenAdminController.php` | CRUD data dosen, gelar, NIDN, jabatan fungsional, dan upload foto profil. |
| `FasilitasAdminController`| `Admin/FasilitasAdminController.php`| CRUD data fasilitas kampus beserta foto penunjang. |
| `GaleriAdminController`| `Admin/GaleriAdminController.php` | CRUD album dan foto dokumentasi kegiatan kampus. |
| `FaqAdminController` | `Admin/FaqAdminController.php` | CRUD daftar pertanyaan yang sering diajukan beserta jawaban resmi prodi. |
| `AlumniAdminController`| `Admin/AlumniAdminController.php` | CRUD data profil alumni sukses, profesi, perusahaan, dan testimoni. |
| `MediaController` | `Admin/MediaController.php` | Pengelolaan berkas media dan gambar yang diunggah ke storage publik. |
| `ContactMessageController`| `Admin/ContactMessageController.php`| Manajemen pesan masuk dari pengunjung, filter status belum dibaca, pencarian, dan penghapusan. |

---

## 3. Database Models (`app/Models/`)

| Model | Tabel Terkait | Fungsi & Relasi |
|---|---|---|
| `Setting` | `settings` | Menyimpan pasangan key-value konfigurasi dinamis website. Method `allAsArray()` mengonversi data menjadi array cacheable. |
| `Navigation` | `navigations` | Menyimpan susunan menu navigasi. Relasi: `children()` (HasMany), `parent()` (BelongsTo), accessor `resolved_url`. |
| `Kurikulum` | `kurikulum` | Menyimpan paket tahun kurikulum OBE. Relasi: `mataKuliah()` (HasMany). |
| `MataKuliah` | `mata_kuliah` | Menyimpan mata kuliah, kode, SKS, semester, jenis (wajib/pilihan). Relasi: `kurikulum()` (BelongsTo). |
| `Post` | `posts` | Menyimpan artikel berita, pengumuman, dan agenda. Scope: `published()`, `berita()`, `pengumuman()`, `agenda()`. |
| `Dosen` | `dosen` | Menyimpan profil dosen pengajar. Scope: `active()`. |
| `Fasilitas` | `fasilitas` | Menyimpan data sarana prasarana laboratorium dan kampus. Scope: `active()`. |
| `Galeri` | `galeri` | Menyimpan dokumentasi visual kegiatan prodi. Scope: `active()`. |
| `Faq` | `faq` | Menyimpan data tanya jawab seputar PMB dan prodi. Scope: `active()`. |
| `Alumni` | `alumni` | Menyimpan testimoni dan data karier lulusan. Scope: `active()`. |
| `ContactMessage`| `contact_messages` | Menyimpan pesan pertanyaan dari masyarakat. Scope: `unread()`. |
| `Media` | `media` | Menyimpan metadata berkas gambar/dokumen yang diunggah. |
| `User` | `users` | Menyimpan kredensial administrator sistem dengan kolom `role`. |

---

## 4. Providers & Middleware (`app/Providers/` & `app/Http/Middleware/`)

| File | Fungsi |
|---|---|
| `SiteServiceProvider.php` | Service provider yang terdaftar pada sistem Laravel 13 (`bootstrap/providers.php`). Menjalankan View Composer `*` untuk menginjeksikan variabel `$siteSettings`, `$headerNav`, `$footerNav`, dan objek `$errors` ke seluruh view secara global. |
| `EnsureUserIsAdmin.php` | Middleware yang memvalidasi bahwa pengguna yang mengakses route berawalan `/admin` memiliki `role === 'admin'`. Jika bukan admin, mengembalikan respon 403 Forbidden. |

---

## 5. View Templates (`resources/views/`)

### A. Layouts
| File | Fungsi |
|---|---|
| `public/layouts/app.blade.php` | Master layout publik: meta SEO dinamis, Google Fonts, `:root` CSS custom properties dari database settings, topbar kontak, header dengan logo & dropdown menu, mobile drawer touch friendly, konten utama, dan footer 4 kolom. |
| `admin/layouts/app.blade.php` | Master layout admin CMS: sidebar menu lengkap neumorphism, topbar user avatar, toggle hamburger mobile, dan layout kartu tabel admin. |

### B. Public Views (`resources/views/public/`)
| File | Fungsi |
|---|---|
| `home.blade.php` | Halaman beranda utama dengan section modular yang dapat di-toggle via CMS (hero, tentang, prospek karir, dosen, berita, fasilitas, FAQ, kontak). |
| `profil/index.blade.php` | Halaman gambaran umum prodi, akreditasi, dan sejarah. |
| `profil/visi-misi.blade.php` | Halaman penjabaran visi keilmuan, misi tridharma, dan tujuan prodi. |
| `profil/struktur.blade.php` | Halaman struktur organisasi pimpinan dan dosen koordinator prodi. |
| `akademik/kurikulum.blade.php`| Halaman struktur kurikulum OBE dan tabel mata kuliah per semester 1-8. |
| `akademik/kalender.blade.php` | Halaman jadwal dan agenda kalender akademik semester aktif. |
| `berita/index.blade.php` | Halaman katalog berita prodi dengan pagination dan pencarian. |
| `pengumuman/index.blade.php` | Halaman rilis pengumuman akademik resmi. |
| `agenda/index.blade.php` | Halaman jadwal agenda kegiatan kampus mendatang. |
| `post/show.blade.php` | Halaman detail postingan artikel dengan rekomendasi artikel terkait. |
| `dosen/index.blade.php` | Halaman direktori tenaga pengajar dan profil keahlian. |
| `fasilitas/index.blade.php` | Halaman katalog sarana dan fasilitas laboratorium digital prodi. |
| `galeri/index.blade.php` | Halaman album dokumentasi foto aktivitas perkuliahan. |
| `faq/index.blade.php` | Halaman interaktif tanya jawab (akordion) seputar prodi. |
| `alumni/index.blade.php` | Halaman kisah sukses alumni dan testimoni lulusan. |
| `kemahasiswaan/index.blade.php`| Halaman umum kegiatan dan wadah mahasiswa. |
| `kemahasiswaan/himbig.blade.php`| Halaman resmi Himpunan Mahasiswa Bisnis Digital (HIMBIG). |
| `kontak/index.blade.php` | Halaman informasi alamat, email, telepon, lokasi maps, dan form kontak. |

### C. Komponen Visual
| File | Fungsi |
|---|---|
| `components/icon.blade.php` | Komponen `<x-icon name="..." size="..." />` yang merender ikon SVG inline secara tajam tanpa memerlukan dependensi file icon eksternal yang berat. Mendukung ikon: `dashboard`, `newspaper`, `megaphone`, `calendar`, `users`, `graduation-cap`, `building`, `briefcase`, `image`, `faq`, `navigation`, `mail`, `settings`, dll. |
