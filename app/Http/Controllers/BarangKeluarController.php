<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\BarangKeluar;
use Illuminate\Http\Request;

class BarangKeluarController extends Controller
{
    public function index()
    {
        $barangKeluar = BarangKeluar::with('barang')->get();
        return view('home.barang_keluar.index', compact('barangKeluar'));
    }

    public function create()
    {
        $barang = Barang::all();
        return view('home.barang_keluar.create', compact('barang'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_barang'     => 'required',
            'nama_customer' => 'required',
            'jumlah'        => 'required|numeric'
        ]);

        $id = $request->id_barang;
        $barang = Barang::find($id);

        // Pengecekan stok terlebih dahulu
        if ($barang->stok < $request->jumlah) {
            return redirect()->route('barang_keluar.create')->with('error', 'Stok barang tidak mencukupi');
        }

        // Proses pengurangan stok barang
        $barang->decrement('stok', $request->jumlah);

        BarangKeluar::create([
            'id_barang'     => $request->id_barang,
            'nama_customer' => $request->nama_customer,
            'jumlah'        => $request->jumlah
        ]);

        return redirect()->route('barang_keluar.index')->with('success', 'Barang Keluar berhasil ditambah');
    }

    public function edit(string $id)
    {
        $barangKeluar = BarangKeluar::findOrFail($id);
        $barang = Barang::all();

        return view('home.barang_keluar.edit', compact('barangKeluar', 'barang'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'id_barang'     => 'required',
            'nama_customer' => 'required',
            'jumlah'        => 'required|numeric'
        ]);

        $barangKeluar = BarangKeluar::findOrFail($id);
        $barang = Barang::findOrFail($request->id_barang);

        // Kembalikan stok lama dulu ke tabel barang
        $barang->increment('stok', $barangKeluar->jumlah);

        // Cek apakah stok cukup dengan jumlah baru
        if ($barang->stok < $request->jumlah) {
            // Jika tidak cukup, kurangi lagi dengan stok lama (rollback)
            $barang->decrement('stok', $barangKeluar->jumlah);
            return redirect()->back()->with('error', 'Stok barang tidak mencukupi');
        }

        // Kurangi stok dengan jumlah yang baru
        $barang->decrement('stok', $request->jumlah);

        // Update data barang keluar
        $barangKeluar->update([
            'id_barang'     => $request->id_barang,
            'nama_customer' => $request->nama_customer,
            'jumlah'        => $request->jumlah,
        ]);

        return redirect()->route('barang_keluar.index')->with('success', 'Data barang keluar berhasil diupdate');
    }

    public function destroy(string $id)
    {
        $barangKeluar = BarangKeluar::findOrFail($id);
        $barang = Barang::find($barangKeluar->id_barang);

        if ($barang) {
            // Kembalikan stok barang karena transaksi dibatalkan/dihapus
            $barang->increment('stok', $barangKeluar->jumlah);
        }

        $barangKeluar->delete();

        return redirect()->route('barang_keluar.index')->with('success', 'Data barang keluar berhasil dihapus');
    }
}
