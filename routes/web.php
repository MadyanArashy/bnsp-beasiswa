<?php

use App\Http\Controllers\PendaftaranController;
use App\Models\Beasiswa;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $beasiswas = Beasiswa::latest()->get();
    return view('form', compact('beasiswas'));
});

Route::post('/daftar', [PendaftaranController::class, "store"])->name('pendaftaran.store');
