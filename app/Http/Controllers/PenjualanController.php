<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\{Barang, Pelanggan, Penjualan};

class PenjualanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $penjualans=Penjualan::with('pelanggan')->latest()->get();

        return view('penjualan.index', compact('penjualans'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $pelanggans = Pelanggan::all();
        return view('penjualan.create', compact('pelanggans'));


    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         $request->validate([
        'faktur' => 'required',
        'no_pelanggan' => 'required',
        'tanggal_penjualan' => 'required',
        ]);

        Penjualan::create($request->all());
        return redirect()->route('penjualan.index')->with('success', 'Data penjualan berhasil ditambahkan');


    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($faktur)
    {
        $penjualan = Penjualan::where('faktur', $faktur)->firstOrFail();
        $pelanggans = Pelanggan::all();
        return view('penjualan.edit', compact('penjualan', 'pelanggans'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Penjualan $penjualan, $faktur)
    {
        $penjualan = Penjualan::where('faktur', $faktur)->firstOrFail();

        $request->validate([
            'no_pelanggan' => 'required|exists:pelanggans,no_pelanggan',
            'tanggal_penjualan' => 'required|date'
        ]);

        $penjualan->update($request->all());
        return redirect()->route('penjualan.index')->with('success', 'Penjualan berhasil diupdate!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Penjualan $penjualan ,$faktur)
    {
        $penjualan = Penjualan::where('faktur', $faktur)->firstOrFail();
        $penjualan->delete();
        return redirect()->route('penjualan.index')->with('success', 'Penjualan berhasil dihapus!');
    }
}
