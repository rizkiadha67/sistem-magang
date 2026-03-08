<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\SuratController;

// Public Routes
Route::get('/', [PublicController::class , 'pusatKarir'])->name('pusat-karir');
Route::get('/lowongan', [PublicController::class , 'daftarLowongan'])->name('lowongan.index');
Route::get('/lowongan/{id}', [PublicController::class , 'detailLowongan'])->name('lowongan.show');
Route::get('/mitra', [PublicController::class , 'daftarMitra'])->name('mitra.index');
Route::get('/layanan', [PublicController::class , 'daftarLayanan'])->name('layanan.index');
Route::get('/kontak', [PublicController::class , 'kontak'])->name('kontak');

Route::get('/tentang', function () {
    return view('tentang');
})->name('tentang');

Route::get('/faq', function () {
    return view('faq');
})->name('faq');

// Admin / Print Routes
Route::middleware(['web', 'auth'])->group(function () {
    Route::get('/admin/cetak-surat/{lamaran}', [SuratController::class , 'cetakPengantar'])->name('surat.pengantar');
});
