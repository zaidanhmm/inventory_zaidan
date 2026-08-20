<?php

use App\Http\Controllers\BarangController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\BarangMasukController;
use App\Http\Controllers\BarangKeluarController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\JenisController;
use App\Http\Controllers\LoginController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('login');
});

Route::get('/login', [LoginController::class, 'showLogin'])->name('login');
Route::post('/actionLogin', [LoginController::class, 'actionLogin'])->name('actionLogin');
Route::get('/logout', [LoginController::class, 'actionLogout'])->name('actionLogout');

Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');

    Route::get('/user', [UserController::class, 'index'])->name('user.index');
    Route::get('/user/tambah', [UserController::class, 'create'])->name('user.create');
    Route::post('/user/simpan', [UserController::class, 'store'])->name('user.store');
    Route::get('/user/edit{id}', [UserController::class, 'edit'])->name('user.edit');
    Route::post('/user/update{id}', [UserController::class, 'update'])->name('user.update');
    Route::get('/user/hapus{id}', [UserController::class, 'destroy'])->name('user.destroy');

    Route::get('/barang', [BarangController::class, 'index'])->name('barang.index');
    Route::get('/barang/tambah', [BarangController::class, 'create'])->name('barang.create');
    Route::post('/barang/simpan', [BarangController::class, 'store'])->name('barang.store');
    Route::get('/barang/edit{id}', [BarangController::class, 'edit'])->name('barang.edit');
    Route::post('/barang/update{id}', [BarangController::class, 'update'])->name('barang.update');
    Route::get('/barang/hapus{id}', [BarangController::class, 'destroy'])->name('barang.destroy');

    Route::get('/jenis', [JenisController::class, 'index'])->name('jenis.index');
    Route::get('/jenis/tambah', [JenisController::class, 'create'])->name('jenis.create');
    Route::post('/jenis/simpan', [JenisController::class, 'store'])->name('jenis.store');
    Route::get('/jenis/edit{id}', [JenisController::class, 'edit'])->name('jenis.edit');
    Route::post('/jenis/update{id}', [JenisController::class, 'update'])->name('jenis.update');
    Route::get('/jenis/hapus{id}', [JenisController::class, 'destroy'])->name('jenis.destroy');

    Route::get('/supplier', [SupplierController::class, 'index'])->name('supplier.index');
    Route::get('/supplier/tambah', [SupplierController::class, 'create'])->name('supplier.create');
    Route::post('/supplier/simpan', [SupplierController::class, 'store'])->name('supplier.store');
    Route::get('/supplier/edit{id}', [SupplierController::class, 'edit'])->name('supplier.edit');
    Route::post('/supplier/update{id}', [SupplierController::class, 'update'])->name('supplier.update');
    Route::get('/supplier/hapus{id}', [SupplierController::class, 'destroy'])->name('supplier.destroy');

    Route::get('/barang_masuk', [BarangMasukController::class, 'index'])->name('barang_masuk.index');
    Route::get('/barang_masuk/tambah', [BarangMasukController::class, 'create'])->name('barang_masuk.create');
    Route::post('/barang_masuk/simpan', [BarangMasukController::class, 'store'])->name('barang_masuk.store');
    Route::get('/barang_masuk/edit{id}', [BarangMasukController::class, 'edit'])->name('barang_masuk.edit');
    Route::post('/barang_masuk/update{id}', [BarangMasukController::class, 'update'])->name('barang_masuk.update');

    Route::get('/barang_keluar', [BarangKeluarController::class, 'index'])->name('barang_keluar.index');
    Route::get('/barang_keluar/tambah', [BarangKeluarController::class, 'create'])->name('barang_keluar.create');
    Route::post('/barang_keluar/simpan', [BarangKeluarController::class, 'store'])->name('barang_keluar.store');
    Route::get('/barang_keluar/edit{id}', [BarangKeluarController::class, 'edit'])->name('barang_keluar.edit');
    Route::post('/barang_keluar/update{id}', [BarangKeluarController::class, 'update'])->name('barang_keluar.update');
});
