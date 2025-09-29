<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controller\BeritaController;

Route::get('/', function () {
    return view('index');
});
Route::get('/profil', function () {
    return view('profil');
});
Route::get('/berita', function () {
    return view('berita');
});
Route::get('/ekstrakulikuler', function () {
    return view('ekstrakulikuler');
});
Route::get('/galeri', function () {
    return view('galeri');
});


// Route::middleware(['auth','admin',])->group(function () {
Route::get('berita', [BeritaController::class, 'index'])->name('berita.index');
// });
