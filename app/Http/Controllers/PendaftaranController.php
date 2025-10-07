<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pendaftaran;

class PendaftaranController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Contoh: tampilkan daftar pendaftar
        $pendaftarans = Pendaftaran::latest()->get();
        return view('pendaftaran.index', compact('pendaftarans'));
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
            // Nomor HP: +62 / 62 / 08 diikuti angka 8–13 digit
            'nomor_hp' => [
                'required',
                'regex:/^(?:\+62|62|0)[-\s]*8[1-9](?:[-\s]*\d){7,12}$/'
            ],
            'semester'    => 'required|integer|min:1|max:14',
            'ipk'         => 'required|numeric|between:0,4.00',
            'berkas'      => 'required|file|mimes:pdf,jpg,png,zip,rar,svg,7z|max:2048',
            'beasiswa_id' => 'required|exists:beasiswas,id',
        ]);

        // Simpan file ke storage/app/public/berkas
        $filePath = $request->file('berkas')->store('berkas', 'public');

        // Ubah nama field 'berkas' ke 'file_path'
        $validated['file_path'] = $filePath;
        unset($validated['berkas']);

        // Simpan ke tabel pendaftarans
        Pendaftaran::create($validated);

        return redirect()->route('index')
            ->with('success', 'Pendaftaran berhasil disimpan.');
    }
}
