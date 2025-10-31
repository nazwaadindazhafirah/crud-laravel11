<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MahasiswaController;

// Route untuk export PDF
Route::get('/mahasiswa/cetak-pdf', [MahasiswaController::class, 'cetakPDF'])->name('mahasiswa.cetakPDF');

// Route untuk export Excel
Route::get('/mahasiswa/export-excel', [MahasiswaController::class, 'exportExcel'])->name('mahasiswa.exportExcel');

// Route CRUD utama
Route::resource('mahasiswa', MahasiswaController::class);
