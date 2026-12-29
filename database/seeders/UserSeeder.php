<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Admin UMKM',
            'email' => 'admin@hris.test',
            'role' => 'admin',
            'jabatan' => 'Pemilik',
            'tanggal_masuk' => '2024-01-01',
        ]);

        User::factory()->create([
            'name' => 'Budi Karyawan',
            'email' => 'karyawan@hris.test',
            'role' => 'karyawan',
            'jabatan' => 'Staf Penjualan',
            'tanggal_masuk' => '2025-03-01',
        ]);
    }
}
