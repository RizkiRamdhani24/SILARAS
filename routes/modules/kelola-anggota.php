<?php

use App\Http\Controllers\Anggota\KelolaAnggotaController;
use Illuminate\Support\Facades\Route;

Route::middleware('role.petugas')
    ->prefix('petugas')
    ->name('petugas.')
    ->group(function () {
        Route::get('/anggota/tambah', [KelolaAnggotaController::class, 'create'])
            ->name('anggota.create');
        Route::post('/anggota', [KelolaAnggotaController::class, 'store'])
            ->name('anggota.store');
        Route::get('/anggota/kartu', [KelolaAnggotaController::class, 'kartu'])
            ->name('anggota.kartu');
        Route::get('/anggota', [KelolaAnggotaController::class, 'index'])
            ->name('anggota');
        Route::get('/anggota/{id}/edit', [KelolaAnggotaController::class, 'edit'])
            ->whereNumber('id')
            ->name('anggota.edit');
        Route::put('/anggota/{id}', [KelolaAnggotaController::class, 'update'])
            ->whereNumber('id')
            ->name('anggota.update');
        Route::patch('/anggota/{id}/aktifkan', [KelolaAnggotaController::class, 'aktifkan'])
            ->whereNumber('id')
            ->name('anggota.aktifkan');

        Route::patch('/anggota/{id}/nonaktifkan', [KelolaAnggotaController::class, 'nonaktifkan'])
            ->whereNumber('id')
            ->name('anggota.nonaktifkan');
    });
