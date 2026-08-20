<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Barang;

class BarangSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Barang::create([
            'gambar' => 'tkpro.jpg',
            'nama_barang' => 'segitiga tkpro',
            'id_jenis' => 1,
            'harga_beli' => 2000000,
            'harga_jual' => 3000000,
            'stok' => 500,
        ]);
    }
}
