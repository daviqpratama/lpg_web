<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Membuat akun Agen
        User::create([
            'name' => 'Agen LPG Pratama',
            'email' => 'agen@gmail.com',
            'password' => Hash::make('12345678'),
            'role' => 'agen', // Pastikan kolom role sudah ada di database melalui migrasi sebelumnya
        ]);

    }
}