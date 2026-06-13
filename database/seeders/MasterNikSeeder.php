<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MasterNikSeeder extends Seeder
{
    public function run()
    {
        // Bersihkan tabel terlebih dahulu sebelum di-insert baru
        DB::table('master_niks')->truncate();

        $names = [
            'Rahmat Hidayat', 'Dani Setiawan', 'Lilis Suryani', 'Ujang Saepudin', 'Ahmad Pratama',
            'Siti Aminah', 'Budi Santoso', 'Eko Sulistyo', 'Dewi Lestari', 'Sri Wahyuni',
            'Agus Harahap', 'Megawati Sukma', 'Joko Widodo', 'Prabowo Subianto', 'Anies Baswedan',
            'Ganjar Pranowo', 'Suryo Kasih', 'Rina Wijaya', 'Hendra Wijaya', 'Andi Wijaya',
            'Taufik Hidayat', 'Bambang Pamungkas', 'Gita Gutawa', 'Raisa Andriana', 'Isyana Sarasvati',
            'Tulus Wijaya', 'Rizky Febian', 'Sule Sutisna', 'Andre Taulany', 'Raffi Ahmad',
            'Nagita Slavina', 'Atta Halilintar', 'Aurel Hermansyah', 'Thariq Halilintar', 'Fuji An',
            'Fadly Faisal', 'Frans Faisal', 'Haji Faisal', 'Dewi Zuhriati', 'Gading Marten',
            'Gisella Anastasia', 'Gempi Nora', 'Rafathar Malik', 'Rayyanza Malik', 'Cipung',
            'Baim Wong', 'Paula Verhoeven', 'Kiano Wong', 'Kenzo Wong', 'Deddy Corbuzier'
        ];

        $data = [];
        for ($i = 0; $i < 50; $i++) {
            // Aturan Bisnis: 35 data awal 'subsidi' (kuota 3), 15 data akhir 'mikro' (kuota 8)
            $role = ($i < 35) ? 'subsidi' : 'mikro';
            $kuota = ($role === 'subsidi') ? 3 : 8;

            $data[] = [
                // Menghasilkan NIK unik sepanjang 16 digit: 3273000000000001 dst.
                'nik' => '3273' . str_pad($i + 1, 12, '0', STR_PAD_LEFT),
                'nama_pelanggan' => $names[$i],
                'role' => $role,
                'kuota_bulanan' => $kuota,
                'status_subsidi' => 'Terverifikasi',
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        // Insert massal langsung 50 data sekaligus agar cepat
        DB::table('master_niks')->insert($data);
    }
}