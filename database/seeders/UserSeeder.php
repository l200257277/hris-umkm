<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // nama, email, peran, jabatan, tanggal masuk
        $data = [
            ['Admin UMKM', 'admin@hris.test', 'admin', 'Pemilik', '2024-01-01'],
            ['Budi Karyawan', 'karyawan@hris.test', 'karyawan', 'Staf Penjualan', '2025-03-01'],
            ['Siti Rahmawati', 'siti@hris.test', 'karyawan', 'Kasir', '2025-06-10'],
            ['Andi Pratama', 'andi@hris.test', 'karyawan', 'Staf Gudang', '2025-08-04'],
            ['Dewi Lestari', 'dewi@hris.test', 'karyawan', 'Manajer Operasional', '2024-05-13'],
            ['Rizky Saputra', 'rizky@hris.test', 'karyawan', 'Staf Marketing', '2025-11-17'],
            ['Nabila Putri', 'nabila@hris.test', 'karyawan', 'Staf Keuangan', '2026-02-02'],
        ];

        foreach ($data as [$name, $email, $role, $jabatan, $tanggalMasuk]) {
            // lewati kalau email sudah ada, supaya tidak Duplicate entry
            if (User::where('email', $email)->exists()) {
                continue;
            }

            User::factory()->create([
                'name' => $name,
                'email' => $email,
                'role' => $role,
                'jabatan' => $jabatan,
                'tanggal_masuk' => $tanggalMasuk,
            ]);
        }
    }
}