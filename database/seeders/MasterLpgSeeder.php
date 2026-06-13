<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MasterLpgSeeder extends Seeder
{
    public function run()
    {
        DB::table('master_lpgs')->truncate();
        DB::table('master_lpgs')->insert([
            'nama_pangkalan' => 'Pangkalan Utama Mitra Gas',
            'nama_produk'    => 'LPG 3Kg Bersubsidi',
            'stok_gudang'    => 100,
            'harga_beli'     => 18500,
            'harga_jual'     => 21000,
            'created_at'     => now(),
            'updated_at'     => now(),
        ]);
    }
}