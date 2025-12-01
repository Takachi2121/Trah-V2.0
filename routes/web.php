<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\RumahGue\GaleriController;
use App\Http\Controllers\RumahGue\ListRumahController;
use App\Http\Controllers\RumahGue\KategoriController;
use App\Http\Controllers\TrahController;
use App\Http\Middleware\cekLogin;
use Illuminate\Support\Facades\Route;

Route::prefix('/')->group(function () {
    Route::get('/', [HomeController::class, 'index'])->name('home');
    Route::get('galeri', [HomeController::class, 'galeri'])->name('galeri');
});

Route::prefix('adminTrahPropertindo')->group(function () {
    Route::get('/', [AuthController::class, 'adminLogin'])->name('adminLogin');
    Route::post('login', [AuthController::class, 'authLogin'])->name('auth');
    Route::post('logout', [AuthController::class, 'logout'])->name('logout');

    Route::prefix('galeri')->middleware(cekLogin::class)->group(function () {
        Route::get('home', [TrahController::class, 'index'])->name('galeriTrah');
        Route::get('tambah', [TrahController::class, 'tambah'])->name('tambahGaleriTrah');
        Route::post('store', [TrahController::class, 'store'])->name('storeGaleriTrah');
        Route::get('edit/{id}', [TrahController::class, 'edit'])->name('editGaleriTrah');
        Route::put('update/{id}', [TrahController::class, 'update'])->name('updateGaleriTrah');
        Route::delete('delete/{id}', [TrahController::class, 'delete'])->name('deleteGaleriTrah');
    });

    Route::prefix('kategori')->middleware(cekLogin::class)->group(function () {
        Route::get('home', [KategoriController::class, 'index'])->name('kategoriRumah');
        Route::post('store', [KategoriController::class, 'store'])->name('storeKategoriRumah');
        Route::put('update/{id}', [KategoriController::class, 'update'])->name('updateKategoriRumah');
        Route::delete('delete/{id}', [KategoriController::class, 'destroy'])->name('deleteKategoriRumah');
    });

    Route::prefix('list-rumah')->middleware(cekLogin::class)->group(function () {
        Route::get('home', [ListRumahController::class, 'index'])->name('listRumah');
        Route::get('tambah', [ListRumahController::class, 'tambah'])->name('tambahListRumah');
        Route::post('store', [ListRumahController::class, 'store'])->name('storeListRumah');
        Route::get('edit/{id}', [ListRumahController::class, 'edit'])->name('editListRumah');
        Route::put('update/{id}', [ListRumahController::class, 'update'])->name('updateListRumah');
        Route::delete('delete/{id}', [ListRumahController::class, 'destroy'])->name('deleteListRumah');
    });

    Route::prefix('galeri-rumah')->middleware(cekLogin::class)->group(function () {
        Route::get('home', [GaleriController::class, 'index'])->name('galeriRumah');
        Route::get('tambah', [GaleriController::class, 'tambah'])->name('tambahGaleriRumah');
        Route::post('store', [GaleriController::class, 'store'])->name('storeGaleriRumah');
        Route::get('edit/{id}', [GaleriController::class, 'edit'])->name('editGaleriRumah');
        Route::put('update/{id}', [GaleriController::class, 'update'])->name('updateGaleriRumah');
        Route::delete('delete/{id}', [GaleriController::class, 'delete'])->name('deleteGaleriRumah');
    });
});
