<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Supplier;

class SupplierSeeder extends Seeder
{
    public function run(): void
    {
        Supplier::create([
            'nama_supplier' => 'PT tkpro',
            'alamat'        => 'Jl. bandung',
            'no_telp'       => '098736129',
        ]);
    }
}
