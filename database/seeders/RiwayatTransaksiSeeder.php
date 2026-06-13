<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RiwayatTransaksiSeeder extends Seeder
{
    public function run()
    {
        DB::table('riwayat_transaksis')->truncate();
        DB::table('riwayat_transaksis')->insert([
            [
                'nik' => '1111111111111111',
                'nama_pelanggan' => 'Rahmat',
                'jumlah_beli' => 1,
                'harga_satuan' => 21000,
                'total_bayar' => 21000,
                'created_at' => now()->subDays(2),
                'updated_at' => now()->subDays(2),
            ],
            [
                'nik' => '2222222222222222',
                'nama_pelanggan' => 'Dani',
                'jumlah_beli' => 2,
                'harga_satuan' => 21000,
                'total_bayar' => 42000,
                'created_at' => now()->subDays(1),
                'updated_at' => now()->subDays(1),
            ],
            [
                'nik' => '3333333333333333',
                'nama_pelanggan' => 'Lilis',
                'jumlah_beli' => 1,
                'harga_satuan' => 21000,
                'total_bayar' => 21000,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}