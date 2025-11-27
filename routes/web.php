<?php

use App\Http\Controllers\PinjamController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\LaporanController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Response;

Route::get('/login', function () {
    return view('auth');
});

Route::get('/', function () {
    return view('laporan.index');
});

Route::get('/barang', [BarangController::class, 'index'])->name('barang.index');
Route::post('/barang', [BarangController::class, 'store'])->name('barang.store');
Route::put('/barang/{id}', [BarangController::class, 'update'])->name('barang.update');
Route::delete('/barang/{id}', [BarangController::class, 'destroy'])->name('barang.destroy');

Route::get('/status', [PinjamController::class, 'index'])
    ->name('status_pinjam.index');
Route::post('/pinjam/{id}/kembalikan', [PinjamController::class, 'kembalikan'])
     ->name('pinjam.kembalikan');
Route::post('/barang-hilang', [PinjamController::class, 'hilang'])->name('barang-hilang');
Route::post('/barang-hilang/selesai', [PinjamController::class, 'selesaiBarangHilang'])
     ->name('barang-hilang.selesai');

Route::get('/form', [PinjamController::class, 'create'])->name('form.index');
Route::post('/form', [PinjamController::class, 'store'])->name('form.store');

Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
Route::post('/laporan/filter', [LaporanController::class, 'filter'])->name('laporan.filter');
Route::get('/laporan/hilang', [LaporanController::class, 'hilang'])->name('tampil-hilang');

// Route::get('/barang-hilang', function () {
//     return view('hilang.index');
// })->name('barang_hilang.index');

Route::get('/download', function () {
    $file = public_path()."/logo.png";

    $headers = array(
        'Content-Type: application/png',
    );

    return Response::download($file, "input logo.png", $headers);
});
