<?php

namespace Tests\Feature;

use App\Models\Barang;
use App\Models\BarangRequest;
use App\Models\Division;
use App\Models\KategoriBarang;
use App\Models\LokasiGudang;
use App\Models\Role;
use App\Models\Satuan;
use App\Models\StokKeluar;
use App\Models\StokMasuk;
use App\Models\User;
use Database\Seeders\RoleAndPermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DivisionIsolationTest extends TestCase
{
    use RefreshDatabase;

    protected Division $divLalin;

    protected Division $divAngkutan;

    protected Division $divTerminal;

    protected User $adminUtama;

    protected User $pengelolaLalin;

    protected User $petugasLalin;

    protected User $pimpinanLalin;

    protected User $pengelolaAngkutan;

    protected KategoriBarang $kategori;

    protected Satuan $satuan;

    protected LokasiGudang $lokasi;

    protected Barang $barangLalin;

    protected Barang $barangAngkutan;

    protected function setUp(): void
    {
        parent::setUp();

        // Seed roles & permissions
        $this->seed(RoleAndPermissionSeeder::class);

        // Create Divisions
        $this->divLalin = Division::create(['name' => 'Lalu Lintas', 'code' => 'LALIN', 'is_active' => true]);
        $this->divAngkutan = Division::create(['name' => 'Angkutan', 'code' => 'ANGKUTAN', 'is_active' => true]);
        $this->divTerminal = Division::create(['name' => 'Terminal', 'code' => 'TERMINAL', 'is_active' => true]);

        $roleAdmin = Role::whereIn('slug', ['admin_utama', 'admin'])->first();
        $rolePengelola = Role::where('slug', 'pengelola')->first();
        $rolePetugas = Role::where('slug', 'petugas_gudang')->first();
        $rolePimpinan = Role::where('slug', 'pimpinan')->first();

        // Create Users
        $this->adminUtama = User::factory()->create([
            'name' => 'Admin Utama Global',
            'email' => 'admin@dishub.go.id',
            'role' => 'admin',
            'role_id' => $roleAdmin?->id,
            'division_id' => null,
            'status' => 'approved',
        ]);

        $this->pengelolaLalin = User::factory()->create([
            'name' => 'Pengelola Lalin',
            'email' => 'pengelola.lalin@dishub.go.id',
            'role' => 'pengelola',
            'role_id' => $rolePengelola->id,
            'division_id' => $this->divLalin->id,
            'status' => 'approved',
        ]);

        $this->petugasLalin = User::factory()->create([
            'name' => 'Petugas Lalin',
            'email' => 'petugas.lalin@dishub.go.id',
            'role' => 'petugas_gudang',
            'role_id' => $rolePetugas->id,
            'division_id' => $this->divLalin->id,
            'status' => 'approved',
        ]);

        $this->pimpinanLalin = User::factory()->create([
            'name' => 'Pimpinan Lalin',
            'email' => 'pimpinan.lalin@dishub.go.id',
            'role' => 'pimpinan',
            'role_id' => $rolePimpinan->id,
            'division_id' => $this->divLalin->id,
            'status' => 'approved',
        ]);

        $this->pengelolaAngkutan = User::factory()->create([
            'name' => 'Pengelola Angkutan',
            'email' => 'pengelola.angkutan@dishub.go.id',
            'role' => 'pengelola',
            'role_id' => $rolePengelola->id,
            'division_id' => $this->divAngkutan->id,
            'status' => 'approved',
        ]);

        // Shared master dependencies
        $this->kategori = KategoriBarang::create(['nama_kategori' => 'Alat Pengatur Lalin']);
        $this->satuan = Satuan::create(['nama_satuan' => 'Unit']);
        $this->lokasi = LokasiGudang::create(['nama_gudang' => 'Gudang Dishub', 'nama_rak' => 'Rak A1']);

        // Create scoped goods
        $this->barangLalin = Barang::create([
            'kode_barang' => 'LL-001',
            'nama_barang' => 'Traffic Cone Dishub',
            'division_id' => $this->divLalin->id,
            'kategori_id' => $this->kategori->id,
            'satuan_id' => $this->satuan->id,
            'lokasi_gudang_id' => $this->lokasi->id,
            'stok_akhir' => 20,
            'stok_minimum' => 5,
            'harga_beli' => 150000,
            'kondisi' => 'Baik',
            'status' => 'Di Gudang',
        ]);

        $this->barangAngkutan = Barang::create([
            'kode_barang' => 'AG-001',
            'nama_barang' => 'GPS Tracker Bus',
            'division_id' => $this->divAngkutan->id,
            'kategori_id' => $this->kategori->id,
            'satuan_id' => $this->satuan->id,
            'lokasi_gudang_id' => $this->lokasi->id,
            'stok_akhir' => 10,
            'stok_minimum' => 2,
            'harga_beli' => 500000,
            'kondisi' => 'Baik',
            'status' => 'Di Gudang',
        ]);
    }

    public function test_division_user_only_sees_own_division_inventory(): void
    {
        // Pengelola Lalin should see Traffic Cone but NOT GPS Tracker Bus
        $response = $this->actingAs($this->pengelolaLalin)->get(route('master.barang.index'));

        $response->assertOk();
        $response->assertSee('Traffic Cone Dishub');
        $response->assertDontSee('GPS Tracker Bus');
    }

    public function test_barang_edit_form_renders_expiration_date(): void
    {
        $this->barangLalin->update(['tanggal_expired' => '2027-05-20']);

        $this->actingAs($this->pengelolaLalin)
            ->get(route('master.barang.edit', $this->barangLalin))
            ->assertOk()
            ->assertSee('value="2027-05-20"', false);
    }

    public function test_request_catalog_only_returns_available_goods_from_selected_target_division(): void
    {
        $response = $this->actingAs($this->pengelolaLalin)
            ->get(route('requests.barang_by_divisi', ['division_id' => $this->divAngkutan->id]));

        $response->assertOk()
            ->assertJsonCount(1)
            ->assertJsonFragment([
                'id' => $this->barangAngkutan->id,
                'nama_barang' => 'GPS Tracker Bus',
                'kode_barang' => 'AG-001',
                'stok_akhir' => 10,
            ])
            ->assertDontSee('Traffic Cone Dishub');
    }

    public function test_request_form_does_not_render_other_divisions_goods_before_selection(): void
    {
        $response = $this->actingAs($this->pengelolaLalin)->get(route('requests.create'));

        $response->assertOk()
            ->assertSee('Angkutan')
            ->assertDontSee('GPS Tracker Bus');
    }

    public function test_read_only_pimpinan_cannot_access_request_goods_catalog(): void
    {
        $this->actingAs($this->pimpinanLalin)
            ->get(route('requests.barang_by_divisi', ['division_id' => $this->divAngkutan->id]))
            ->assertForbidden();
    }

    public function test_admin_utama_can_view_all_inventory_and_filter_by_division(): void
    {
        $response = $this->actingAs($this->adminUtama)->get(route('master.barang.index'));
        $response->assertOk();
        $response->assertSee('Traffic Cone Dishub');
        $response->assertSee('GPS Tracker Bus');

        // Filter by Angkutan
        $responseAngkutan = $this->actingAs($this->adminUtama)
            ->get(route('master.barang.index', ['division_id' => $this->divAngkutan->id]));

        $responseAngkutan->assertOk();
        $responseAngkutan->assertSee('GPS Tracker Bus');
        $responseAngkutan->assertDontSee('Traffic Cone Dishub');
    }

    public function test_division_user_cannot_access_or_modify_other_division_goods(): void
    {
        // Pengelola Lalin tries to view Angkutan's item
        $responseShow = $this->actingAs($this->pengelolaLalin)
            ->get(route('master.barang.show', $this->barangAngkutan));
        $responseShow->assertStatus(403);

        // Pengelola Lalin tries to edit Angkutan's item
        $responseEdit = $this->actingAs($this->pengelolaLalin)
            ->get(route('master.barang.edit', $this->barangAngkutan));
        $responseEdit->assertStatus(403);

        // Pengelola Lalin tries to update Angkutan's item
        $responseUpdate = $this->actingAs($this->pengelolaLalin)
            ->put(route('master.barang.update', $this->barangAngkutan), [
                'nama_barang' => 'Hacked Item',
                'kategori_id' => $this->kategori->id,
                'satuan_id' => $this->satuan->id,
                'lokasi_gudang_id' => $this->lokasi->id,
                'kondisi' => 'Baik',
            ]);
        $responseUpdate->assertStatus(403);

        // Pengelola Lalin tries to delete Angkutan's item
        $responseDelete = $this->actingAs($this->pengelolaLalin)
            ->delete(route('master.barang.destroy', $this->barangAngkutan));
        $responseDelete->assertStatus(403);
    }

    public function test_pimpinan_has_read_only_access_and_cannot_create_or_delete(): void
    {
        // Can view goods list
        $this->actingAs($this->pimpinanLalin)
            ->get(route('master.barang.index'))
            ->assertOk();

        // Cannot access create form (permission denied)
        $this->actingAs($this->pimpinanLalin)
            ->get(route('master.barang.create'))
            ->assertStatus(403);

        // Cannot delete goods
        $this->actingAs($this->pimpinanLalin)
            ->delete(route('master.barang.destroy', $this->barangLalin))
            ->assertStatus(403);
    }

    public function test_inter_division_item_request_full_workflow(): void
    {
        // 1. Pengelola Lalin creates a request to borrow 5 GPS Trackers from Angkutan
        $response = $this->actingAs($this->pengelolaLalin)->post(route('requests.store'), [
            'to_division_id' => $this->divAngkutan->id,
            'barang_id' => $this->barangAngkutan->id,
            'quantity' => 5,
            'reason' => 'Pemasangan uji coba rute baru Dishub',
        ]);

        $response->assertRedirect(route('requests.index'));

        $this->assertDatabaseHas('barang_requests', [
            'from_division_id' => $this->divLalin->id,
            'to_division_id' => $this->divAngkutan->id,
            'barang_id' => $this->barangAngkutan->id,
            'quantity' => 5,
            'status' => 'Menunggu',
        ]);

        $barangRequest = BarangRequest::latest()->first();

        // 2. Unrelated division (Terminal) cannot approve this request
        $pengelolaTerminal = User::factory()->create([
            'role' => 'pengelola',
            'division_id' => $this->divTerminal->id,
            'status' => 'approved',
        ]);

        $this->actingAs($pengelolaTerminal)
            ->post(route('requests.approve', $barangRequest))
            ->assertStatus(403);

        // 3. Pengelola Angkutan approves the request
        $responseApprove = $this->actingAs($this->pengelolaAngkutan)
            ->post(route('requests.approve', $barangRequest));

        $responseApprove->assertRedirect(route('requests.show', $barangRequest));

        $barangRequest->refresh();
        $this->assertSame('Disetujui', $barangRequest->status);
        $this->assertSame($this->pengelolaAngkutan->id, $barangRequest->responder_id);

        // 4. Approval deducts stock from the source; receipt remains a separate step
        $this->barangAngkutan->refresh();
        $this->assertSame(5, $this->barangAngkutan->stok_akhir); // 10 - 5 = 5

        $this->assertSame('Disetujui', $barangRequest->status);
        $this->assertNull(Barang::where('division_id', $this->divLalin->id)
            ->where('kode_barang', $this->barangAngkutan->kode_barang)
            ->first());

        $this->actingAs($this->pengelolaLalin)
            ->post(route('requests.receive', $barangRequest))
            ->assertRedirect(route('requests.show', $barangRequest));

        $barangRequest->refresh();
        $this->assertSame('Selesai', $barangRequest->status);

        $destBarang = Barang::where('division_id', $this->divLalin->id)
            ->where('kode_barang', $this->barangAngkutan->kode_barang)
            ->first();

        $this->assertNotNull($destBarang);
        $this->assertSame(5, $destBarang->stok_akhir);
    }

    public function test_inter_division_item_request_rejection_requires_reason(): void
    {
        $barangRequest = BarangRequest::create([
            'request_number' => 'REQ-TEST-001',
            'from_division_id' => $this->divLalin->id,
            'to_division_id' => $this->divAngkutan->id,
            'barang_id' => $this->barangAngkutan->id,
            'quantity' => 3,
            'reason' => 'Operasional lapangan',
            'status' => 'Menunggu',
            'requester_id' => $this->pengelolaLalin->id,
        ]);

        // Reject with reason
        $response = $this->actingAs($this->pengelolaAngkutan)
            ->post(route('requests.reject', $barangRequest), [
                'rejection_reason' => 'Stok saat ini dialokasikan untuk pemeliharaan bus sekolah.',
            ]);

        $response->assertRedirect(route('requests.show', $barangRequest));

        $barangRequest->refresh();
        $this->assertSame('Ditolak', $barangRequest->status);
        $this->assertSame('Stok saat ini dialokasikan untuk pemeliharaan bus sekolah.', $barangRequest->rejection_reason);

        // Stock in Angkutan should remain unchanged
        $this->barangAngkutan->refresh();
        $this->assertSame(10, $this->barangAngkutan->stok_akhir);
    }

    public function test_admin_utama_can_perform_direct_barang_transfer(): void
    {
        // Admin Utama directly transfers 4 Traffic Cones from Lalin to Terminal
        $response = $this->actingAs($this->adminUtama)->post(route('transfers.store'), [
            'barang_id' => $this->barangLalin->id,
            'from_division_id' => $this->divLalin->id,
            'to_division_id' => $this->divTerminal->id,
            'quantity' => 4,
            'notes' => 'Mutasi penataan shelter terminal km 6',
        ]);

        $response->assertRedirect(route('transfers.index'));

        $this->barangLalin->refresh();
        $this->assertSame(16, $this->barangLalin->stok_akhir); // 20 - 4 = 16

        $destBarang = Barang::where('division_id', $this->divTerminal->id)
            ->where('kode_barang', $this->barangLalin->kode_barang)
            ->first();

        $this->assertNotNull($destBarang);
        $this->assertSame(4, $destBarang->stok_akhir);
        $transfer = \App\Models\BarangTransfer::latest('id')->firstOrFail();
        $this->assertDatabaseHas('stok_keluars', [
            'barang_id' => $this->barangLalin->id,
            'jumlah' => 4,
            'alasan_keluar' => 'lainnya',
            'petugas_id' => $this->adminUtama->id,
            'keterangan' => "Transfer antar divisi #{$transfer->id}: {$this->barangLalin->nama_barang} dari Divisi Lalu Lintas ke Divisi Terminal.",
        ]);
        $this->assertDatabaseHas('stok_masuks', [
            'barang_id' => $destBarang->id,
            'jumlah' => 4,
            'user_id' => $this->adminUtama->id,
            'keterangan' => "Transfer antar divisi #{$transfer->id}: {$this->barangLalin->nama_barang} dari Divisi Lalu Lintas ke Divisi Terminal.",
        ]);
        $this->assertSame(1, StokKeluar::where('barang_id', $this->barangLalin->id)->count());
        $this->assertSame(1, StokMasuk::where('barang_id', $destBarang->id)->count());
    }

    public function test_non_admin_cannot_access_transfer_routes(): void
    {
        $this->actingAs($this->pengelolaLalin)
            ->get(route('transfers.index'))
            ->assertStatus(403);

        $this->actingAs($this->pengelolaLalin)
            ->get(route('transfers.create'))
            ->assertStatus(403);
    }

    public function test_account_approval_authorization_by_division(): void
    {
        // Pending user for Lalin
        $pendingLalin = User::factory()->create([
            'name' => 'Calon Petugas Lalin',
            'email' => 'calon.lalin@test.com',
            'division_id' => $this->divLalin->id,
            'status' => 'pending',
        ]);

        // Pending user for Angkutan
        $pendingAngkutan = User::factory()->create([
            'name' => 'Calon Petugas Angkutan',
            'email' => 'calon.angkutan@test.com',
            'division_id' => $this->divAngkutan->id,
            'status' => 'pending',
        ]);

        // Pengelola Lalin CAN approve pending user of Lalin
        $this->actingAs($this->pengelolaLalin)
            ->post(route('admin.approvals.approve', $pendingLalin))
            ->assertRedirect(route('admin.approvals.index'));

        $pendingLalin->refresh();
        $this->assertSame('approved', $pendingLalin->status);

        // Pengelola Lalin CANNOT approve pending user of Angkutan (403)
        $this->actingAs($this->pengelolaLalin)
            ->post(route('admin.approvals.approve', $pendingAngkutan))
            ->assertStatus(403);

        $pendingAngkutan->refresh();
        $this->assertSame('pending', $pendingAngkutan->status);

        // Admin Utama CAN approve pending user of any division
        $this->actingAs($this->adminUtama)
            ->post(route('admin.approvals.approve', $pendingAngkutan))
            ->assertRedirect(route('admin.approvals.index'));

        $pendingAngkutan->refresh();
        $this->assertSame('approved', $pendingAngkutan->status);
    }

    public function test_bulk_account_approval_requires_at_least_one_selected_account(): void
    {
        $this->actingAs($this->adminUtama)
            ->from(route('admin.approvals.index'))
            ->post(route('admin.approvals.bulk_approve'), [])
            ->assertRedirect(route('admin.approvals.index'))
            ->assertSessionHasErrors('user_ids');
    }

    public function test_bulk_account_approval_updates_selected_accounts(): void
    {
        $pendingUser = User::factory()->create([
            'name' => 'Calon Petugas Bulk',
            'email' => 'calon.bulk@test.com',
            'division_id' => $this->divLalin->id,
            'status' => 'pending',
        ]);

        $this->actingAs($this->adminUtama)
            ->post(route('admin.approvals.bulk_approve'), [
                'user_ids' => [$pendingUser->id],
            ])
            ->assertRedirect(route('admin.approvals.index'))
            ->assertSessionHas('success', '1 akun berhasil disetujui.');

        $this->assertSame('approved', $pendingUser->fresh()->status);
    }

    public function test_pending_notification_count_endpoint(): void
    {
        // Create 1 pending user in Lalin
        User::factory()->create([
            'division_id' => $this->divLalin->id,
            'status' => 'pending',
        ]);

        // Create 1 pending request addressed to Lalin
        BarangRequest::create([
            'request_number' => 'REQ-TEST-BELL',
            'from_division_id' => $this->divAngkutan->id,
            'to_division_id' => $this->divLalin->id,
            'barang_id' => $this->barangLalin->id,
            'quantity' => 2,
            'reason' => 'Testing',
            'status' => 'Menunggu',
            'requester_id' => $this->pengelolaAngkutan->id,
        ]);

        $response = $this->actingAs($this->pengelolaLalin)->get(route('notifications.pending_count'));
        $response->assertOk();
        $response->assertJson([
            'count' => 2,
        ]);
    }
}
