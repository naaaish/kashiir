
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\KasirController;
use App\Http\Controllers\OwnerController;
use App\Http\Controllers\MenuController;

// Halaman awal
Route::get('/', function () {
    return redirect()->route('login');
});

// Login
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// Semua pengguna yang sudah login
Route::middleware('auth')->group(function () {

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // KHUSUS KASIR
    Route::middleware('role:kasir')->group(function () {

        Route::get('/home-kasir', [KasirController::class, 'index'])
            ->name('home-kasir');

        Route::post('/kasir/transaksi', [KasirController::class, 'store'])
            ->name('kasir.transaksi.store');

        Route::get('/kasir/transaksi/{transaksi}/struk', [KasirController::class, 'struk'])
            ->name('kasir.transaksi.struk');
    });

    // KHUSUS OWNER
    Route::middleware('role:owner')->group(function () {

        Route::get('/home-owner', [OwnerController::class, 'dashboard'])
            ->name('owner.dashboard');

        Route::get('/owner/laporan/unduh', [OwnerController::class, 'unduhLaporan'])
            ->name('owner.laporan.unduh');

        Route::get('/owner/prediksi', [OwnerController::class, 'prediksi'])
            ->name('owner.prediksi.index');

        Route::get('/owner/prediksi-data', [OwnerController::class, 'dataPrediksi'])
            ->name('owner.prediksi.data');

        Route::post('/transaksi/import', [OwnerController::class, 'importTransaksi'])
            ->name('owner.transaksi.import');

        Route::get('/owner/grafik-data', [OwnerController::class, 'dataGrafik'])
            ->name('owner.grafik.data');

        // Kelola menu
        Route::prefix('owner')->name('owner.')->group(function () {
            Route::resource('menu', MenuController::class)
                ->only(['index', 'store', 'update', 'destroy']);
        });
    });
});
