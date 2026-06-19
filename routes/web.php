<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\TeknisiController;
use App\Http\Controllers\PerangkatController;
use App\Http\Controllers\ServisController;
use App\Http\Controllers\DashboardController;

Route::get('/', [DashboardController::class, 'index']);

// Route::get('/', function () {
//     return view('welcome');
// });

// Route::get('/test', function () {
//     return 'BERHASIL';
// });

// Route::view('/', 'dashboard.index')->name('dashboard');

// Route::view('/pelanggan', 'pelanggan.index')->name('pelanggan');
// Route::view('/teknisi', 'teknisi.index')->name('teknisi');
// Route::view('/perangkat', 'perangkat.index')->name('perangkat');
// Route::view('/servis', 'servis.index')->name('servis');


// Pelanggan
Route::get('/pelanggan', [PelangganController::class, 'index'])->name('pelanggan.index');
Route::get('/pelanggan/tambah', [PelangganController::class, 'tambah'])->name('pelanggan.tambah');
Route::post('/pelanggan/simpan', [PelangganController::class, 'simpan'])->name('pelanggan.simpan');
Route::get('/pelanggan/ubah/{id}', [PelangganController::class, 'ubah'])->name('pelanggan.ubah');
Route::put('/pelanggan/update/{id}', [PelangganController::class, 'updateData'])->name('pelanggan.update');
Route::delete('/pelanggan/hapus/{id}', [PelangganController::class, 'hapus'])->name('pelanggan.hapus');

// import excel pelanggan
Route::post('/pelanggan/import',
    [PelangganController::class, 'importExcel'])
    ->name('pelanggan.import');

// Teknisi
Route::get('/teknisi', [TeknisiController::class, 'index'])->name('teknisi.index');
Route::get('/teknisi/tambah', [TeknisiController::class, 'tambah'])->name('teknisi.tambah');
Route::post('/teknisi/simpan', [TeknisiController::class, 'simpan'])->name('teknisi.simpan');
Route::get('/teknisi/ubah/{id}', [TeknisiController::class, 'ubah'])->name('teknisi.ubah');
Route::put('/teknisi/update/{id}', [TeknisiController::class, 'updateData'])->name('teknisi.update');
Route::delete('/teknisi/hapus/{id}', [TeknisiController::class, 'hapus'])->name('teknisi.hapus');

// Perangkat
Route::get('/perangkat', [PerangkatController::class, 'index'])->name('perangkat.index');
Route::get('/perangkat/tambah', [PerangkatController::class, 'tambah'])->name('perangkat.tambah');
Route::post('/perangkat/simpan', [PerangkatController::class, 'simpan'])->name('perangkat.simpan');
Route::get('/perangkat/ubah/{id}', [PerangkatController::class, 'ubah'])->name('perangkat.ubah');
Route::put('/perangkat/update/{id}', [PerangkatController::class, 'updateData'])->name('perangkat.update');
Route::delete('/perangkat/hapus/{id}', [PerangkatController::class, 'hapus'])->name('perangkat.hapus');


// Servis
Route::get('/servis', [ServisController::class, 'index'])->name('servis.index');
Route::get('/servis/tambah', [ServisController::class, 'tambah'])->name('servis.tambah');
Route::post('/servis/simpan', [ServisController::class, 'simpan'])->name('servis.simpan');
Route::get('/servis/ubah/{id}', [ServisController::class, 'ubah'])->name('servis.ubah');
Route::put('/servis/update/{id}', [ServisController::class, 'updateData'])->name('servis.update');
Route::delete('/servis/hapus/{id}', [ServisController::class, 'hapus'])->name('servis.hapus');

// export pdf sevis
Route::get('/servis/pdf', [ServisController::class, 'exportPdf'])
    ->name('servis.pdf');

// export pdf servis
Route::get('/servis/excel', [ServisController::class, 'exportExcel'])
    ->name('servis.excel');

// truk servis
Route::get('/servis/struk/{id}', [ServisController::class, 'struk'])
    ->name('servis.struk');

// STMP
Route::get('/servis/email', [ServisController::class, 'kirimEmail'])
    ->name('servis.email');


