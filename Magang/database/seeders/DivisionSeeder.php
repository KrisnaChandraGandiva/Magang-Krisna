<?php

namespace Database\Seeders;

use App\Models\Division;
use Illuminate\Database\Seeder;

class DivisionSeeder extends Seeder
{
    public function run(): void
    {
        $divisions = [
            [
                'name' => 'Lalu Lintas (Lalin)',
                'code' => 'LALIN',
                'description' => 'Bidang Lalu Lintas Jalan dan Perlengkapan Jalan',
                'is_active' => true,
            ],
            [
                'name' => 'Angkutan',
                'code' => 'ANGKUTAN',
                'description' => 'Bidang Angkutan Darat dan Sungai',
                'is_active' => true,
            ],
            [
                'name' => 'Perparkiran',
                'code' => 'PARKIR',
                'description' => 'Bidang Pengelolaan Perparkiran dan Retribusi',
                'is_active' => true,
            ],
            [
                'name' => 'Terminal',
                'code' => 'TERMINAL',
                'description' => 'Bidang Pengelolaan Terminal dan UPTD',
                'is_active' => true,
            ],
        ];

        foreach ($divisions as $divisionData) {
            Division::firstOrCreate(['code' => $divisionData['code']], $divisionData);
        }
    }
}
