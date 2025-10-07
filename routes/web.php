<?php

use App\Http\Controllers\PendaftaranController;
use App\Http\Controllers\BeasiswaController;
use App\Models\Beasiswa;
use App\Models\Pendaftaran;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $beasiswas = Beasiswa::latest()->get();
    return view('form', compact('beasiswas'));
})->name('index');

Route::get('/list', function () {
    $pendaftarans = Pendaftaran::latest()->get();
    $beasiswas = Beasiswa::latest()->get();
    return view('table', compact('beasiswas', 'pendaftarans'));
})->name('pendaftaran.index');

Route::get('/beasiswa', [BeasiswaController::class, 'index'])->name('beasiswa.index');
Route::get('/beasiswa/create', [BeasiswaController::class, 'create'])->name('beasiswa.create');
Route::get('/beasiswa/{id}', [BeasiswaController::class, 'edit'])->name('beasiswa.edit');
Route::post('/beasiswa', [BeasiswaController::class, 'store'])->name('beasiswa.store');
Route::put('/beasiswa/{id}', [BeasiswaController::class, 'update'])->name('beasiswa.update');
Route::delete('/beasiswa', [BeasiswaController::class, 'destroy'])->name('beasiswa.destroy');

Route::post('/daftar', [PendaftaranController::class, "store"])->name('pendaftaran.store');
