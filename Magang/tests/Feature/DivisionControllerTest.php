<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\Barang;
use App\Models\BarangRequest;
use App\Models\BarangTransfer;
use App\Models\Division;
use App\Models\KategoriBarang;
use App\Models\Satuan;
use App\Models\StokKeluar;
use App\Models\StokMasuk;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DivisionControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_disabling_and_enabling_a_division_preserves_its_users_approval_statuses(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $division = Division::create(['name' => 'Lalu Lintas', 'code' => 'LALIN', 'is_active' => true]);
        $providerDivision = Division::create(['name' => 'Angkutan', 'code' => 'ANGKUTAN', 'is_active' => true]);
        $activeUser = User::factory()->create(['division_id' => $division->id, 'status' => 'approved']);
        $pendingUser = User::factory()->create(['division_id' => $division->id, 'status' => 'pending']);
        $rejectedUser = User::factory()->create(['division_id' => $division->id, 'status' => 'rejected']);
        $category = KategoriBarang::create(['nama_kategori' => 'Perlengkapan']);
        $unit = Satuan::create(['nama_satuan' => 'Unit']);
        $barang = Barang::create([
            'division_id' => $providerDivision->id,
            'kode_barang' => 'AG-001',
            'nama_barang' => 'Rambu',
            'kategori_id' => $category->id,
            'satuan_id' => $unit->id,
            'stok_akhir' => 10,
        ]);
        $pendingRequest = BarangRequest::create([
            'request_number' => 'REQ-20261001-ABCDE',
            'from_division_id' => $division->id,
            'to_division_id' => $providerDivision->id,
            'from_division_name' => $division->name,
            'to_division_name' => $providerDivision->name,
            'barang_id' => $barang->id,
            'quantity' => 2,
            'reason' => 'Kebutuhan operasional',
            'status' => 'Menunggu',
            'requester_id' => $activeUser->id,
        ]);

        $this->actingAs($admin)
            ->put(route('admin.divisions.update', $division), [
                'name' => $division->name,
                'code' => $division->code,
                'is_active' => '0',
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('admin.divisions.index'));

        $this->assertFalse($division->fresh()->is_active);
        $this->assertSame('approved', $activeUser->fresh()->status);
        $this->assertSame('pending', $pendingUser->fresh()->status);
        $this->assertSame('rejected', $rejectedUser->fresh()->status);
        $this->assertSame('Dibatalkan', $pendingRequest->fresh()->status);
        $this->actingAs($admin)
            ->post(route('admin.approvals.approve', $pendingUser))
            ->assertSessionHas('error');
        $this->assertSame('pending', $pendingUser->fresh()->status);

        $this->actingAs($admin)
            ->put(route('admin.divisions.update', $division), [
                'name' => $division->name,
                'code' => $division->code,
                'is_active' => '1',
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('admin.divisions.index'));

        $this->assertTrue($division->fresh()->is_active);
        $this->assertSame('approved', $activeUser->fresh()->status);
        $this->assertSame('pending', $pendingUser->fresh()->status);
        $this->assertSame('rejected', $rejectedUser->fresh()->status);

        $approvedRequest = BarangRequest::create([
            'request_number' => 'REQ-20261001-ABCDE2',
            'from_division_id' => $division->id,
            'to_division_id' => $providerDivision->id,
            'from_division_name' => $division->name,
            'to_division_name' => $providerDivision->name,
            'barang_id' => $barang->id,
            'quantity' => 2,
            'reason' => 'Kebutuhan operasional',
            'status' => 'Disetujui',
            'requester_id' => $activeUser->id,
        ]);

        $this->actingAs($admin)
            ->put(route('admin.divisions.update', $division), [
                'name' => $division->name,
                'code' => $division->code,
                'is_active' => '0',
            ])
            ->assertSessionHas('error');

        $this->assertTrue($division->fresh()->is_active);
        $this->assertSame('Disetujui', $approvedRequest->fresh()->status);
    }

    public function test_deleting_a_division_removes_its_users_and_preserves_inventory_and_history(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $division = Division::create(['name' => 'Lalu Lintas', 'code' => 'LALIN', 'is_active' => true]);
        $otherDivision = Division::create(['name' => 'Angkutan', 'code' => 'ANGKUTAN', 'is_active' => true]);
        $divisionUser = User::factory()->create(['division_id' => $division->id]);
        $requester = User::factory()->create(['division_id' => $otherDivision->id]);
        $category = KategoriBarang::create(['nama_kategori' => 'Perlengkapan']);
        $unit = Satuan::create(['nama_satuan' => 'Unit']);
        $barang = Barang::create([
            'division_id' => $division->id,
            'kode_barang' => 'LL-001',
            'nama_barang' => 'Traffic Cone',
            'kategori_id' => $category->id,
            'satuan_id' => $unit->id,
            'stok_akhir' => 5,
        ]);
        $stokMasuk = StokMasuk::create([
            'barang_id' => $barang->id,
            'jumlah' => 5,
            'tanggal_masuk' => '2026-10-01',
            'user_id' => $divisionUser->id,
            'keterangan' => 'Barang awal',
        ]);
        $stokKeluar = StokKeluar::create([
            'barang_id' => $barang->id,
            'jumlah' => 1,
            'alasan_keluar' => 'lainnya',
            'tanggal_keluar' => '2026-10-02',
            'petugas_id' => $divisionUser->id,
            'keterangan' => 'Riwayat pengeluaran',
        ]);
        $request = BarangRequest::create([
            'request_number' => 'REQ-20261001-ABCDE',
            'from_division_id' => $otherDivision->id,
            'to_division_id' => $division->id,
            'from_division_name' => $otherDivision->name,
            'to_division_name' => $division->name,
            'barang_id' => $barang->id,
            'quantity' => 2,
            'reason' => 'Kebutuhan operasional',
            'status' => 'Menunggu',
            'requester_id' => $requester->id,
        ]);
        $transfer = BarangTransfer::create([
            'barang_id' => $barang->id,
            'from_division_id' => $division->id,
            'to_division_id' => $otherDivision->id,
            'from_division_name' => $division->name,
            'to_division_name' => $otherDivision->name,
            'quantity' => 1,
            'user_id' => $divisionUser->id,
        ]);
        $activityLog = ActivityLog::create([
            'user_id' => $divisionUser->id,
            'user_name' => $divisionUser->name,
            'action_type' => 'test_history',
            'description' => 'Riwayat tetap tersimpan',
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.divisions.destroy', $division))
            ->assertRedirect(route('admin.divisions.index'));

        $this->assertDatabaseMissing('users', ['id' => $divisionUser->id]);
        $this->assertDatabaseMissing('divisions', ['id' => $division->id]);
        $this->assertSame(null, $barang->fresh()->division_id);
        $this->assertModelExists($stokMasuk->fresh());
        $this->assertSame(null, $stokMasuk->fresh()->user_id);
        $this->assertSame(null, $stokKeluar->fresh()->petugas_id);
        $this->assertSame($division->name, $request->fresh()->to_division_name);
        $this->assertSame(null, $request->fresh()->to_division_id);
        $this->assertSame('Dibatalkan', $request->fresh()->status);
        $this->assertSame($division->name, $transfer->fresh()->from_division_name);
        $this->assertSame(null, $transfer->fresh()->from_division_id);
        $this->assertSame(null, $transfer->fresh()->user_id);
        $this->assertSame(null, $activityLog->fresh()->user_id);
        $this->assertDatabaseHas('activity_logs', [
            'action_type' => 'division_deleted',
            'description' => 'Divisi "Lalu Lintas" dihapus dari sistem beserta 1 akun. Stok dan riwayat transaksi tetap disimpan.',
        ]);
    }
}
