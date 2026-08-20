<?php

namespace App\Http\Controllers;

use App\Models\Jenis;
use Illuminate\Http\Request;

class JenisController extends Controller
{
    public function index()
    {
        $jenis = Jenis::all();
        return view('home.jenis.index', compact('jenis'));
    }

    public function create()
    {
        return view('home.jenis.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_jenis' => 'required|max:45'
        ]);

        Jenis::create([
            'nama_jenis' => $request->nama_jenis
        ]);

        return redirect()->route('jenis.index')->with('success', 'Data jenis berhasil ditambahkan');
    }

    public function edit(string $id)
    {
        $jenis = Jenis::findOrFail($id);
        return view('home.jenis.edit', compact('jenis'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'nama_jenis' => 'required|max:45'
        ]);

        $jenis = Jenis::findOrFail($id);

        $jenis->update([
            'nama_jenis' => $request->nama_jenis
        ]);

        return redirect()->route('jenis.index')->with('success', 'Data jenis berhasil diubah');
    }

    public function destroy(string $id)
    {
        $jenis = Jenis::findOrFail($id);
        $jenis->delete();

        return redirect()->route('jenis.index')->with('success', 'Data berhasil dihapus');
    }
}
