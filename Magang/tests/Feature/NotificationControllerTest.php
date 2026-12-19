<?php

namespace Tests\Feature;

use App\Models\Division;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NotificationControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_marking_notifications_read_only_updates_notifications_for_the_user_and_their_division(): void
    {
        $division = Division::create(['name' => 'Angkutan', 'code' => 'ANGKUTAN', 'is_active' => true]);
        $otherDivision = Division::create(['name' => 'Lalu Lintas', 'code' => 'LALIN', 'is_active' => true]);
        $user = User::factory()->create(['division_id' => $division->id]);
        $otherUser = User::factory()->create(['division_id' => $otherDivision->id]);

        $divisionNotification = Notification::send(null, $division->id, 'Pendaftaran Baru', 'Ada pendaftar baru.');
        $userNotification = Notification::send($user->id, null, 'Akun Disetujui', 'Akun Anda disetujui.');
        $otherDivisionNotification = Notification::send(null, $otherDivision->id, 'Pemberitahuan', 'Pesan divisi lain.');
        $otherUserNotification = Notification::send($otherUser->id, null, 'Akun Disetujui', 'Pesan pribadi.');

        $this->actingAs($user)
            ->postJson(route('notifications.read'))
            ->assertOk()
            ->assertJson(['success' => true]);

        $this->assertDatabaseHas('notifications', ['id' => $divisionNotification->id, 'is_read' => true]);
        $this->assertDatabaseHas('notifications', ['id' => $userNotification->id, 'is_read' => true]);
        $this->assertDatabaseHas('notifications', ['id' => $otherDivisionNotification->id, 'is_read' => false]);
        $this->assertDatabaseHas('notifications', ['id' => $otherUserNotification->id, 'is_read' => false]);

        $this->actingAs($user)
            ->getJson(route('notifications.index'))
            ->assertJsonPath('unread_count', 0);
    }

    public function test_global_user_only_sees_and_marks_their_own_notifications_read(): void
    {
        $user = User::factory()->create(['role' => 'admin', 'division_id' => null]);
        $ownNotification = Notification::send($user->id, null, 'Akun Disetujui', 'Akun Anda disetujui.');
        $otherNotification = Notification::send(null, null, 'Pemberitahuan', 'Pesan untuk pengguna lain.');

        $this->actingAs($user)
            ->getJson(route('notifications.index'))
            ->assertOk()
            ->assertJsonCount(1, 'notifications')
            ->assertJsonPath('notifications.0.id', $ownNotification->id);

        $this->actingAs($user)
            ->postJson(route('notifications.read'))
            ->assertOk();

        $this->assertDatabaseHas('notifications', ['id' => $ownNotification->id, 'is_read' => true]);
        $this->assertDatabaseHas('notifications', ['id' => $otherNotification->id, 'is_read' => false]);
    }

    public function test_notification_badge_counts_unread_notifications_not_pending_approvals(): void
    {
        $user = User::factory()->create(['role' => 'admin', 'division_id' => null]);
        $division = Division::create(['name' => 'Angkutan', 'code' => 'ANGKUTAN', 'is_active' => true]);
        User::factory()->create(['division_id' => $division->id, 'status' => 'pending']);

        $this->actingAs($user)
            ->getJson(route('notifications.pending_count'))
            ->assertJson(['count' => 1]);

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('return this.unreadCount;', false);
    }
}
