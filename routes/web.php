<?php

use App\Http\Controllers\LaporanPDFController;
use App\Livewire\Auth\Login;
use App\Livewire\Informasi;
use App\Livewire\Laporan;
use Livewire\Volt\Volt;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

Route::get('/login', Login::class)->name('login');
Route::post('/logout', function () {
    Auth::logout();
    session()->invalidate();
    session()->regenerateToken();
    return redirect('/');
})->name('logout');

Route::get('/', App\Livewire\Beranda::class)->name('beranda');
Route::get('/lihat-prestasi', App\Livewire\LihatPrestasi::class)->name('lihat-prestasi');
Route::get('/laporan', Laporan::class)->name('laporan');
Route::get('/laporan/export-pdf', [LaporanPDFController::class, 'export'])->name('laporan.export-pdf');
Route::get('/galeri', App\Livewire\Galeri::class)->name('galeri');
Route::get('/informasi', Informasi::class)->name('informasi');