<?php

use Illuminate\Support\Facades\Route;

// Public Controllers
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\AkademikController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\DosenController;
use App\Http\Controllers\FasilitasController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\AlbumMediaProdiController;
use App\Http\Controllers\MediaProdiController;

// Admin Controllers
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PostAdminController;
use App\Http\Controllers\Admin\CategoryAdminController;
use App\Http\Controllers\Admin\DosenAdminController;
use App\Http\Controllers\Admin\MediaController;
use App\Http\Controllers\Admin\ContactMessageController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\NavigationController;
use App\Http\Controllers\Admin\FasilitasAdminController;
use App\Http\Controllers\Admin\GaleriAdminController;
use App\Http\Controllers\Admin\AlbumMediaProdiAdminController;
use App\Http\Controllers\Admin\MediaProdiAdminController;
use App\Http\Controllers\Admin\FaqAdminController;
use App\Http\Controllers\Admin\KurikulumAdminController;
use App\Http\Controllers\Admin\AlumniAdminController;
use App\Http\Controllers\Admin\KemahasiswaanAdminController;
use App\Http\Controllers\Admin\KalenderAdminController;
use App\Http\Controllers\Admin\TestimonialAdminController;

/*
|--------------------------------------------------------------------------
| Public Routes — Website S1 Bisnis Digital UNIDHA
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');

// Profil
Route::prefix('profil')->name('profil.')->group(function () {
    Route::get('/', [ProfilController::class, 'index'])->name('index');
    Route::get('/visi-misi', [ProfilController::class, 'visiMisi'])->name('visi-misi');
    Route::get('/struktur', [ProfilController::class, 'struktur'])->name('struktur');
    Route::get('/struktur-organisasi', [ProfilController::class, 'struktur'])->name('struktur-organisasi');
});

// Akademik (Menyediakan route akademik.kurikulum yang sebelumnya error)
Route::prefix('akademik')->name('akademik.')->group(function () {
    Route::get('/', [AkademikController::class, 'index'])->name('index');
    Route::get('/kurikulum', [AkademikController::class, 'kurikulum'])->name('kurikulum');
    Route::get('/kalender', [AkademikController::class, 'kalender'])->name('kalender');
});

// Publikasi & Informasi (Berita, Pengumuman, Agenda, Detail Post)
Route::get('/berita', [PostController::class, 'berita'])->name('berita.index');
Route::get('/pengumuman', [PostController::class, 'pengumuman'])->name('pengumuman.index');
Route::get('/agenda', [PostController::class, 'agenda'])->name('agenda.index');
Route::get('/post/{slug}', [PostController::class, 'show'])->name('post.show');

// Data Dosen & Fasilitas
Route::get('/dosen', [DosenController::class, 'index'])->name('dosen.index');
Route::get('/fasilitas', [FasilitasController::class, 'index'])->name('fasilitas.index');

// Album Media Prodi (Sistem Album Foto & Video Terpadu)
Route::get('/media-prodi', [AlbumMediaProdiController::class, 'index'])->name('media-prodi.index');
Route::get('/media-prodi/{slug}', [AlbumMediaProdiController::class, 'show'])->name('media-prodi.show');
Route::get('/media-prodi/download/{item}', [AlbumMediaProdiController::class, 'download'])->name('media-prodi.media.download');

// Alias & Legacy Redirects
Route::get('/album-media', fn() => redirect()->route('media-prodi.index'));
Route::get('/album-media/{slug}', fn($slug) => redirect()->route('media-prodi.show', $slug));
Route::get('/galeri', function () {
    return redirect()->route('media-prodi.index', request()->query(), 301);
})->name('galeri.index');

// FAQ
Route::get('/faq', [PageController::class, 'faq'])->name('faq.index');

// Kemahasiswaan & Alumni
Route::prefix('kemahasiswaan')->name('kemahasiswaan.')->group(function () {
    Route::get('/', [PageController::class, 'himbig'])->name('index');
    Route::get('/kegiatan', [PageController::class, 'himbig'])->name('kegiatan');
    Route::get('/himbig', [PageController::class, 'himbig'])->name('himbig');
    Route::get('/himbig/album/{slug}', [PageController::class, 'albumDetail'])->name('himbig.album');
});
Route::get('/alumni', [PageController::class, 'alumni'])->name('alumni.index');

// Kontak
Route::get('/kontak', [ContactController::class, 'index'])->name('contact.index');
Route::post('/kontak/kirim', [ContactController::class, 'store'])->name('contact.store');


/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.attempt');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');


/*
|--------------------------------------------------------------------------
| Admin CMS Routes (Full Control Website)
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->middleware(['auth', 'admin'])->name('admin.')->group(function () {
    // Dashboard Utama
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Posts (Berita & Informasi Terpadu)
    Route::get('/posts', [PostAdminController::class, 'index'])->name('posts.index');
    Route::get('/posts/create', [PostAdminController::class, 'create'])->name('posts.create');
    Route::post('/posts', [PostAdminController::class, 'store'])->name('posts.store');
    Route::get('/posts/{post}/edit', [PostAdminController::class, 'edit'])->name('posts.edit');
    Route::put('/posts/{post}', [PostAdminController::class, 'update'])->name('posts.update');
    Route::delete('/posts/{post}', [PostAdminController::class, 'destroy'])->name('posts.destroy');

    // Kategori Berita Dinamis
    Route::get('/categories', [CategoryAdminController::class, 'index'])->name('categories.index');
    Route::post('/categories', [CategoryAdminController::class, 'store'])->name('categories.store');
    Route::put('/categories/{category}', [CategoryAdminController::class, 'update'])->name('categories.update');
    Route::delete('/categories/{category}', [CategoryAdminController::class, 'destroy'])->name('categories.destroy');

    // Data Dosen & Tenaga Pengajar
    Route::get('/dosen', [DosenAdminController::class, 'index'])->name('dosen.index');
    Route::get('/dosen/create', [DosenAdminController::class, 'create'])->name('dosen.create');
    Route::post('/dosen', [DosenAdminController::class, 'store'])->name('dosen.store');
    Route::get('/dosen/{dosen}/edit', [DosenAdminController::class, 'edit'])->name('dosen.edit');
    Route::put('/dosen/{dosen}', [DosenAdminController::class, 'update'])->name('dosen.update');
    Route::delete('/dosen/{dosen}', [DosenAdminController::class, 'destroy'])->name('dosen.destroy');

    // Kurikulum & Mata Kuliah
    Route::get('/kurikulum', [KurikulumAdminController::class, 'index'])->name('kurikulum.index');
    Route::get('/kurikulum/create', [KurikulumAdminController::class, 'create'])->name('kurikulum.create');
    Route::post('/kurikulum', [KurikulumAdminController::class, 'store'])->name('kurikulum.store');
    Route::get('/kurikulum/{kurikulum}/edit', [KurikulumAdminController::class, 'edit'])->name('kurikulum.edit');
    Route::put('/kurikulum/{kurikulum}', [KurikulumAdminController::class, 'update'])->name('kurikulum.update');
    Route::delete('/kurikulum/{kurikulum}', [KurikulumAdminController::class, 'destroy'])->name('kurikulum.destroy');
    Route::get('/kurikulum/{kurikulum}/matakuliah', [KurikulumAdminController::class, 'matakuliah'])->name('kurikulum.matakuliah');
    Route::post('/kurikulum/{kurikulum}/matakuliah', [KurikulumAdminController::class, 'storeMataKuliah'])->name('kurikulum.matakuliah.store');
    Route::put('/kurikulum/{kurikulum}/matakuliah/{mataKuliah}', [KurikulumAdminController::class, 'updateMataKuliah'])->name('kurikulum.matakuliah.update');
    Route::delete('/kurikulum/{kurikulum}/matakuliah/{mataKuliah}', [KurikulumAdminController::class, 'destroyMataKuliah'])->name('kurikulum.matakuliah.destroy');

    // Kalender Akademik (Dokumen PDF & Jadwal)
    Route::get('/kalender', [KalenderAdminController::class, 'index'])->name('kalender.index');
    Route::put('/kalender', [KalenderAdminController::class, 'update'])->name('kalender.update');
    Route::delete('/kalender/pdf', [KalenderAdminController::class, 'destroyPdf'])->name('kalender.pdf.destroy');

    // Fasilitas
    Route::get('/fasilitas', [FasilitasAdminController::class, 'index'])->name('fasilitas.index');
    Route::get('/fasilitas/create', [FasilitasAdminController::class, 'create'])->name('fasilitas.create');
    Route::post('/fasilitas', [FasilitasAdminController::class, 'store'])->name('fasilitas.store');
    Route::get('/fasilitas/{fasilitas}/edit', [FasilitasAdminController::class, 'edit'])->name('fasilitas.edit');
    Route::put('/fasilitas/{fasilitas}', [FasilitasAdminController::class, 'update'])->name('fasilitas.update');
    Route::delete('/fasilitas/{fasilitas}', [FasilitasAdminController::class, 'destroy'])->name('fasilitas.destroy');

    // Album Media Prodi (Sistem Album Foto & Video Terpadu)
    Route::get('/album-media', [AlbumMediaProdiAdminController::class, 'index'])->name('album-media.index');
    Route::get('/album-media/create', [AlbumMediaProdiAdminController::class, 'create'])->name('album-media.create');
    Route::post('/album-media', [AlbumMediaProdiAdminController::class, 'store'])->name('album-media.store');
    Route::get('/album-media/{album}/edit', [AlbumMediaProdiAdminController::class, 'edit'])->name('album-media.edit');
    Route::put('/album-media/{album}', [AlbumMediaProdiAdminController::class, 'update'])->name('album-media.update');
    Route::delete('/album-media/{album}', [AlbumMediaProdiAdminController::class, 'destroy'])->name('album-media.destroy');
    Route::delete('/album-media/items/{item}', [AlbumMediaProdiAdminController::class, 'destroyItem'])->name('album-media.items.destroy');

    // Legacy Redirects agar tidak ada link CMS yang rusak
    Route::get('/media-prodi', fn() => redirect()->route('admin.album-media.index'))->name('media-prodi.index');
    Route::get('/galeri', fn() => redirect()->route('admin.album-media.index'))->name('galeri.index');
    Route::get('/galeri/create', fn() => redirect()->route('admin.album-media.create'))->name('galeri.create');
    Route::get('/galeri/{galeri}/edit', fn() => redirect()->route('admin.album-media.index'))->name('galeri.edit');

    // FAQ (Tanya Jawab)
    Route::get('/faq', [FaqAdminController::class, 'index'])->name('faq.index');
    Route::get('/faq/create', [FaqAdminController::class, 'create'])->name('faq.create');
    Route::post('/faq', [FaqAdminController::class, 'store'])->name('faq.store');
    Route::get('/faq/{faq}/edit', [FaqAdminController::class, 'edit'])->name('faq.edit');
    Route::put('/faq/{faq}', [FaqAdminController::class, 'update'])->name('faq.update');
    Route::delete('/faq/{faq}', [FaqAdminController::class, 'destroy'])->name('faq.destroy');

    // Alumni
    Route::get('/alumni', [AlumniAdminController::class, 'index'])->name('alumni.index');
    Route::get('/alumni/create', [AlumniAdminController::class, 'create'])->name('alumni.create');
    Route::post('/alumni', [AlumniAdminController::class, 'store'])->name('alumni.store');
    Route::get('/alumni/{alumni}/edit', [AlumniAdminController::class, 'edit'])->name('alumni.edit');
    Route::put('/alumni/{alumni}', [AlumniAdminController::class, 'update'])->name('alumni.update');
    Route::delete('/alumni/{alumni}', [AlumniAdminController::class, 'destroy'])->name('alumni.destroy');

    // Testimonial Mahasiswa
    Route::get('/testimonials', [TestimonialAdminController::class, 'index'])->name('testimonials.index');
    Route::get('/testimonials/create', [TestimonialAdminController::class, 'create'])->name('testimonials.create');
    Route::post('/testimonials', [TestimonialAdminController::class, 'store'])->name('testimonials.store');
    Route::get('/testimonials/{testimonial}/edit', [TestimonialAdminController::class, 'edit'])->name('testimonials.edit');
    Route::put('/testimonials/{testimonial}', [TestimonialAdminController::class, 'update'])->name('testimonials.update');
    Route::delete('/testimonials/{testimonial}', [TestimonialAdminController::class, 'destroy'])->name('testimonials.destroy');

    // Navigasi Website (Menu Header & Footer)
    Route::get('/navigations', [NavigationController::class, 'index'])->name('navigations.index');
    Route::get('/navigations/create', [NavigationController::class, 'create'])->name('navigations.create');
    Route::post('/navigations', [NavigationController::class, 'store'])->name('navigations.store');
    Route::get('/navigations/{navigation}/edit', [NavigationController::class, 'edit'])->name('navigations.edit');
    Route::put('/navigations/{navigation}', [NavigationController::class, 'update'])->name('navigations.update');
    Route::delete('/navigations/{navigation}', [NavigationController::class, 'destroy'])->name('navigations.destroy');
    Route::post('/navigations/{navigation}/toggle', [NavigationController::class, 'toggle'])->name('navigations.toggle');

    // Media Manager Redirect ke Album Media Prodi
    Route::get('/media', fn() => redirect()->route('admin.album-media.index'))->name('media.index');

    // Pesan Masuk (Kotak Masuk Kontak)
    Route::get('/messages', [ContactMessageController::class, 'index'])->name('messages.index');
    Route::get('/messages/{message}', [ContactMessageController::class, 'show'])->name('messages.show');
    Route::delete('/messages/{message}', [ContactMessageController::class, 'destroy'])->name('messages.destroy');

    // Pengaturan CMS (Identitas, Tema & Warna, Hero & Section, Profil, Kontak, Medsos, SEO)
    Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
    Route::put('/settings', [SettingController::class, 'update'])->name('settings.update');
    Route::post('/settings/reset', [SettingController::class, 'resetToDefault'])->name('settings.reset');

    // Visual Live Editor
    Route::get('/visual-editor', [\App\Http\Controllers\Admin\VisualEditorController::class, 'index'])->name('visual-editor.index');
    Route::post('/visual-editor/save', [\App\Http\Controllers\Admin\VisualEditorController::class, 'save'])->name('visual-editor.save');

    // Kemahasiswaan & HIMBIG (CMS Terpadu HIMBIG, Kegiatan, Album Foto, Pengurus, Kontak)
    Route::prefix('kemahasiswaan')->name('kemahasiswaan.')->group(function () {
        Route::get('/', [KemahasiswaanAdminController::class, 'index'])->name('index');
        Route::put('/profil', [KemahasiswaanAdminController::class, 'updateProfile'])->name('profil.update');
        Route::put('/kontak', [KemahasiswaanAdminController::class, 'updateContact'])->name('kontak.update');
        Route::put('/himbig', [KemahasiswaanAdminController::class, 'updateHimbigContact'])->name('himbig.update');

        // Pengurus HIMBIG CRUD
        Route::post('/pengurus', [KemahasiswaanAdminController::class, 'storePengurus'])->name('pengurus.store');
        Route::put('/pengurus/{pengurus}', [KemahasiswaanAdminController::class, 'updatePengurus'])->name('pengurus.update');
        Route::delete('/pengurus/{pengurus}', [KemahasiswaanAdminController::class, 'destroyPengurus'])->name('pengurus.destroy');

        // Pengaturan Jabatan HIMBIG Dinamis
        Route::post('/jabatan', [KemahasiswaanAdminController::class, 'storeJabatan'])->name('jabatan.store');
        Route::put('/jabatan/{jabatan}', [KemahasiswaanAdminController::class, 'updateJabatan'])->name('jabatan.update');
        Route::delete('/jabatan/{jabatan}', [KemahasiswaanAdminController::class, 'destroyJabatan'])->name('jabatan.destroy');

        // Pengaturan Divisi HIMBIG Dinamis
        Route::post('/divisi', [KemahasiswaanAdminController::class, 'storeDivisi'])->name('divisi.store');
        Route::put('/divisi/{divisi}', [KemahasiswaanAdminController::class, 'updateDivisi'])->name('divisi.update');
        Route::delete('/divisi/{divisi}', [KemahasiswaanAdminController::class, 'destroyDivisi'])->name('divisi.destroy');
        Route::post('/divisi/{divisi}/pindahkan-anggota', [KemahasiswaanAdminController::class, 'moveDivisiMembers'])->name('divisi.move-members');

        // Kegiatan Mahasiswa HIMBIG CRUD
        Route::post('/kegiatan', [KemahasiswaanAdminController::class, 'storeKegiatan'])->name('kegiatan.store');
        Route::put('/kegiatan/{kegiatan}', [KemahasiswaanAdminController::class, 'updateKegiatan'])->name('kegiatan.update');
        Route::delete('/kegiatan/{kegiatan}', [KemahasiswaanAdminController::class, 'destroyKegiatan'])->name('kegiatan.destroy');

        // Album Foto HIMBIG CRUD
        Route::post('/album', [KemahasiswaanAdminController::class, 'storeAlbum'])->name('album.store');
        Route::put('/album/{album}', [KemahasiswaanAdminController::class, 'updateAlbum'])->name('album.update');
        Route::delete('/album/{album}', [KemahasiswaanAdminController::class, 'destroyAlbum'])->name('album.destroy');
        Route::post('/album/{album}/photos', [KemahasiswaanAdminController::class, 'storeAlbumPhotos'])->name('album.photos.store');
        Route::delete('/album/photos/{photo}', [KemahasiswaanAdminController::class, 'destroyAlbumPhoto'])->name('album.photos.destroy');
    });
});