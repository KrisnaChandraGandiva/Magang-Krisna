<?php

namespace Database\Seeders;

use App\Models\Barang;
use App\Models\Division;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $lalinDivision = Division::where('code', 'LALIN')->first();
        $angkutanDivision = Division::where('code', 'ANGKUTAN')->first();

        $adminRole = Role::where('slug', 'admin_utama')->first();
        $pimpinanRole = Role::where('slug', 'pimpinan')->first();
        $pengelolaRole = Role::where('slug', 'pengelola')->first();
        $petugasRole = Role::where('slug', 'petugas_gudang')->first();

        // 1. Admin Utama (Global, no division)
        User::updateOrCreate(
            ['email' => 'admin@dishub.local'],
            [
                'name' => 'Administrator Utama',
                'password' => bcrypt('password'),
                'role' => 'admin',
                'role_id' => $adminRole?->id,
                'division_id' => null,
                'status' => 'approved',
                'approved_at' => now(),
            ]
        );

        // 2. Pimpinan Divisi Lalin
        User::updateOrCreate(
            ['email' => 'pimpinan@dishub.local'],
            [
                'name' => 'H. Ahmad Syaukani, S.STP',
                'password' => bcrypt('password'),
                'role' => 'pimpinan',
                'role_id' => $pimpinanRole?->id,
                'division_id' => $lalinDivision?->id,
                'nip' => '19780512 200012 1 001',
                'status' => 'approved',
                'approved_at' => now(),
            ]
        );

        // 3. Pengelola Divisi Lalin
        User::updateOrCreate(
            ['email' => 'pengelola.lalin@dishub.local'],
            [
                'name' => 'Budi Santoso, S.T.',
                'password' => bcrypt('password'),
                'role' => 'pengelola',
                'role_id' => $pengelolaRole?->id,
                'division_id' => $lalinDivision?->id,
                'nip' => '19850314 201001 1 005',
                'status' => 'approved',
                'approved_at' => now(),
            ]
        );

        // 4. Petugas Gudang Divisi Lalin
        User::updateOrCreate(
            ['email' => 'petugas@dishub.local'],
            [
                'name' => 'Muhammad Rizky',
                'password' => bcrypt('password'),
                'role' => 'petugas_gudang',
                'role_id' => $petugasRole?->id,
                'division_id' => $lalinDivision?->id,
                'nip' => '19920820 201503 1 002',
                'status' => 'approved',
                'approved_at' => now(),
            ]
        );

        // 5. Pengelola Divisi Angkutan
        User::updateOrCreate(
            ['email' => 'pengelola.angkutan@dishub.local'],
            [
                'name' => 'Dewi Rahmawati, S.Tr.Tra',
                'password' => bcrypt('password'),
                'role' => 'pengelola',
                'role_id' => $pengelolaRole?->id,
                'division_id' => $angkutanDivision?->id,
                'nip' => '19881102 201202 2 004',
                'status' => 'approved',
                'approved_at' => now(),
            ]
        );

        // Update legacy users and barangs to assign default division if null
        if ($lalinDivision) {
            User::whereNull('division_id')
                ->where('role', '!=', 'admin')
                ->update(['division_id' => $lalinDivision->id]);

            Barang::whereNull('division_id')
                ->update(['division_id' => $lalinDivision->id]);
        }
    }
}
