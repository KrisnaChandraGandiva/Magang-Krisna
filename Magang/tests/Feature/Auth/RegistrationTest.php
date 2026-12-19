<?php

namespace Tests\Feature\Auth;

use App\Models\Division;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_screen_can_be_rendered(): void
    {
        $response = $this->get('/register');

        $response->assertStatus(200);
    }

    public function test_new_users_can_register_and_enter_pending_status(): void
    {
        $division = Division::create([
            'name' => 'Lalu Lintas',
            'code' => 'LALIN',
            'is_active' => true,
        ]);

        $response = $this->withSession(['captcha_answer' => 8])
            ->post('/register', [
                'name' => 'Petugas Baru',
                'email' => 'petugas@example.com',
                'division_id' => $division->id,
                'captcha' => 8,
                'password' => 'password123',
                'password_confirmation' => 'password123',
            ]);

        $this->assertGuest();
        $response->assertRedirect(route('login'));

        $this->assertDatabaseHas('users', [
            'email' => 'petugas@example.com',
            'status' => 'pending',
            'division_id' => $division->id,
        ]);
    }

    public function test_new_registration_notifies_its_division_manager_and_admin_sees_registration_details(): void
    {
        $division = Division::create([
            'name' => 'Angkutan',
            'code' => 'ANGKUTAN',
            'is_active' => true,
        ]);
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->withSession(['captcha_answer' => 8])
            ->post('/register', [
                'name' => 'Petugas Angkutan Baru',
                'email' => 'angkutan@example.com',
                'division_id' => $division->id,
                'captcha' => 8,
                'password' => 'password123',
                'password_confirmation' => 'password123',
            ]);

        $response->assertRedirect(route('login'));

        $this->assertDatabaseHas('notifications', [
            'user_id' => null,
            'division_id' => $division->id,
            'title' => 'Pendaftaran Akun Baru',
            'message' => 'Pengguna baru Petugas Angkutan Baru mendaftar di Divisi Angkutan dan memerlukan persetujuan.',
        ]);

        $this->actingAs($admin)
            ->getJson(route('notifications.pending_count'))
            ->assertJsonPath('count', 1)
            ->assertJsonPath('registrations.0.name', 'Petugas Angkutan Baru')
            ->assertJsonPath('registrations.0.division', 'Angkutan');
    }
}
