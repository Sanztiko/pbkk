<?php

use App\Http\Controllers\MahasiswaController;
use Illuminate\Support\Facades\Route;

Route::get('/', [MahasiswaController::class, 'index'])->name('mahasiswa.index');

Route::get('/mahasiswa', [MahasiswaController::class, 'index']);

Route::get('/mahasiswa/Create', [MahasiswaController::class, 'create'])->name('mahasiswa.create');

Route::post('/mahasiswa', [MahasiswaController::class, 'store'])->name('mahasiswa.store');

Route::get('/mahasiswa/create', [MahasiswaController::class, 'create'])->name('mahasiswa.create');

Route::get('/mahasiswa/edit/{index}', [MahasiswaController::class, 'edit']);

Route::post('/mahasiswa/update/{index}', [MahasiswaController::class, 'update']);

Route::post('/mahasiswa/delete/{index}', [MahasiswaController::class, 'delete']);
