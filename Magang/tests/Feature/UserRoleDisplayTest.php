<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserRoleDisplayTest extends TestCase
{
    use RefreshDatabase;

    public function test_global_petugas_gudang_label_does_not_call_the_user_admin_utama(): void
    {
        $user = User::factory()->create([
            'role' => 'petugas_gudang',
            'role_id' => null,
            'division_id' => null,
        ]);

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertSeeText('Petugas gudang Global')
            ->assertDontSeeText('Admin Utama');

        $this->assertFalse($user->isAdminUtama());
        $this->assertFalse($user->hasPermission('user.view'));
    }

    public function test_global_admin_keeps_the_admin_utama_label(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'role_id' => null,
            'division_id' => null,
        ]);

        $this->actingAs($admin)
            ->get(route('dashboard'))
            ->assertSeeText('Admin Utama')
            ->assertSeeText('Semua Bidang (Admin Utama)');

        $this->assertTrue($admin->isAdminUtama());
    }
}
