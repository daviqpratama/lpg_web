<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('master_lpgs', function (Blueprint $table) {
            // Menambahkan kolom kuota_bulanan setelah kolom stok_gudang
            $table->integer('kuota_bulanan')->default(0)->after('stok_gudang');
        });
    }

    public function down(): void
    {
        Schema::table('master_lpgs', function (Blueprint $table) {
            $table->dropColumn('kuota_bulanan');
        });
    }
};