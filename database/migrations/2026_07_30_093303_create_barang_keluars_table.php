<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('barang_keluars', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_barang');
            $table->string('nama_customer');
            $table->integer('jumlah');
            $table->timestamps();
        });

        // Relasi aman ke tabel barang
        Schema::table('barang_keluars', function (Blueprint $table) {
            if (Schema::hasTable('barangs')) {
                $table->foreign('id_barang')->references('id')->on('barangs')->onDelete('cascade');
            } elseif (Schema::hasTable('barang')) {
                $table->foreign('id_barang')->references('id')->on('barang')->onDelete('cascade');
            }
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('barang_keluars');
    }
};
