<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Barang;
use App\Models\BarangMasuk;
use App\Models\BarangKeluar;
use App\Models\Supplier;

class DashboardController extends Controller
{
    public function index()
    {
        $total_barang = Barang::count();
        $total_barang_masuk = BarangMasuk::sum('jumlah');
        $total_barang_keluar = BarangKeluar::sum('jumlah');
        $total_supplier = Supplier::count();

        // Ambil data history terbaru untuk dikirim ke view
        $history_barang_masuk = BarangMasuk::latest()->take(5)->get();
        $history_barang_keluar = BarangKeluar::latest()->take(5)->get();

        return view('home.dashboard', compact(
            'total_barang',
            'total_barang_masuk',
            'total_barang_keluar',
            'total_supplier',
            'history_barang_masuk',
            'history_barang_keluar'
        ));
    }

    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
