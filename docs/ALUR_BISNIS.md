# ALUR BISNIS WEBSITE S1 BISNIS DIGITAL UNIDHA

Dokumen ini menjelaskan alur operasional dan proses bisnis (*business flow*) dari website resmi Program Studi S1 Bisnis Digital Universitas Dharma Andalas (UNIDHA), mencakup interaksi pengunjung publik dan pengelolaan sistem oleh administrator.

---

## 1. Alur Pengunjung Membuka dan Menelusuri Website

```mermaid
graph TD
    A[Pengunjung Membuka URL Website] --> B[SiteServiceProvider Memuat Konfigurasi CMS & Navigasi]
    B --> C[Browser Merender Layout Utama & Navigasi Dinamis]
    C --> D{Pilihan Penelusuran}
    D -->|Beranda| E[Melihat Hero Section, Profil, Prospek Karir, Dosen, Berita, & FAQ]
    D -->|Menu Profil| F[Membaca Visi Misi, Sejarah, & Struktur Organisasi Prodi]
    D -->|Menu Akademik| G[Mempelajari Kurikulum OBE & Kalender Akademik]
    D -->|Menu Kemahasiswaan| H[Melihat Kegiatan, Himpunan HIMBIG, & Alumni]
    D -->|Menu Kontak| I[Mengirim Pesan & Konsultasi Perkuliahan]
```

1. **Akses Awal**: Pengunjung (calon mahasiswa, mahasiswa, orang tua, atau mitra industri) mengakses alamat web.
2. **Bootstrapping Konfigurasi**: `SiteServiceProvider` mengambil konfigurasi aktif dari tabel `settings` (warna tema, nama website, kontak, logo) dan tabel `navigations` (menu hierarkis header & footer).
3. **Penyajian Responsif**: Layout website mengaplikasikan CSS custom properties secara dinamis sehingga visual selalu konsisten dengan preferensi warna prodi.
4. **Navigasi Mobile & Desktop**: Pada desktop tersedia dropdown neumorphic yang elegan; pada perangkat mobile tersedia slide-out drawer menu dengan fitur akordion sub-menu yang ramah sentuhan.

---

## 2. Alur Penelusuran Informasi & Publikasi Akademik

### A. Berita, Pengumuman, dan Agenda
1. Pengunjung memilih menu publikasi (**Berita**, **Pengumuman**, atau **Agenda**).
2. Controller `PostController` menyaring data dengan scope `published()` dan tipe yang sesuai (`berita`, `pengumuman`, atau `agenda`).
3. Pengunjung dapat melakukan pencarian berbasis kata kunci (*keyword search*).
4. Saat salah satu artikel diklik (`/post/{slug}`):
   - Sistem mencatat penambahan jumlah pembaca secara otomatis (`$post->increment('views')`).
   - Sistem mengambil 3 artikel terkait bertipe sama sebagai rekomendasi bacaan.

### B. Direktori Dosen & Tenaga Pengajar
1. Pengunjung membuka menu `/dosen`.
2. Controller `DosenController` mengambil seluruh dosen yang berstatus `is_active = 1`.
3. Tampil kartu profil neumorphic yang memuat: nama lengkap bergelar, NIDN, jabatan fungsional/struktural, riwayat pendidikan, bidang keahlian, dan tautan profil akademik (Google Scholar / SINTA).

### C. Kurikulum Outcome-Based Education (OBE)
1. Pengunjung membuka menu `/akademik/kurikulum`.
2. Controller `AkademikController` mengambil kurikulum aktif dan merelasikan data `mata_kuliah` per semester (Semester 1 sampai 8).
3. Pengunjung dapat melihat distribusi mata kuliah wajib dan pilihan, bobot SKS, serta total SKS kelulusan (144 SKS).

---

## 3. Alur Pengiriman Pesan Kontak & Konsultasi

```mermaid
sequenceDiagram
    autonumber
    actor Pengunjung
    participant Frontend as Halaman Kontak / Blade
    participant Controller as ContactController
    participant Model as ContactMessage Model
    participant Database as MySQL Database
    actor Admin

    Pengunjung->>Frontend: Mengisi form (Nama, Email, Telp, Subjek, Pesan)
    Pengunjung->>Controller: Submit Form (POST /kontak/kirim)
    Controller->>Controller: Validasi data (wajib isi, format email, max length)
    alt Validasi Gagal
        Controller-->>Frontend: Redirect back dengan error validation message
    else Validasi Berhasil
        Controller->>Model: Create record baru (is_read = false)
        Model->>Database: INSERT into contact_messages
        Controller-->>Frontend: Redirect back dengan pesan sukses
        Frontend-->>Pengunjung: Notifikasi hijau "Pesan Anda berhasil dikirim"
    end
    Note over Database,Admin: Pesan tersimpan di database
    Admin->>Controller: Membuka menu Pesan Masuk di CMS
    Controller->>Database: Query pesan belum dibaca (badge counter bertambah)
    Admin->>Controller: Klik baca pesan detail
    Controller->>Database: UPDATE is_read = true
```

1. Pengunjung mengisi form di halaman `/kontak` atau section kontak di homepage.
2. Data dikirim menggunakan metode HTTP `POST` yang dilindungi token `@csrf`.
3. Server memvalidasi keabsahan data. Jika valid, record baru tersimpan ke tabel `contact_messages`.
4. Administrator menerima notifikasi badge merah angka pesan belum dibaca pada sidebar dashboard CMS.
5. Saat admin membuka detail pesan, sistem otomatis mengubah status menjadi terbaca (`markAsRead`).

---

## 4. Alur Autentikasi dan Login Administrator

1. Pengunjung atau staf pengelola mengakses halaman `/login`.
2. Form meminta `email` dan `password`.
3. `LoginController` memvalidasi kredensial pengguna menggunakan `Auth::attempt()` dengan algoritma hashing `Bcrypt`.
4. Jika kredensial cocok dan user memiliki role `admin`, sesi login dibuat dan diarahkan ke `/admin`.
5. Route grup `/admin` diproteksi secara ketat oleh middleware ganda:
   - `auth`: memastikan user telah terautentikasi.
   - `admin`: memeriksa kolom `role === 'admin'`. Jika bukan admin, akses ditolak dengan respon error 403 Forbidden.

---

## 5. Alur Pengelolaan Konten (CMS Control Loop)

```mermaid
graph LR
    A[Admin di Dashboard CMS] --> B[Pilih Menu: Settings / Berita / Kurikulum / Fasilitas / Navigasi]
    B --> C[Input Data / Ubah Warna / Upload Gambar]
    C --> D[Validasi Server & Penyimpanan ke Database MySQL]
    D --> E[Cache View Otomatis Mengambil Data Terbaru]
    E --> F[Halaman Publik Menampilkan Perubahan Seketika]
```

### Mekanisme Pengaturan Tema & Warna:
1. Admin memilih menu **Pengaturan CMS** tab **Tema & Warna**.
2. Admin mengganti warna utama (*primary*), warna sekunder, warna aksen, warna navbar, atau jenis font Google Fonts.
3. Saat tombol **Simpan Pengaturan** diklik, `SettingController` memperbarui nilai setting di database.
4. Ketika pengunjung membuka kembali halaman manapun di website publik, `SiteServiceProvider` langsung menginjeksikan warna-warna baru ke tag `:root` CSS custom properties di `public/layouts/app.blade.php`.
5. Tampilan website langsung berubah warna secara instan tanpa perlu kompilasi ulang aset atau pengeditan source code.

### Mekanisme Navigasi Dinamis:
1. Admin dapat menambah, mengubah, atau menghapus item menu pada header maupun footer via menu **Navigasi Menu**.
2. Admin dapat menentukan URL eksternal, nama route internal, target tab baru, serta susunan menu induk (parent) dan anak (submenu).
3. Tombol toggle status aktif memungkinkan admin menyembunyikan atau menampilkan menu secara instan.
