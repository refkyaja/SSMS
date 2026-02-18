<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\AkademikController;
use App\Http\Controllers\SaranaController; // TAMBAHKAN INI
use App\Http\Controllers\PPDBController;

// Home
Route::get('/', [HomeController::class, 'index'])->name('home');

// Profil Sekolah
Route::prefix('profil')->name('profil.')->group(function () {
    Route::get('/sejarah', [ProfilController::class, 'sejarah'])->name('sejarah');
    Route::get('/sambutan', [ProfilController::class, 'sambutan'])->name('sambutan');
    Route::get('/visi-misi', [ProfilController::class, 'visimisi'])->name('visimisi');
    Route::get('/program', [ProfilController::class, 'program'])->name('program');
    Route::get('/lokasi', [ProfilController::class, 'lokasi'])->name('lokasi');
});

// Akademik
Route::prefix('akademik')->name('akademik.')->group(function () {
    Route::get('/kegiatan', [AkademikController::class, 'kegiatan'])->name('kegiatan');
    Route::get('/prestasi', [AkademikController::class, 'prestasi'])->name('prestasi');
    Route::get('/ekstrakurikuler', [AkademikController::class, 'ekstrakurikuler'])->name('ekstrakurikuler');
    Route::get('/bahan-ajar', [AkademikController::class, 'bahanAjar'])->name('bahan-ajar');
});

// Sarana & Prasarana - PERBAIKI DISINI
Route::prefix('sarana')->name('sarana.')->group(function () {
    Route::get('/infrastruktur', [SaranaController::class, 'infrastruktur'])->name('infrastruktur');
    Route::get('/pembelajaran', [SaranaController::class, 'pembelajaran'])->name('pembelajaran');
});

// PPDB
Route::prefix('ppdb')->name('ppdb.')->group(function () {
    Route::get('/', [PPDBController::class, 'index'])->name('index');
    Route::post('/', [PPDBController::class, 'store'])->name('store');
    Route::get('/success', [PPDBController::class, 'success'])->name('success');
});

// Route lainnya (gunakan function dulu)
Route::get('/berita', function () {
    return view('berita.index', ['title' => 'Berita']);
})->name('berita.index');

Route::get('/galeri', function () {
    return view('galeri.index', ['title' => 'Galeri']);
})->name('galeri.index');

Route::prefix('layanan')->name('layanan.')->group(function () {
    Route::get('/buku-tamu', function () {
        return view('layanan.buku-tamu', ['title' => 'Buku Tamu']);
    })->name('buku-tamu');
    
    Route::get('/kontak', function () {
        return view('layanan.kontak', ['title' => 'Kontak Sekolah']);
    })->name('kontak');
});