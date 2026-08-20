<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\BarangMasuk;
use App\Models\Supplier;
use Illuminate\Http\Request;

class BarangMasukController extends Controller
{
    public function index()
    {
        $barangMasuk = BarangMasuk::with(['barang', 'supplier'])->get();
        return view('home.barang_masuk.index', compact('barangMasuk'));
    }

    public function create()
    {
        $barang = Barang::all();
        $supplier = Supplier::all();
        return view('home.barang_masuk.create', compact('barang', 'supplier'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_barang'   => 'required',
            'id_supplier' => 'required',
            'jumlah'      => 'required|numeric',
        ]);

        $id = $request->id_barang;
        $barang = Barang::find($id);

        if ($barang) {
            $barang->increment('stok', $request->jumlah);
        }

        BarangMasuk::create([
            'id_barang'   => $request->id_barang,
            'id_supplier' => $request->id_supplier,
            'jumlah'      => $request->jumlah,
        ]);

        return redirect()->route('barang_masuk.index')->with('success', 'Barang Masuk berhasil ditambah');
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        $barangMasuk = BarangMasuk::findOrFail($id);
        $barang = Barang::all();
        $supplier = Supplier::all();

        return view('home.barang_masuk.edit', compact('barangMasuk', 'barang', 'supplier'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'id_barang'   => 'required',
            'id_supplier' => 'required',
            'jumlah'      => 'required|numeric',
        ]);

        $barangMasuk = BarangMasuk::findOrFail($id);

        // 1. Kurangi stok pada barang LAMA (sebelum diedit)
        $barangLama = Barang::find($barangMasuk->id_barang);
        if ($barangLama) {
            $barangLama->decrement('stok', $barangMasuk->jumlah);
        }

        // 2. Tambah stok pada barang BARU (pilihan di form)
        $barangBaru = Barang::find($request->id_barang);
        if ($barangBaru) {
            $barangBaru->increment('stok', $request->jumlah);
        }

        // 3. Update data transaksi barang masuk
        $barangMasuk->update([
            'id_barang'   => $request->id_barang,
            'id_supplier' => $request->id_supplier,
            'jumlah'      => $request->jumlah,
        ]);

        return redirect()->route('barang_masuk.index')->with('success', 'Data barang masuk berhasil diupdate');
    }

    public function destroy(string $id)
    {
        $barangMasuk = BarangMasuk::findOrFail($id);
        $barang = Barang::find($barangMasuk->id_barang);

        if ($barang) {
            $barang->decrement('stok', $barangMasuk->jumlah);
        }

        $barangMasuk->delete();

        return redirect()->route('barang_masuk.index')->with('success', 'Data barang masuk berhasil dihapus');
    }
}
