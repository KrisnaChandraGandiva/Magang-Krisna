<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\Division;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\RoleAndPermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminUserManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_deactivate_an_approved_account_without_reopening_its_registration(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $division = Division::create(['name' => 'Angkutan', 'code' => 'ANGKUTAN', 'is_active' => true]);
        $user = User::factory()->create([
            'name' => 'Anggota Angkutan',
            'division_id' => $division->id,
            'status' => 'approved',
            'approved_at' => now(),
        ]);

        $this->from(route('admin.users.index'))
            ->actingAs($admin)
            ->post(route('admin.users.toggle_active', $user))
            ->assertRedirect(route('admin.users.index'));

        $this->assertSame('approved', $user->fresh()->status);
        $this->assertFalse($user->fresh()->is_active);

        $this->actingAs($admin)
            ->get(route('admin.approvals.index'))
            ->assertDontSee('Anggota Angkutan');

        $this->actingAs($user->fresh())
            ->get(route('dashboard'))
            ->assertRedirect(route('login'));

        $this->from(route('admin.users.index'))
            ->actingAs($admin)
            ->post(route('admin.users.toggle_active', $user))
            ->assertRedirect(route('admin.users.index'));

        $this->assertSame('approved', $user->fresh()->status);
        $this->assertTrue($user->fresh()->is_active);

        $this->actingAs($user->fresh())
            ->get(route('dashboard'))
            ->assertOk();
    }

    public function test_division_manager_can_reject_a_pending_registration_in_their_division(): void
    {
        $this->seed(RoleAndPermissionSeeder::class);

        $division = Division::create(['name' => 'Angkutan', 'code' => 'ANGKUTAN', 'is_active' => true]);
        $pengelolaRole = Role::where('slug', 'pengelola')->firstOrFail();
        $manager = User::factory()->create([
            'role' => 'pengelola',
            'role_id' => $pengelolaRole->id,
            'division_id' => $division->id,
        ]);
        $applicant = User::factory()->create([
            'name' => 'Pendaftar Angkutan',
            'division_id' => $division->id,
            'status' => 'pending',
        ]);

        $this->actingAs($manager)
            ->post(route('admin.approvals.reject', $applicant), [
                'rejection_reason' => 'Data pendaftaran belum lengkap.',
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('admin.approvals.index'));

        $this->assertSame('rejected', $applicant->fresh()->status);
        $this->assertSame('Data pendaftaran belum lengkap.', $applicant->fresh()->rejection_reason);
    }

    public function test_admin_user_index_page_renders(): void
    {
        $admin = User::factory()->create([
            'name' => 'Admin Test',
            'email' => 'admin@test.com',
            'role' => 'admin',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.users.index'));

        $response->assertOk();
        $response->assertSee('Manajemen Pengguna');
        $response->assertSee('Tambah Pengguna');
    }

    public function test_admin_user_create_page_renders(): void
    {
        $admin = User::factory()->create([
            'name' => 'Admin Test 2',
            'email' => 'admin2@test.com',
            'role' => 'admin',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.users.create'));

        $response->assertOk();
        $response->assertSee('Form Tambah Pengguna');
    }

    public function test_admin_can_edit_another_users_complete_profile(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['role' => 'admin']);
        $division = Division::create(['name' => 'Lalu Lintas', 'code' => 'LALIN', 'is_active' => true]);
        $user = User::factory()->create(['role' => 'petugas_gudang', 'division_id' => $division->id]);
        $oldName = $user->name;

        $response = $this->actingAs($admin)->put(route('admin.users.update', $user), [
            'name' => 'Petugas Diperbarui',
            'email' => $user->email,
            'phone' => '081234567890',
            'address' => 'Jl. Banjarmasin',
            'role' => 'pimpinan',
            'division_id' => $division->id,
            'profile_photo' => UploadedFile::fake()->image('admin-updated.webp'),
        ]);

        $response->assertSessionHasNoErrors()->assertRedirect(route('admin.users.index'));

        $user->refresh();
        $this->assertSame('Petugas Diperbarui', $user->name);
        $this->assertSame('081234567890', $user->phone);
        $this->assertSame('Jl. Banjarmasin', $user->address);
        $this->assertSame('pimpinan', $user->role);
        $this->assertNotNull($user->profile_photo);
        $this->assertTrue(Storage::disk('public')->exists($user->profile_photo));

        $activityLog = ActivityLog::where('action_type', 'user_updated')->latest()->firstOrFail();
        $this->assertStringContainsString($oldName, $activityLog->description);
        $this->assertStringContainsString('Petugas Diperbarui', $activityLog->description);
        $this->assertSame($oldName, $activityLog->old_data['name']);
        $this->assertSame('Petugas Diperbarui', $activityLog->new_data['name']);

        $this->actingAs($admin)
            ->get(route('admin.activity_logs.index'))
            ->assertOk()
            ->assertSee($oldName)
            ->assertSee('Petugas Diperbarui')
            ->assertSee('Sebelum')
            ->assertSee('Sesudah')
            ->assertSee('<details class="mt-2" open>', false);
    }

    public function test_admin_can_assign_pengelola_as_a_distinct_role(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $division = Division::create(['name' => 'Lalu Lintas', 'code' => 'LALIN', 'is_active' => true]);
        $user = User::factory()->create(['role' => 'petugas_gudang', 'division_id' => $division->id]);
        $pengelolaRole = Role::create([
            'name' => 'Pengelola',
            'slug' => 'pengelola',
            'is_global' => false,
            'description' => 'Pengelola divisi',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.users.edit', $user))
            ->assertOk()
            ->assertSee('Pengelola');

        $this->actingAs($admin)
            ->put(route('admin.users.update', $user), [
                'name' => $user->name,
                'email' => $user->email,
                'role' => 'pengelola',
                'division_id' => $division->id,
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('admin.users.index'));

        $this->assertSame('pengelola', $user->fresh()->role);
        $this->assertSame($pengelolaRole->id, $user->fresh()->role_id);
        $this->assertSame($division->id, $user->fresh()->division_id);
    }

    public function test_admin_edit_form_shows_and_updates_user_division(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $lalin = Division::create(['name' => 'Lalu Lintas', 'code' => 'LALIN', 'is_active' => true]);
        $angkutan = Division::create(['name' => 'Angkutan', 'code' => 'ANGKUTAN', 'is_active' => true]);
        $pengelolaRole = Role::create([
            'name' => 'Pengelola',
            'slug' => 'pengelola',
            'is_global' => false,
            'description' => 'Pengelola divisi',
        ]);
        $user = User::factory()->create([
            'role' => 'pengelola',
            'role_id' => $pengelolaRole->id,
            'division_id' => $lalin->id,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.users.edit', $user))
            ->assertOk()
            ->assertSee('Divisi / Bidang')
            ->assertSee('Lalu Lintas')
            ->assertSee('Angkutan');

        $this->actingAs($admin)
            ->put(route('admin.users.update', $user), [
                'name' => $user->name,
                'email' => $user->email,
                'role' => 'pengelola',
                'division_id' => $angkutan->id,
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('admin.users.index'));

        $this->assertSame($angkutan->id, $user->fresh()->division_id);
    }

    public function test_admin_cannot_clear_division_for_non_global_role_accidentally(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $lalin = Division::create(['name' => 'Lalu Lintas', 'code' => 'LALIN', 'is_active' => true]);
        $pengelolaRole = Role::create([
            'name' => 'Pengelola',
            'slug' => 'pengelola',
            'is_global' => false,
            'description' => 'Pengelola divisi',
        ]);
        $user = User::factory()->create([
            'role' => 'pengelola',
            'role_id' => $pengelolaRole->id,
            'division_id' => $lalin->id,
        ]);

        $this->actingAs($admin)
            ->put(route('admin.users.update', $user), [
                'name' => $user->name,
                'email' => $user->email,
                'role' => 'pengelola',
            ])
            ->assertSessionHasErrors('division_id');

        $this->assertSame($lalin->id, $user->fresh()->division_id);
    }

    public function test_division_manager_can_view_and_edit_pimpinan_in_their_division_only(): void
    {
        $lalin = Division::create(['name' => 'Lalu Lintas', 'code' => 'LALIN', 'is_active' => true]);
        $angkutan = Division::create(['name' => 'Angkutan', 'code' => 'ANGKUTAN', 'is_active' => true]);
        $userViewPermission = Permission::create([
            'name' => 'Lihat Pengguna Divisi',
            'slug' => 'user.view',
            'module' => 'Pengguna',
        ]);
        $pengelolaRole = Role::create([
            'name' => 'Pengelola',
            'slug' => 'pengelola',
            'is_global' => false,
        ]);
        $pengelolaRole->permissions()->attach($userViewPermission);
        $pengelola = User::factory()->create([
            'role' => 'pengelola',
            'role_id' => $pengelolaRole->id,
            'division_id' => $lalin->id,
        ]);
        $pimpinan = User::factory()->create([
            'name' => 'Pimpinan Lalin',
            'role' => 'pimpinan',
            'division_id' => $lalin->id,
        ]);
        $otherDivisionPimpinan = User::factory()->create([
            'name' => 'Pimpinan Angkutan',
            'role' => 'pimpinan',
            'division_id' => $angkutan->id,
        ]);

        $this->actingAs($pengelola)
            ->get(route('admin.users.index'))
            ->assertOk()
            ->assertSee('Pimpinan Lalin')
            ->assertDontSee('Pimpinan Angkutan');

        $this->actingAs($pengelola)
            ->put(route('admin.users.update', $pimpinan), [
                'name' => 'Pimpinan Lalin Diperbarui',
                'email' => $pimpinan->email,
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('admin.users.index'));

        $this->assertSame('Pimpinan Lalin Diperbarui', $pimpinan->fresh()->name);
        $this->assertSame('pimpinan', $pimpinan->fresh()->role);

        $this->actingAs($pengelola)
            ->get(route('admin.users.edit', $otherDivisionPimpinan))
            ->assertForbidden();
    }
}
