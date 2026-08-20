<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\BarangKeluar;

class BarangKeluarSeeder extends Seeder
{
    public function run(): void
    {
        BarangKeluar::create([
            'id_barang'     => 1,
            'nama_customer' => 'PT BOBAN exaust',
            'jumlah'        => 100,
        ]);
    }
}
