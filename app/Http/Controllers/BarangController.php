<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\{Barang, Pelanggan, Penjualan};

class BarangController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $barangs = Barang::all();
        return view ('barang.index' , compact('barangs'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $barangs = Barang::all();
        return view('barang.create', compact('barangs'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated=$request->validate([
        'nama_barang' => 'required',
        'harga_barang' => 'required',
        ]);

        Barang::create($validated);
        return redirect()->route('barang.index')->with('success','Produk Berhasil Ditambahkan');
    }

    /**
     * Display the specified resource.
     */

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Barang $barang)
    {
        $barangs = Barang::all();
       return view('barang.edit',compact('barang', 'barangs'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Barang $barang)
    {
        $validated = $request->validate([
            'nama_barang' => 'required',
            'harga_barang' => 'required',

            ]);
            $barang->update($validated);

            return redirect()->route('barang.index')->with('success', 'Data Barang Berhasil DI Update');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Barang $barang)
    {
        $barang->delete();
        return redirect()->route('barang.index')->with('success' , 'Data Barang Berhasil Di hapus');
    }
}
