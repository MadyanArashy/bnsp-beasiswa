<?php

namespace App\Http\Controllers;

use App\Models\Pendaftaran;
use Illuminate\Http\Request;

class PendaftaranController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama'        => 'required|string|max:255',
            'email'       => 'required|email|max:255',
            // Regex valid untuk format nomor Indonesia: +62 / 62 / 08 diikuti angka
            'nomor_hp'    => [
                'required',
                'regex:/^(\+62|62|0)8[1-9][0-9]{6,11}$/'
            ],
            'semester'    => 'required|integer|min:1|max:14',
            'ipk'         => 'required|numeric|between:0,4.00',
            'berkas'      => 'required|file|mimes:pdf,jpg,png,zip,rar,svg,7z|max:2048',
            'beasiswa_id' => 'required|exists:beasiswas,id',
        ]);

        // Simpan file
        $filePath = $request->file('berkas')->store('berkas', 'public');

        // Ubah nama field 'berkas' ke 'file_path'
        $validated['file_path'] = $filePath;
        unset($validated['berkas']);

        // Simpan ke tabel pendaftarans
        Pendaftaran::create($validated);

        return redirect()->route('pendaftaran.index')
            ->with('success', 'Pendaftaran berhasil disimpan.');
    }



    /**
     * Display the specified resource.
     */
    public function show(Pendaftaran $pendaftaran)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Pendaftaran $pendaftaran)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Pendaftaran $pendaftaran)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Pendaftaran $pendaftaran)
    {
        //
    }
}
