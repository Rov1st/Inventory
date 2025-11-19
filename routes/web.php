<?php

use Illuminate\Support\Facades\Route;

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


Route::get('/status', function () {
    return view('status_pinjam.index');
})->name('status_pinjam.index');

Route::get('/form', function () {
    return view('form.index');
})->name('form.index');

Route::get('/download', function () {
    $file = public_path()."/logo.png";

    $headers = array(
        'Content-Type: application/png',
    );

    return Response::download($file, "input logo.png", $headers);
});