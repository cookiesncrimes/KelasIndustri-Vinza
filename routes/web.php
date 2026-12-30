<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PenggunaController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\SupplierController;
Route::get('/', fn () => view('welcome'));
Route::get('/home', [HomeController::class, 'index'])->name('home');
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
Route::resource('barang', BarangController::class)->except(['show']);
Route::resource('pelanggan', PelangganController::class)->except(['show']);
Route::resource('supplier', SupplierController::class)->except(['show']);
Route::resource('pengguna', PenggunaController::class)->except(['show']);
