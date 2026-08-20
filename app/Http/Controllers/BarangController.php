<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Jenis;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    public function index()
    {
        $barang = Barang::with('jenis')->get();
        return view('home.barang.index', compact('barang'));
    }

    public function create()
    {
        $jenis = Jenis::all();
        return view('home.barang.create', compact('jenis'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'gambar'      => 'nullable|image|mimes:jpg,png,jpeg|max:4096',
            'nama_barang' => 'required|max:45',
            'id_jenis'    => 'required',
            'harga_beli'  => 'required|numeric',
            'harga_jual'  => 'required|numeric',
            'stok'        => 'required|integer',
        ]);

        $fileName = 'nophoto.jpg';

        if ($request->hasFile('gambar')) {
            $fileName = 'gambar-' . uniqid() . '.' . $request->gambar->extension();
            $request->gambar->move(public_path('image'), $fileName);
        }

        Barang::create([
            'gambar'      => $fileName,
            'nama_barang' => $request->nama_barang,
            'id_jenis'    => $request->id_jenis,
            'harga_beli'  => $request->harga_beli,
            'harga_jual'  => $request->harga_jual,
            'stok'        => $request->stok,
        ]);

        return redirect()->route('barang.index')->with('success', 'Data barang berhasil ditambahkan');
    }

    public function edit(string $id)
    {
        $jenis = Jenis::all();
        $barang = Barang::findOrFail($id);
        return view('home.barang.edit', compact('barang', 'jenis'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'gambar'      => 'nullable|image|mimes:jpg,png,jpeg|max:4096',
            'nama_barang' => 'required|max:45',
            'id_jenis'    => 'required',
            'harga_beli'  => 'required|numeric',
            'harga_jual'  => 'required|numeric',
            'stok'        => 'required|integer',
        ]);

        $barang = Barang::findOrFail($id);

        if (!empty($request->gambar)) {
            if ($barang->gambar && $barang->gambar != 'nophoto.jpg' && file_exists(public_path('image/' . $barang->gambar))) {
                unlink(public_path('image/' . $barang->gambar));
            }

            $fileName = 'gambar-' . uniqid() . '.' . $request->gambar->extension();
            $request->gambar->move(public_path('image'), $fileName);
        } else {
            $fileName = $barang->gambar;
        }

        $barang->update([
            'gambar'      => $fileName,
            'nama_barang' => $request->nama_barang,
            'id_jenis'    => $request->id_jenis,
            'harga_jual'  => $request->harga_jual,
            'harga_beli'  => $request->harga_beli,
            'stok'        => $request->stok
        ]);

        return redirect()->route('barang.index')->with('success', 'Barang berhasil diupdate');
    }

    public function destroy(string $id)
    {
        $barang = Barang::findOrFail($id);

        if ($barang->gambar && $barang->gambar != 'nophoto.jpg' && file_exists(public_path('image/' . $barang->gambar))) {
            unlink(public_path('image/' . $barang->gambar));
        }

        $barang->delete();

        return redirect()->route('barang.index')->with('success', 'Barang berhasil dihapus');
    }
}
