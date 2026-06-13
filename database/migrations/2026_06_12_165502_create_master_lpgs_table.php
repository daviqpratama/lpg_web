<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('master_lpgs', function (Blueprint $table) {
            $table->id();
            $table->string('nama_pangkalan');
            $table->string('nama_produk')->default('LPG 3Kg Bersubsidi');
            $table->integer('stok_gudang')->default(100);
            $table->integer('harga_beli')->default(18500);  // Harga modal dari agen
            $table->integer('harga_jual')->default(21000);  // Harga HET ke konsumen
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('master_lpgs');
    }
};