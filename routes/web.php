<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\TentangController;
use App\Http\Controllers\ProyekController;
use App\Http\Controllers\KomenController;
use App\Http\Controllers\KontakController;
use App\Http\Controllers\OrderController;

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\AProyekController;
use App\Http\Controllers\Admin\KaryawanController;
use App\Http\Controllers\Admin\PerusahaanController;
use App\Http\Controllers\Admin\PenghargaanController;
use App\Http\Controllers\Admin\AKomenController;
use App\Http\Controllers\Admin\AKontakController;
use App\Http\Controllers\Admin\AOrderController;
use App\Http\Controllers\Admin\ABerandasController;
use App\Http\Controllers\Admin\JadwalController;
use App\Http\Controllers\Admin\AFaqsController;
use App\Http\Controllers\Admin\AFaqproyekController;
use App\Http\Controllers\Admin\AGaleriKaryawanController;
use App\Http\Controllers\Admin\AInformasiperusahaanController;
use App\Http\Controllers\Admin\AKlienController;
use App\Http\Controllers\Admin\ASloganperusahaanController;
use App\Http\Controllers\Admin\ALayananController;
use App\Http\Controllers\Admin\AProseskerjaController;
use App\Http\Controllers\Admin\AStatistikController;
use App\Http\Controllers\Admin\ATestimoniController;
use App\Http\Controllers\LikeController;

// USER
Route::get('/', [BerandaController::class, 'beranda']);
Route::get('/kontak', [KontakController::class, 'kontak'])->name('kontak');
Route::get('/proyek', [ProyekController::class, 'userIndex'])->name('user.proyek');
Route::get('/proyek/{id}', [ProyekController::class, 'show'])->name('user.proyek.proyek_detail');

/// TENTANG
Route::get('/tentang', [BerandaController::class, 'tentang']);
Route::get('/tentang/perusahaan', [TentangController::class, 'perusahaan']);
Route::get('/tentang/tim', [TentangController::class, 'tim']);
Route::get('/tentang/penghargaan', [TentangController::class, 'penghargaan']);

// PROYEK
Route::get('/user/proyek/kontruksi', [ProyekController::class, 'kontruksi']) ->name('user.proyek.kontruksi');
Route::get('user/proyek/desain-arsitektur', [ProyekController::class, 'desain'])->name('user.proyek.desain-arsitektur');

// ORDER
Route::get('/konsultasi', [OrderController::class, 'index'])->name('konsultasi.index');

// KOMEN
Route::post('/proyek/komen', [KomenController::class, 'store'])->name('komen.store');
Route::delete('/admin/komen/{id}', [KomenController::class, 'destroy'])->name('admin.komen.destroy');

// LIKE
Route::post('/proyek/{id}/like', [LikeController::class, 'toggle'])->name('proyek.like');



// ROUTE ADMIN
// hanya admin belom lgin yang bisa akses 
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


// untuk mengirim order jasa
Route::post('/order', [OrderController::class, 'store']) ->name('order.store');

// Middleware auth untuk route admin
Route::middleware('auth')->group(function () {

    // Di dalam Route::middleware(['auth'])->group(function () { ... });
    Route::get('/admin/beranda', [AdminController::class, 'beranda'])->name('admin.beranda');


    // Proyek routes (AProyekController)
    Route::prefix('admin/proyek')->group(function () {
        Route::get('/', [AProyekController::class, 'index'])->name('proyek.index');
        Route::get('/create', [AProyekController::class, 'create'])->name('proyek.create');
        Route::post('/', [AProyekController::class, 'store'])->name('proyek.store');
        Route::get('/{id}/edit', [AProyekController::class, 'edit'])->name('proyek.edit');
        Route::put('/{id}', [AProyekController::class, 'update'])->name('proyek.update');
        Route::delete('/{id}', [AProyekController::class, 'destroy'])->name('proyek.destroy');
        Route::get('/proyek/chart', [ProyekController::class, 'chart'])->name('proyek.chart');
    });

    ///TENTANG
    // Tentang Karyawan routes (KaryawanController)
    Route::prefix('admin/tentang/karyawan') ->name('admin.tentang.karyawan.') ->group(function () {
            Route::get('/', [KaryawanController::class, 'index'])->name('index');
            Route::get('/create', [KaryawanController::class, 'create'])->name('create');
            Route::post('/', [KaryawanController::class, 'store'])->name('store');
            Route::get('/{id}/edit', [KaryawanController::class, 'edit'])->name('edit');
            Route::put('/{id}', [KaryawanController::class, 'update'])->name('update');
            Route::delete('/{id}', [KaryawanController::class, 'destroy'])->name('destroy');
        });

    // Tentang Karyawan - Galeri Karyawan

    Route::prefix('admin/tentang/karyawan/galeri') ->name('admin.tentang.karyawan.galeri.') ->group(function () {

            Route::get('/create', [AGaleriKaryawanController::class, 'create']) ->name('create');
            Route::post('/', [AGaleriKaryawanController::class, 'store'])->name('store');
            Route::get('/{id}/edit', [AGaleriKaryawanController::class, 'edit']) ->name('edit');
            Route::put('/{id}', [AGaleriKaryawanController::class, 'update'])->name('update');
            Route::delete('/{id}', [AGaleriKaryawanController::class, 'destroy'])->name('destroy');
        });


    // Tentang Perusahaan routes (PerusahaanController)
    Route::prefix('admin/tentang/perusahaan')->name('admin.tentang.perusahaan.')->group(function () {
            Route::get('/', [PerusahaanController::class, 'index'])->name('index');
            Route::get('/create', [PerusahaanController::class, 'create'])->name('create');
            Route::post('/', [PerusahaanController::class, 'store'])->name('store');
            Route::get('/{id}/edit', [PerusahaanController::class, 'edit'])->name('edit');
            Route::put('/{id}', [PerusahaanController::class, 'update'])->name('update');
            Route::delete('/{id}', [PerusahaanController::class, 'destroy'])->name('destroy');
        });

    // Tentang Penghargaan routes (PenghargaanController)
    Route::prefix('admin/tentang/penghargaan')->name('admin.tentang.penghargaan.')->group(function () {
            Route::get('/', [PenghargaanController::class, 'index'])->name('index');
            Route::get('/create', [PenghargaanController::class, 'create'])->name('create');
            Route::post('/', [PenghargaanController::class, 'store'])->name('store');
            Route::get('/{id}/edit', [PenghargaanController::class, 'edit'])->name('edit');
            Route::put('/{id}', [PenghargaanController::class, 'update'])->name('update');
            Route::delete('/{id}', [PenghargaanController::class, 'destroy'])->name('destroy');
        });

    // Komen routes (AKomenController)
    Route::prefix('admin/komen')->group(function () {
        Route::get('/', [AKomenController::class, 'index'])->name('komen.index');
        Route::get('/{id}/balas', [AKomenController::class, 'balas'])->name('komen.balas');
        Route::put('/{id}/balas', [AKomenController::class, 'storeBalasan'])->name('komen.storeBalasan');
        Route::delete('/{id}', [AKomenController::class, 'destroy'])->name('komen.destroy');
    });

    // Kontak routes (AKontakController)
    Route::prefix('admin/kontak')->group(function () {
        Route::get('/', [AKontakController::class, 'index'])->name('kontak.index');
        Route::get('/create', [AKontakController::class, 'create'])->name('kontak.create');
        Route::post('/', [AKontakController::class, 'store'])->name('kontak.store');
        Route::get('/{id}/edit', [AKontakController::class, 'edit'])->name('kontak.edit');
        Route::put('/{id}', [AKontakController::class, 'update'])->name('kontak.update');
        Route::delete('/{id}', [AKontakController::class, 'destroy'])->name('kontak.destroy');
    });

    // Order routes (AOrderController)
    Route::prefix('admin/order')->name('admin.order.')->group(function () {
        Route::get('/', [AOrderController::class, 'index'])->name('index');
        Route::get('/{id}', [AOrderController::class, 'show'])->name('show');
        Route::put('/{id}/status', [AOrderController::class, 'updateStatus'])->name('status');
        Route::delete('/{id}', [AOrderController::class, 'destroy'])->name('destroy');
        Route::get('/export/excel', [AOrderController::class, 'exportExcel'])->name('export.excel');
        Route::get('/export/pdf', [AOrderController::class, 'exportPdf'])->name('export.pdf');
    });

    // Beranda routes (ABerandasController)
    // Beranda Routes
    Route::prefix('admin/berandas')->name('admin.berandas.')->group(function () {

        Route::get('/', [ABerandasController::class, 'index'])->name('index');
        Route::get('/create', [ABerandasController::class, 'create'])->name('create');
        Route::post('/', [ABerandasController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [ABerandasController::class, 'edit'])->name('edit');
        Route::put('/{id}', [ABerandasController::class, 'update'])->name('update');
        Route::delete('/{id}', [ABerandasController::class, 'destroy'])->name('destroy');
    });

    // Beranda Informasi
    Route::prefix('admin/berandas/informasi')->name('admin.berandas.informasi.')->group(function () {
        Route::get('/create', [AInformasiperusahaanController::class, 'create'])->name('create');
        Route::post('/', [AInformasiperusahaanController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [AInformasiperusahaanController::class, 'edit'])->name('edit');
        Route::put('/{id}', [AInformasiperusahaanController::class, 'update'])->name('update');
        Route::delete('/{id}', [AInformasiperusahaanController::class, 'destroy'])->name('destroy');
    });

    // Beranda Slogan Perusahaan
    Route::prefix('admin/berandas/slogan')->name('admin.berandas.slogan.')->group(function () {
        Route::get('/create', [ASloganperusahaanController::class, 'create'])->name('create');
        Route::post('/', [ASloganperusahaanController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [ASloganperusahaanController::class, 'edit'])->name('edit');
        Route::put('/{id}', [ASloganperusahaanController::class, 'update'])->name('update');
        Route::delete('/{id}', [ASloganperusahaanController::class, 'destroy'])->name('destroy');
    });

    // Beranda Statistik
    Route::prefix('admin/berandas/statistik')->name('admin.berandas.statistik.')->group(function () {
        Route::get('/create', [AStatistikController::class, 'create'])->name('create');
        Route::post('/', [AStatistikController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [AStatistikController::class, 'edit'])->name('edit');
        Route::put('/{id}', [AStatistikController::class, 'update'])->name('update');
        Route::delete('/{id}', [AStatistikController::class, 'destroy'])->name('destroy');
    });

    // Beranda Layanan
    Route::prefix('admin/berandas/layanan')->name('admin.berandas.layanan.')->group(function () {
        Route::get('/create', [ALayananController::class, 'create'])->name('create');
        Route::post('/', [ALayananController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [ALayananController::class, 'edit'])->name('edit');
        Route::put('/{id}', [ALayananController::class, 'update'])->name('update');
        Route::delete('/{id}', [ALayananController::class, 'destroy'])->name('destroy');
    });

    // Beranda Testimoni
    Route::prefix('admin/berandas/testimoni')->name('admin.berandas.testimoni.')->group(function () {
        Route::get('/create', [ATestimoniController::class, 'create'])->name('create');
        Route::post('/', [ATestimoniController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [ATestimoniController::class, 'edit'])->name('edit');
        Route::put('/{id}', [ATestimoniController::class, 'update'])->name('update');
        Route::delete('/{id}', [ATestimoniController::class, 'destroy'])->name('destroy');
    });

    // Beranda Klien
    Route::prefix('admin/berandas/klien')->name('admin.berandas.klien.')->group(function () {
        Route::get('/create', [AKlienController::class, 'create'])->name('create');
        Route::post('/', [AKlienController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [AKlienController::class, 'edit'])->name('edit');
        Route::put('/{id}', [AKlienController::class, 'update'])->name('update');
        Route::delete('/{id}', [AKlienController::class, 'destroy'])->name('destroy');
    });

    // PROSES KERJA routes (AProsesKerjaController)
    Route::prefix('admin/berandas/proseskerja')->name('admin.berandas.proseskerja.')->group(function () {
            Route::get('/', [AProseskerjaController::class, 'index'])->name('index');
            Route::get('/create', [AProseskerjaController::class, 'create'])->name('create');
            Route::post('/', [AProseskerjaController::class, 'store'])->name('store');
            Route::get('/{id}/edit', [AProseskerjaController::class, 'edit'])->name('edit');
            Route::put('/{id}', [AProseskerjaController::class, 'update'])->name('update');
            Route::delete('/{id}', [AProseskerjaController::class, 'destroy'])->name('destroy');
        });


    // FAQ routes (AFaqsController)
    Route::prefix('admin/berandas/faq')->name('admin.berandas.faq.')->group(function () {
            Route::get('/', [AFaqsController::class, 'index'])->name('index');
            Route::get('/create', [AFaqsController::class, 'create'])->name('create');
            Route::post('/', [AFaqsController::class, 'store'])->name('store');
            Route::get('/{id}/edit', [AFaqsController::class, 'edit'])->name('edit');
            Route::put('/{id}', [AFaqsController::class, 'update'])->name('update');
            Route::delete('/{id}', [AFaqsController::class, 'destroy'])->name('destroy');
        });

    // FAQ Proyek routes (AFaqproyekController)
    Route::prefix('admin/faqproyek')->name('admin.faqproyek.')->group(function () {
            Route::get('/', [AFaqproyekController::class, 'index'])->name('index');
            Route::get('/create', [AFaqproyekController::class, 'create'])->name('create');
            Route::post('/', [AFaqproyekController::class, 'store'])->name('store');
            Route::get('/{id}/edit', [AFaqproyekController::class, 'edit'])->name('edit');
            Route::put('/{id}', [AFaqproyekController::class, 'update'])->name('update');
            Route::delete('/{id}', [AFaqproyekController::class, 'destroy'])->name('destroy');
        });
});
