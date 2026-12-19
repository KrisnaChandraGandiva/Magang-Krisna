<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleAndPermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            // Barang / Master Data
            ['name' => 'Lihat Barang', 'slug' => 'barang.view', 'module' => 'Barang'],
            ['name' => 'Tambah Barang', 'slug' => 'barang.create', 'module' => 'Barang'],
            ['name' => 'Ubah Barang', 'slug' => 'barang.edit', 'module' => 'Barang'],
            ['name' => 'Hapus Barang', 'slug' => 'barang.delete', 'module' => 'Barang'],
            ['name' => 'Transfer Barang Inter-Divisi', 'slug' => 'barang.transfer', 'module' => 'Barang'],

            // Transaksi Stok
            ['name' => 'Kelola Stok Masuk', 'slug' => 'stok.masuk', 'module' => 'Transaksi'],
            ['name' => 'Kelola Stok Keluar', 'slug' => 'stok.keluar', 'module' => 'Transaksi'],
            ['name' => 'Kelola Pemeliharaan', 'slug' => 'pemeliharaan.manage', 'module' => 'Transaksi'],

            // Permintaan Antar Divisi
            ['name' => 'Lihat Permintaan', 'slug' => 'request.view', 'module' => 'Permintaan'],
            ['name' => 'Ajukan Permintaan', 'slug' => 'request.create', 'module' => 'Permintaan'],
            ['name' => 'Proses Permintaan (Setuju/Tolak)', 'slug' => 'request.approve', 'module' => 'Permintaan'],

            // Manajemen Pengguna & Persetujuan Akun
            ['name' => 'Lihat Pengguna Divisi', 'slug' => 'user.view', 'module' => 'Pengguna'],
            ['name' => 'Kelola Pengguna Divisi', 'slug' => 'user.manage', 'module' => 'Pengguna'],
            ['name' => 'Kelola Semua Pengguna (Admin)', 'slug' => 'user.admin_manage', 'module' => 'Pengguna'],
            ['name' => 'Persetujuan Pendaftaran Akun', 'slug' => 'account_approval.manage', 'module' => 'Pengguna'],

            // Laporan & Log
            ['name' => 'Lihat & Ekspor Laporan', 'slug' => 'laporan.view', 'module' => 'Laporan'],
            ['name' => 'Lihat Log Aktivitas', 'slug' => 'log.view', 'module' => 'Sistem'],

            // Role & Divisi
            ['name' => 'Kelola Role & Akses', 'slug' => 'role.manage', 'module' => 'Sistem'],
            ['name' => 'Kelola Divisi', 'slug' => 'division.manage', 'module' => 'Sistem'],
        ];

        $createdPermissions = [];
        foreach ($permissions as $perm) {
            $createdPermissions[$perm['slug']] = Permission::firstOrCreate(['slug' => $perm['slug']], $perm);
        }

        // Roles
        // 1. Admin Utama (Global, Superadmin)
        $adminRole = Role::firstOrCreate(['slug' => 'admin_utama'], [
            'name' => 'Admin Utama',
            'is_global' => true,
            'description' => 'Akses penuh ke seluruh divisi dan pengaturan sistem',
        ]);
        $adminRole->permissions()->sync(array_column($createdPermissions, 'id'));

        // 2. Pimpinan Divisi (Read-Only per division)
        $pimpinanRole = Role::firstOrCreate(['slug' => 'pimpinan'], [
            'name' => 'Pimpinan',
            'is_global' => false,
            'description' => 'Melihat data barang, permintaan, dan laporan divisi (hanya baca)',
        ]);
        $pimpinanRole->permissions()->sync([
            $createdPermissions['barang.view']->id,
            $createdPermissions['request.view']->id,
            $createdPermissions['laporan.view']->id,
        ]);

        // 3. Pengelola Divisi (Full division manager + request items)
        $pengelolaRole = Role::firstOrCreate(['slug' => 'pengelola'], [
            'name' => 'Pengelola',
            'is_global' => false,
            'description' => 'Mengelola barang & pengguna divisi, mengajukan dan memproses permintaan antar divisi',
        ]);
        $pengelolaRole->permissions()->sync([
            $createdPermissions['barang.view']->id,
            $createdPermissions['barang.create']->id,
            $createdPermissions['barang.edit']->id,
            $createdPermissions['barang.delete']->id,
            $createdPermissions['stok.masuk']->id,
            $createdPermissions['stok.keluar']->id,
            $createdPermissions['pemeliharaan.manage']->id,
            $createdPermissions['request.view']->id,
            $createdPermissions['request.create']->id,
            $createdPermissions['request.approve']->id,
            $createdPermissions['user.view']->id,
            $createdPermissions['user.manage']->id,
            $createdPermissions['account_approval.manage']->id,
            $createdPermissions['laporan.view']->id,
        ]);

        // 4. Petugas Gudang Divisi (Inventory operational staff)
        $petugasRole = Role::firstOrCreate(['slug' => 'petugas_gudang'], [
            'name' => 'Petugas Gudang',
            'is_global' => false,
            'description' => 'Melihat dan mengoperasikan barang masuk, barang keluar, dan pemeliharaan di divisi sendiri',
        ]);
        $petugasRole->permissions()->sync([
            $createdPermissions['barang.view']->id,
            $createdPermissions['stok.masuk']->id,
            $createdPermissions['stok.keluar']->id,
            $createdPermissions['pemeliharaan.manage']->id,
            $createdPermissions['laporan.view']->id,
        ]);
    }
}
