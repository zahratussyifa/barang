<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Barang;

class BarangController extends Controller
{
    public function index()
    {
        $barang = Barang::paginate(5);
        return view('index', compact('barang'));
    }

    public function edit($kode_barang)
    {
        $barang = Barang::where('kode_barang', $kode_barang)->first();
        return view('edit', compact('barang'));
    }

    public function update(Request $request, $kode_barang)
    {
        $request->validate([
            'nama_barang' => 'required',
            'harga' => 'required|numeric'
        ]);

        Barang::where('kode_barang', $kode_barang)->update([
            'nama_barang' => $request->nama_barang,
            'harga' => $request->harga
        ]);

        return redirect()->route('index')->with('success', 'data berhasil diupdate');
    }
    public function destroy($kode_barang)
    {
        Barang::where('kode_barang', $kode_barang)->delete();
        return redirect()->route('index')->with('success', 'data berhasil di hapus');
    }
}
