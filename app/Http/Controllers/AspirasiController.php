<?php

namespace App\Http\Controllers;

use App\Models\Aspirasi;
use App\Models\Murid;
use App\Models\Kategori;
use Illuminate\Http\Request;

class AspirasiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $semuaAspirasi = Aspirasi::all();
        return view('aspirasi.index', compact('semuaAspirasi'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $semuaKategori = Kategori::all();
        return view('aspirasi.create', compact('semuaKategori'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nisn' => 'required|exists:murids,nisn',
            'kategori_id' => 'required|exists:kategoris,id',
            'isi_aspirasi' => 'required|string',
            'lokasi' => 'required|string|max:255',
        ],[
            'nisn.required' => 'Murid wajib isi.',
            'nisn.exists' => 'Murid belum didaftarkan.',
            'kategori_id.required' => 'Kategori wajib dipilih.',
            'kategori_id.exists' => 'Kategori tidak valid.',
            'isi_aspirasi.required' => 'Isi aspirasi wajib diisi.',
            'isi_aspirasi.string' => 'Isi aspirasi harus berupa teks.',
            'lokasi.required' => 'Lokasi wajib diisi.',
            'lokasi.string' => 'Lokasi harus berupa teks.',
            'lokasi.max' => 'Lokasi maksimal 255 karakter.',
        ]);
        $murid = Murid::where('nisn', $request->nisn)->first();

        Aspirasi::create([
            'murid_id' => $murid->id,
            'kategori_id' => $request->kategori_id,
            'isi_aspirasi' => $request->isi_aspirasi,
            'lokasi' => $request->lokasi,
        ]);

        return redirect()->route('aspirasi.index')->with('catatan', 'Aspirasi berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Aspirasi $aspirasi)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Aspirasi $aspirasi)
    {
        $semuaKategori = Kategori::all();
        $datayangdiedit = Aspirasi::find($aspirasi->id);
        return view('aspirasi.edit', compact('datayangdiedit', 'semuaKategori'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Aspirasi $aspirasi)
    {
        $request->validate([
            'nisn' => 'required|exists:murids,nisn',
            'kategori_id' => 'required|exists:kategoris,id',
            'isi_aspirasi' => 'required|string',
            'lokasi' => 'required|string|max:255',
        ],[
            'nisn.required' => 'Murid wajib isi.',
            'nisn.exists' => 'Murid belum didaftarkan.',
            'kategori_id.required' => 'Kategori wajib dipilih.',
            'kategori_id.exists' => 'Kategori tidak valid.',
            'isi_aspirasi.required' => 'Isi aspirasi wajib diisi.',
            'isi_aspirasi.string' => 'Isi aspirasi harus berupa teks.',
            'lokasi.required' => 'Lokasi wajib diisi.',
            'lokasi.string' => 'Lokasi harus berupa teks.',
            'lokasi.max' => 'Lokasi maksimal 255 karakter.',
        ]);
        $murid = Murid::where('nisn', $request->nisn)->first();

        Aspirasi::where('id', $aspirasi->id)->update([
            'murid_id' => $murid->id,
            'kategori_id' => $request->kategori_id,
            'isi_aspirasi' => $request->isi_aspirasi,
            'lokasi' => $request->lokasi,
            'status' => $request->status,
            'feedback' => $request->feedback,
        ]);

        return redirect()->route('aspirasi.index')->with('catatan', 'Aspirasi berhasil diubah.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Aspirasi $aspirasi)
    {
        Aspirasi::destroy($aspirasi->id);
        return redirect()->route('aspirasi.index')->with('catatan', 'Aspirasi berhasil dihapus.');
    }
}
