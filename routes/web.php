<?php

use App\Http\Controllers\PendaftaranController;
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
});

Route::post('/daftar', [PendaftaranController::class, "store"])->name('pendaftaran.store');
