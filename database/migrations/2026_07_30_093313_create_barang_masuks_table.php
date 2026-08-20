<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('barang_masuks', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_barang');
            $table->unsignedBigInteger('id_supplier');
            $table->integer('jumlah');
            $table->timestamps();
        });

        // Tambahkan Foreign Key secara opsional jika tabelnya ada
        Schema::table('barang_masuks', function (Blueprint $table) {
            if (Schema::hasTable('barangs')) {
                $table->foreign('id_barang')->references('id')->on('barangs')->onDelete('cascade');
            } elseif (Schema::hasTable('barang')) {
                $table->foreign('id_barang')->references('id')->on('barang')->onDelete('cascade');
            }

            if (Schema::hasTable('suppliers')) {
                $table->foreign('id_supplier')->references('id')->on('suppliers')->onDelete('cascade');
            } elseif (Schema::hasTable('supplier')) {
                $table->foreign('id_supplier')->references('id')->on('supplier')->onDelete('cascade');
            }
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('barang_masuks');
    }
};
