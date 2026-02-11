<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\{Pelanggan, Penjualan};

class PelangganController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pelanggans = Pelanggan::all();
        return view ('pelanggan.index', compact('pelanggans'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $pelanggans = Pelanggan::all();
        return view('pelanggan.create', compact('pelanggans'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

       $validated = $request->validate([
        'nama_pelanggan' => 'required',
        'alamat' => 'required',
       ]);

       Pelanggan::create($validated);
       return redirect()->route('pelanggan.index')->with('success', 'Pelanggan Berhasil ditambahkan');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Pelanggan $pelanggan)
    {
        $pelanggans = Pelanggan::all();
        return view('pelanggan.edit', compact('pelanggan', 'pelanggans'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Pelanggan $pelanggan)
    {
        $validated = $request->validate([
            'nama_pelanggan' => 'required',
            'alamat' => 'required',
        ]);

        $pelanggan->update($validated);

        return redirect()->route('pelanggan.index')->with('success', 'Data Pelanganberhasil di update');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Pelanggan $pelanggan)
    {
        $pelanggan->delete();
        return redirect()->route('pelanggan.index')->with('success', 'Data Pelanggan berhasil di hapus');
    }
}
