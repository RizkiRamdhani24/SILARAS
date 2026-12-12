<?php

use App\Http\Controllers\Anggota\NotifikasiController;
use App\Http\Controllers\Petugas\NotifikasiController as PetugasNotifikasiController;
use Illuminate\Support\Facades\Route;

Route::middleware('role.anggota')
    ->prefix('anggota/notifikasi')
    ->name('anggota.notifikasi.')
    ->group(function () {
        Route::get('/', [NotifikasiController::class, 'index'])
            ->name('index');

        Route::post('/{id}/buka', [NotifikasiController::class, 'buka'])
            ->whereNumber('id')
            ->name('buka');
    });

Route::middleware('role.petugas')
    ->prefix('petugas/notifikasi')
    ->name('petugas.notifikasi.')
    ->group(function () {
        Route::get('/', [PetugasNotifikasiController::class, 'index'])
            ->name('index');

        Route::post('/{id}/buka', [PetugasNotifikasiController::class, 'buka'])
            ->whereNumber('id')
            ->name('buka');
    });
