<?php

use App\Http\Controllers\PinjamController;
use App\Http\Controllers\KaryawanController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\JenisBarangController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Response;


Route::middleware('role:admin')->group(function () {
    // Route::get('/tampil-laporan', [LaporanController::class, 'index']);
    Route::get('/tampil-laporan', function () {
        return view('laporan.index');
    })->name('tampil-laporan');

    Route::post('/barang', [BarangController::class, 'store'])->name('barang.store');
    Route::put('/barang/{id}', [BarangController::class, 'update'])->name('barang.update');
    Route::delete('/barang/{id}', [BarangController::class, 'destroy'])->name('barang.destroy');

    // In routes/web.php
    Route::post('/jenis-barang', [JenisBarangController::class, 'store'])->name('jenis.store');
    Route::put('/jenis-barang/{id}', [JenisBarangController::class, 'update'])->name('jenis.update');
    Route::delete('/jenis-barang/{id}', [JenisBarangController::class, 'destroy'])->name('jenis.destroy');

    Route::get('/status', [PinjamController::class, 'index'])
        ->name('status_pinjam.index');
    Route::post('/pinjam/{id}/kembalikan', [PinjamController::class, 'kembalikan'])
        ->name('pinjam.kembalikan');
    Route::post('/status-pinjam/filter', [PinjamController::class, 'filterByDate'])
        ->name('pinjam.filter');
    Route::post('/pinjam/konfirmasi/{id}', [PinjamController::class, 'konfirmasi'])
        ->name('pinjam.konfirmasi');
    Route::post('/pinjam/konfirmasi-permintaan/{id}', [PinjamController::class, 'konfirmasiPermintaan'])
        ->name('pinjam.konfirmasi-permintaan');
    Route::get('/pinjam', [PinjamController::class, 'index'])->name('pinjam.index');
    Route::get('/status-pinjam', [PinjamController::class, 'index'])->name('status-pinjam.index');


    Route::post('/barang-hilang', [PinjamController::class, 'hilang'])->name('barang-hilang');
    Route::post('/barang-hilang/selesai', [PinjamController::class, 'selesaiBarangHilang'])
        ->name('barang-hilang.selesai');

    Route::middleware(['role:admin'])->group(function () {
        Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
        Route::post('/laporan/filter', [LaporanController::class, 'filter'])->name('laporan.filter');
        Route::get('/laporan/hilang', [LaporanController::class, 'hilang'])->name('tampil-hilang');
        Route::get('/laporan/hilang/filter', [LaporanController::class, 'filterHilang']);

    });

    Route::prefix('user')->name('user.')->group(function () {
        Route::get('/', [KaryawanController::class, 'index'])->name('index');
        Route::post('/store', [KaryawanController::class, 'store'])->name('store');
        Route::get('/edit/{id}', [KaryawanController::class, 'edit'])->name('edit');
        Route::put('/update/{id}', [KaryawanController::class, 'update'])->name('update');
        Route::delete('/delete/{id}', [KaryawanController::class, 'destroy'])->name('delete');
    });
});


Route::middleware('role:admin,user')->group(function () {
    // Route::get('/dashboard', fn() => view('dashboard'));
    Route::get('/barang', [BarangController::class, 'index'])->name('barang.index');

    Route::get('/status-user', [PinjamController::class, 'indexUser'])
        ->name('status_pinjam.index_user');

    Route::get('/form', [PinjamController::class, 'create'])->name('form.index');
    Route::post('/form', [PinjamController::class, 'store'])->name('form.store');
    Route::post('/user/change-password', [KaryawanController::class, 'changePassword'])->name('user.change-password');

    Route::get('barang/notifications/user/check', [BarangController::class, 'checkNotificationsUser'])->name('barang.notifications.user.check');
    Route::post('barang/notifications/user/read/{idPinjam}', [BarangController::class, 'markNotificationRead'])->name('barang.notifications.read');
});

Route::get('barang/notifications/check', [BarangController::class, 'checkNotifications'])->name('barang.notifications.check');
Route::view('/about', 'credit.index');

// Route::get('/barang-hilang', function () {
//     return view('hilang.index');
// })->name('barang_hilang.index');

Route::get('/download', function () {
    $file = public_path() . "/logo.png";

    $headers = array(
        'Content-Type: application/png',
    );

    return Response::download($file, "input logo.png", $headers);
});


Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::post('/logout', [AuthController::class, 'logout']);
Route::get('/', function () {
    if (!session('logged_in')) {
        return redirect('/login');
    }
    return view('dashboard');
});
