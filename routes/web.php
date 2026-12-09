<?php

use App\Http\Controllers\MahasiswaController;
use Illuminate\Support\Facades\Route;

Route::get('/', [MahasiswaController::class, 'form'])->name('mahasiswa.form');
Route::post('/simpan', [MahasiswaController::class, 'simpan'])->name('mahasiswa.simpan');
Route::get('/tampil', [MahasiswaController::class, 'tampil'])->name('mahasiswa.tampil');