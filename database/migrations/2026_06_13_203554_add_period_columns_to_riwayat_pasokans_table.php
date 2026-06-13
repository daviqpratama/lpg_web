<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('riwayat_pasokans', function (Blueprint $table) {
            // Menambahkan kolom pelacakan waktu setelah jumlah_pasok
            $table->integer('minggu_ke')->nullable()->after('jumlah_pasok');
            $table->integer('bulan_ke')->nullable()->after('minggu_ke');
            $table->integer('tahun')->nullable()->after('bulan_ke');
        });
    }

    public function down(): void
    {
        Schema::table('riwayat_pasokans', function (Blueprint $table) {
            $table->dropColumn(['minggu_ke', 'bulan_ke', 'tahun']);
        });
    }
};