<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Buyer;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\MarketplaceController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\OfferPhotoController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Provider;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

Route::get('/', LandingController::class)->name('landing');

// Foto penawaran material (tersimpan di database supaya tetap ada di Vercel)
Route::get('/foto-material/{image}', OfferPhotoController::class)->whereNumber('image')->name('offers.photo');

// Autentikasi
Route::middleware('guest')->group(function () {
    Route::get('/daftar', [RegisterController::class, 'create'])->name('register');
    Route::post('/daftar', [RegisterController::class, 'store']);
    Route::get('/masuk', [LoginController::class, 'create'])->name('login');
    Route::post('/masuk', [LoginController::class, 'store']);
});

Route::middleware('auth')->group(function () {
    Route::post('/keluar', [LoginController::class, 'destroy'])->name('logout');
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::get('/profil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profil/whatsapp', [ProfileController::class, 'whatsapp'])
        ->middleware('role:buyer,provider')->name('profile.whatsapp');
    Route::patch('/profil', [ProfileController::class, 'update'])->name('profile.update');

    // Notifikasi dalam aplikasi
    Route::get('/notifikasi', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifikasi/baca-semua', [NotificationController::class, 'readAll'])->name('notifications.readAll');
    Route::get('/notifikasi/{id}', [NotificationController::class, 'show'])->name('notifications.show');

    // Material Marketplace: semua peran yang sudah login
    Route::get('/katalog', [MarketplaceController::class, 'index'])->name('marketplace.index');
    Route::get('/katalog/{offer}', [MarketplaceController::class, 'show'])->name('marketplace.show');
    Route::post('/katalog/{offer}/laporkan', [ReportController::class, 'store'])->name('reports.store');

    // Penyedia material
    Route::middleware('role:provider')->prefix('penyedia')->name('provider.')->group(function () {
        Route::get('/', Provider\DashboardController::class)->name('dashboard');

        Route::resource('penawaran', Provider\MaterialOfferController::class)
            ->parameters(['penawaran' => 'offer'])
            ->except('show')
            ->names('offers');
        Route::delete('penawaran/{offer}/foto/{image}', [Provider\MaterialOfferController::class, 'destroyImage'])
            ->name('offers.images.destroy');

        // Permintaan pengadaan masuk
        Route::get('permintaan', [Provider\ProcurementItemController::class, 'index'])->name('requests.index');
        Route::post('permintaan/{item}/terima', [Provider\ProcurementItemController::class, 'accept'])->name('requests.accept');
        Route::post('permintaan/{item}/tolak', [Provider\ProcurementItemController::class, 'reject'])->name('requests.reject');

        Route::get('dampak', [Provider\ImpactController::class, 'index'])->name('impact.index');

        Route::get('kebutuhan-pasar', Provider\DemandController::class)->name('demand');
    });

    // Pengrajin / UMKM pembeli
    Route::middleware('role:buyer')->prefix('pengrajin')->name('buyer.')->group(function () {
        Route::get('/', Buyer\DashboardController::class)->name('dashboard');

        Route::get('kebutuhan/{need}/foto/{photo}', [Buyer\MaterialNeedController::class, 'photo'])
            ->whereNumber('photo')->name('needs.photo');
        Route::resource('kebutuhan', Buyer\MaterialNeedController::class)
            ->parameters(['kebutuhan' => 'need'])
            ->names('needs');

        // Production Material Planner
        Route::resource('rencana', Buyer\ProductionPlanController::class)
            ->parameters(['rencana' => 'plan'])
            ->names('plans');
        Route::post('rencana/{plan}/selesai', [Buyer\ProductionPlanController::class, 'complete'])->name('plans.complete');
        Route::post('rencana/{plan}/baris/{index}/kebutuhan', [Buyer\ProductionPlanController::class, 'createNeed'])
            ->whereNumber('index')->name('plans.needs.store');

        // Collective Fabric Matching
        Route::post('kebutuhan/{need}/matching', [Buyer\MatchingController::class, 'store'])->name('matching.store');
        Route::get('matching/{run}', [Buyer\MatchingController::class, 'show'])->name('matching.show');

        // Circular Impact Tracker (di atas permintaan/{procurement} supaya 'item' tidak tertangkap binding itu)
        Route::get('dampak', [Buyer\ImpactController::class, 'index'])->name('impact.index');
        Route::post('permintaan/item/{item}/dampak', [Buyer\ImpactController::class, 'store'])->name('impact.store');

        // Permintaan pengadaan
        Route::get('permintaan', [Buyer\ProcurementController::class, 'index'])->name('procurement.index');
        Route::get('permintaan/{procurement}', [Buyer\ProcurementController::class, 'show'])->name('procurement.show');
        Route::post('paket/{bundle}/permintaan', [Buyer\ProcurementController::class, 'store'])->name('procurement.store');
        Route::post('permintaan/{procurement}/batal', [Buyer\ProcurementController::class, 'cancel'])->name('procurement.cancel');
        Route::post('permintaan/{procurement}/cocokkan-ulang', [Buyer\ProcurementController::class, 'rematch'])->name('procurement.rematch');
        Route::post('permintaan/{procurement}/paket/{bundle}', [Buyer\ProcurementController::class, 'append'])->name('procurement.append');
    });

    // Administrator
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', Admin\DashboardController::class)->name('dashboard');

        Route::resource('kategori', Admin\CategoryController::class)
            ->parameters(['kategori' => 'category'])
            ->except('show')
            ->names('categories');

        Route::get('pengguna', [Admin\UserController::class, 'index'])->name('users.index');
        Route::get('pengguna/{user}', [Admin\UserController::class, 'show'])->name('users.show');
        Route::patch('pengguna/{user}/status', [Admin\UserController::class, 'updateStatus'])->name('users.status');

        Route::get('analitik', Admin\AnalyticsController::class)->name('analytics');

        Route::get('laporan', [Admin\ReportController::class, 'index'])->name('reports.index');
        Route::get('laporan/{report}', [Admin\ReportController::class, 'show'])->name('reports.show');
        Route::post('laporan/{report}/selesaikan', [Admin\ReportController::class, 'resolve'])->name('reports.resolve');
        Route::post('laporan/{report}/abaikan', [Admin\ReportController::class, 'dismiss'])->name('reports.dismiss');
    });
});
