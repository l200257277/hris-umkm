<?php

namespace Database\Seeders;

use App\Models\LeaveType;
use Illuminate\Database\Seeder;

class LeaveTypeSeeder extends Seeder
{
    public function run(): void
    {
        $data = ['Cuti Tahunan' => 12, 'Cuti Sakit' => 14, 'Cuti Penting' => 3];

        foreach ($data as $nama => $kuota) {
            LeaveType::firstOrCreate(['nama' => $nama], ['kuota_hari' => $kuota]);
        }
    }
}