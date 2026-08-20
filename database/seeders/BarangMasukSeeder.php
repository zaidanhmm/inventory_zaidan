<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\BarangMasuk;

class BarangMasukSeeder extends Seeder
{
    public function run(): void
    {
        BarangMasuk::create([
            'id_barang'   => 1,
            'id_supplier' => 1,
            'jumlah'      => 200,
        ]);
    }
}
