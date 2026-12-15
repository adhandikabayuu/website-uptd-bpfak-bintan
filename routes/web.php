<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\HalamanController;
use App\Http\Controllers\PencarianController;
use App\Http\Controllers\PublikasiController;
use App\Models\AlurOperasional;
use Illuminate\Support\Facades\Route;

/* ---------- Halaman publik ---------- */
Route::controller(HalamanController::class)->group(function () {
    Route::get('/', 'beranda')->name('beranda');
    Route::get('/profil/sejarah', 'sejarah')->name('profil.sejarah');
    Route::get('/profil/nilai-organisasi', 'nilai')->name('profil.nilai');
    Route::get('/profil/visi-misi', 'visiMisi')->name('profil.visi');
    Route::get('/organisasi/struktur', 'struktur')->name('organisasi.struktur');
    Route::get('/organisasi/pembagian-tugas', 'tugas')->name('organisasi.tugas');
    Route::get('/operasional', 'operasional')->name('operasional');
    Route::get('/operasional/{kategori}', 'kategori')->name('operasional.kategori')
        ->whereIn('kategori', array_keys(AlurOperasional::KATEGORI));
    Route::get('/kontak', 'kontak')->name('kontak');
});

Route::controller(PublikasiController::class)->group(function () {
    Route::get('/berita', 'berita')->name('berita.index');
    Route::get('/berita/{slug}', 'beritaDetail')->name('berita.show');
    Route::get('/pengumuman', 'pengumuman')->name('pengumuman.index');
    Route::get('/pengumuman/{slug}', 'pengumumanDetail')->name('pengumuman.show');
    Route::get('/dokumen', 'dokumen')->name('dokumen');
    Route::get('/galeri', 'galeri')->name('galeri');
});

Route::get('/cari', PencarianController::class)->middleware('throttle:60,1')->name('cari');

/* ---------- Admin ---------- */
Route::prefix('admin')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/login', [Admin\AuthController::class, 'form'])->name('login');
        Route::post('/login', [Admin\AuthController::class, 'login'])->middleware('throttle:10,1');
    });

    Route::middleware(['auth', 'auth.session'])->name('admin.')->group(function () {
        Route::post('/logout', [Admin\AuthController::class, 'logout'])->name('logout');
        Route::get('/', Admin\DashboardController::class)->name('dashboard');
        Route::get('/akun', [Admin\AkunController::class, 'edit'])->name('akun');
        Route::put('/akun', [Admin\AkunController::class, 'update'])->name('akun.update');

        // Data tunggal (lihat & ubah)
        foreach ([
            'profil' => Admin\ProfilController::class,
            'kontak' => Admin\KontakController::class,
            'pengaturan' => Admin\PengaturanController::class,
        ] as $uri => $controller) {
            Route::get($uri, [$controller, 'edit'])->name("$uri.edit");
            Route::put($uri, [$controller, 'update'])->name("$uri.update");
        }

        // CRUD lengkap
        foreach ([
            'riwayat' => Admin\RiwayatController::class,
            'nilai' => Admin\NilaiController::class,
            'visi-misi' => Admin\VisiMisiController::class,
            'jabatan' => Admin\JabatanController::class,
            'pegawai' => Admin\PegawaiController::class,
            'tugas' => Admin\TugasController::class,
            'alur' => Admin\AlurController::class,
            'berita' => Admin\BeritaController::class,
            'pengumuman' => Admin\PengumumanController::class,
            'dokumen' => Admin\DokumenController::class,
            'galeri' => Admin\GaleriController::class,
            'video' => Admin\VideoController::class,
        ] as $uri => $controller) {
            Route::controller($controller)->prefix($uri)->name("$uri.")->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/tambah', 'create')->name('create');
                Route::post('/', 'store')->name('store');
                Route::get('/{id}/ubah', 'edit')->name('edit')->whereNumber('id');
                Route::put('/{id}', 'update')->name('update')->whereNumber('id');
                Route::delete('/{id}', 'destroy')->name('destroy')->whereNumber('id');
            });
        }
    });
});
