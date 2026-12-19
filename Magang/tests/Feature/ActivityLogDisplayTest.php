<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\Division;
use App\Models\KategoriBarang;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ActivityLogDisplayTest extends TestCase
{
    use RefreshDatabase;

    public function test_activity_log_displays_division_names_instead_of_foreign_key_ids(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'division_id' => null,
            'status' => 'approved',
        ]);
        $lalin = Division::create(['name' => 'Lalu Lintas (Lalin)', 'code' => 'LALIN', 'is_active' => true]);
        $angkutan = Division::create(['name' => 'Angkutan', 'code' => 'ANGKUTAN', 'is_active' => true]);
        $oldCategory = KategoriBarang::create(['nama_kategori' => 'Perlengkapan Lama']);
        $newCategory = KategoriBarang::create(['nama_kategori' => 'Perlengkapan Baru']);

        ActivityLog::create([
            'user_id' => $admin->id,
            'user_name' => $admin->name,
            'role_name' => 'Admin Utama',
            'division_name' => 'Global',
            'action_type' => 'barang_updated',
            'description' => 'Nama pengguna Nama Lama diubah menjadi Nama Baru.',
            'old_data' => [
                'name' => 'Nama Lama',
                'division_id' => $lalin->id,
                'kategori_id' => $oldCategory->id,
                'updated_at' => '2026-10-01T01:02:03.000000Z',
            ],
            'new_data' => [
                'name' => 'Nama Baru',
                'division_id' => $angkutan->id,
                'kategori_id' => $newCategory->id,
                'updated_at' => '2026-10-02T05:06:07.000000Z',
            ],
        ]);

        $response = $this->actingAs($admin)->get(route('admin.activity_logs.index'));

        $response->assertOk()
            ->assertSee('<details class="mt-2" open>', false)
            ->assertSee('Nama Pengguna')
            ->assertSee('Nama Lama')
            ->assertSee('Nama Baru')
            ->assertSee('Divisi')
            ->assertSee('Lalu Lintas (Lalin)')
            ->assertSee('Angkutan')
            ->assertSee('Perlengkapan Lama')
            ->assertSee('Perlengkapan Baru')
            ->assertDontSee('Updated At')
            ->assertDontSee('01 Oktober 2026')
            ->assertDontSee('02 Oktober 2026')
            ->assertDontSee('Division Id');
    }

    public function test_activity_log_hides_system_timestamps_and_labels_division_name_changes(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        ActivityLog::create([
            'user_id' => $admin->id,
            'user_name' => $admin->name,
            'role_name' => 'Admin Utama',
            'division_name' => 'Global',
            'action_type' => 'user_updated',
            'description' => 'Data pengguna diperbarui.',
            'old_data' => ['updated_at' => '2026-10-02T05:06:07.000000Z'],
            'new_data' => ['updated_at' => '2026-10-02T05:07:07.000000Z'],
        ]);

        ActivityLog::create([
            'user_id' => $admin->id,
            'user_name' => $admin->name,
            'role_name' => 'Admin Utama',
            'division_name' => 'Global',
            'action_type' => 'division_updated',
            'description' => 'Divisi diperbarui.',
            'old_data' => ['name' => 'Lalu Lintas (Lalin)', 'updated_at' => '2026-10-02T05:06:07.000000Z'],
            'new_data' => ['name' => 'Lalu Lintas', 'updated_at' => '2026-10-02T05:07:07.000000Z'],
        ]);

        $response = $this->actingAs($admin)->get(route('admin.activity_logs.index'));

        $response->assertOk()
            ->assertSee('Tidak ada perubahan field data yang tercatat')
            ->assertSee('Perubahan waktu sistem tidak ditampilkan sebagai perubahan data.')
            ->assertSee('Nama Divisi')
            ->assertSee('Lalu Lintas (Lalin)')
            ->assertSee('Lalu Lintas')
            ->assertDontSee('Updated At')
            ->assertDontSee('Nama Pengguna');
    }
}
