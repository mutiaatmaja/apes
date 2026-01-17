<?php

namespace App\Http\Controllers;

use App\Models\Murid;
use Illuminate\Http\Request;

class MuridController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $semuaMurid = Murid::all();
        return view('murid.index', compact('semuaMurid'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('murid.create');
        
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nisn' => 'required|string|max:255',
            'nama_murid' => 'required|string|max:255',
            'kelas' => 'required|string|max:255',
        ],[
            'nisn.required' => 'NISN wajib diisi.',
            'nisn.string' => 'NISN harus berupa teks.',
            'nisn.max' => 'NISN maksimal 255 karakter.',
            'nama_murid.required' => 'Nama murid wajib diisi.',
            'nama_murid.string' => 'Nama murid harus berupa teks.',
            'nama_murid.max' => 'Nama murid maksimal 255 karakter.',
            'kelas.required' => 'Kelas wajib diisi.',
            'kelas.string' => 'Kelas harus berupa teks.',
            'kelas.max' => 'Kelas maksimal 255 karakter.',
        ]);

        Murid::create($request->all());

        return redirect()->route('murid.index')->with('catatan', 'Murid berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Murid $murid)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Murid $murid)
    {
        $datayangdiedit = Murid::find($murid->id);
        return view('murid.edit', compact('datayangdiedit'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Murid $murid)
    {
        $request->validate([
            'nisn' => 'required|string|max:255',
            'nama_murid' => 'required|string|max:255',
            'kelas' => 'required|string|max:255',
        ],[
            'nisn.required' => 'NISN wajib diisi.',
            'nisn.string' => 'NISN harus berupa teks.',
            'nisn.max' => 'NISN maksimal 255 karakter.',
            'nama_murid.required' => 'Nama murid wajib diisi.',
            'nama_murid.string' => 'Nama murid harus berupa teks.',
            'nama_murid.max' => 'Nama murid maksimal 255 karakter.',
            'kelas.required' => 'Kelas wajib diisi.',
            'kelas.string' => 'Kelas harus berupa teks.',
            'kelas.max' => 'Kelas maksimal 255 karakter.',
        ]);

        Murid::where('id', $murid->id)->update([
            'nisn' => $request->nisn,
            'nama_murid' => $request->nama_murid,
            'kelas' => $request->kelas,
        ]);

        return redirect()->route('murid.index')->with('catatan', 'Murid berhasil ditambahkan.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Murid $murid)
    {
        Murid::destroy($murid->id);
        return redirect()->route('murid.index')->with('catatan', 'Murid berhasil dihapus.');
    }
}
