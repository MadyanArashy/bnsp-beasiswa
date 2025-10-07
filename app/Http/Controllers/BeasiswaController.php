<?php

namespace App\Http\Controllers;

use App\Models\Beasiswa;
use Illuminate\Http\Request;

class BeasiswaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $beasiswas = Beasiswa::latest()->paginate(10);
        return view('beasiswa.index', compact('beasiswas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('beasiswa.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validasi input
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'gelar' => 'required|in:SMA/K,D1,D2,D3,D4,S1,S2,S3,Profesi,Sp-1,Sp-2,Sertifikasi',
            'tipe' => 'required|in:Akademik,Non-Akademik',
            'tersedia' => 'required|boolean',
        ], [
            'nama.required' => 'Nama beasiswa wajib diisi',
            'nama.max' => 'Nama beasiswa maksimal 255 karakter',
            'gelar.required' => 'Jenjang pendidikan wajib dipilih',
            'gelar.in' => 'Jenjang pendidikan tidak valid',
            'tipe.required' => 'Tipe beasiswa wajib dipilih',
            'tipe.in' => 'Tipe beasiswa tidak valid',
            'tersedia.required' => 'Status ketersediaan wajib dipilih',
            'tersedia.boolean' => 'Status ketersediaan tidak valid',
        ]);

        // Simpan data ke database
        Beasiswa::create($validated);

        // Redirect dengan pesan sukses
        return redirect()->route('beasiswa.index')
            ->with('success', 'Beasiswa berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Beasiswa $beasiswa)
    {
        return view('beasiswa.show', compact('beasiswa'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $beasiswa = Beasiswa::find($id);
        return view('beasiswa.edit', compact('beasiswa'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Beasiswa $beasiswa)
    {
        // Validasi input
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'gelar' => 'required|in:SMA/K,D1,D2,D3,D4,S1,S2,S3,Profesi,Sp-1,Sp-2,Sertifikasi',
            'tipe' => 'required|in:Akademik,Non-Akademik',
            'tersedia' => 'required|boolean',
        ], [
            'nama.required' => 'Nama beasiswa wajib diisi',
            'nama.max' => 'Nama beasiswa maksimal 255 karakter',
            'gelar.required' => 'Jenjang pendidikan wajib dipilih',
            'gelar.in' => 'Jenjang pendidikan tidak valid',
            'tipe.required' => 'Tipe beasiswa wajib dipilih',
            'tipe.in' => 'Tipe beasiswa tidak valid',
            'tersedia.required' => 'Status ketersediaan wajib dipilih',
            'tersedia.boolean' => 'Status ketersediaan tidak valid',
        ]);

        // Update data di database
        $beasiswa->update($validated);

        // Redirect dengan pesan sukses
        return redirect()->route('beasiswa.index')
            ->with('success', 'Beasiswa berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Beasiswa $beasiswa)
    {
        // Hapus data dari database
        $beasiswa->delete();

        // Redirect dengan pesan sukses
        return redirect()->route('beasiswa.index')
            ->with('success', 'Beasiswa berhasil dihapus!');
    }
}
