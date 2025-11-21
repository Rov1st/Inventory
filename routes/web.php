<?php

use App\Http\Controllers\PinjamController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Response;

Route::get('/login', function () {
    return view('auth');
});

Route::get('/', function () {
    return view('laporan.index');
});

Route::get('/barang', function () {
    return view('barang.index');
})->name('barang.index');
Route::get('/barangedit', function () {
    return view('barang.edit');
})->name('barang.edit');

Route::get('/status', [PinjamController::class, 'index'])
    ->name('status_pinjam.index');
Route::post('/pinjam/{id}/kembalikan', [PinjamController::class, 'kembalikan'])
     ->name('pinjam.kembalikan');

Route::get('/form', [PinjamController::class, 'create'])->name('form.index');
Route::post('/form', [PinjamController::class, 'store'])->name('form.store');

Route::get('/download', function () {
    $file = public_path()."/logo.png";

    $headers = array(
        'Content-Type: application/png',
    );

    return Response::download($file, "input logo.png", $headers);
});
