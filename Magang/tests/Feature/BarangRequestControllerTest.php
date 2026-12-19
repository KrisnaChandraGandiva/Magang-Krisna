<?php

namespace Tests\Feature;

use App\Models\Barang;
use App\Models\BarangRequest;
use App\Models\Division;
use App\Models\KategoriBarang;
use App\Models\Role;
use App\Models\Satuan;
use App\Models\StokKeluar;
use App\Models\StokMasuk;
use App\Models\User;
use Database\Seeders\RoleAndPermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BarangRequestControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_utama_cannot_request_approve_or_cancel_and_can_reject_receive_and_transfer(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'division_id' => null]);
        $requestingDivision = Division::create(['name' => 'Lalu Lintas', 'code' => 'LALIN', 'is_active' => true]);
        $providingDivision = Division::create(['name' => 'Angkutan', 'code' => 'ANGKUTAN', 'is_active' => true]);
        $requester = User::factory()->create(['division_id' => $requestingDivision->id]);
        $category = KategoriBarang::create(['nama_kategori' => 'Perlengkapan']);
        $unit = Satuan::create(['nama_satuan' => 'Unit']);
        $barang = Barang::create([
            'division_id' => $providingDivision->id,
            'kode_barang' => 'AG-001',
            'nama_barang' => 'Traffic Cone',
            'kategori_id' => $category->id,
            'satuan_id' => $unit->id,
            'stok_akhir' => 10,
        ]);
        $pendingRequest = BarangRequest::create([
            'request_number' => 'REQ-20261105-PEND1',
            'from_division_id' => $requestingDivision->id,
            'to_division_id' => $providingDivision->id,
            'from_division_name' => $requestingDivision->name,
            'to_division_name' => $providingDivision->name,
            'barang_id' => $barang->id,
            'quantity' => 2,
            'reason' => 'Kebutuhan operasional',
            'status' => 'Menunggu',
            'requester_id' => $requester->id,
        ]);
        $approvedRequest = BarangRequest::create([
            'request_number' => 'REQ-20261105-APPR1',
            'from_division_id' => $requestingDivision->id,
            'to_division_id' => $providingDivision->id,
            'from_division_name' => $requestingDivision->name,
            'to_division_name' => $providingDivision->name,
            'barang_id' => $barang->id,
            'quantity' => 3,
            'reason' => 'Kebutuhan operasional',
            'status' => 'Disetujui',
            'requester_id' => $requester->id,
        ]);

        $this->actingAs($admin)
            ->get(route('requests.create'))
            ->assertForbidden();

        $this->actingAs($admin)
            ->get(route('requests.barang_by_divisi', ['division_id' => $providingDivision->id]))
            ->assertForbidden();

        $this->actingAs($admin)
            ->post(route('requests.store'), [
                'to_division_id' => $providingDivision->id,
                'barang_id' => $barang->id,
                'quantity' => 1,
                'reason' => 'Kebutuhan operasional',
            ])
            ->assertForbidden();

        $this->assertDatabaseCount('barang_requests', 2);

        $this->actingAs($admin)
            ->get(route('requests.index'))
            ->assertSee('Detail')
            ->assertSee('Tolak')
            ->assertSee('Terima')
            ->assertDontSee('Ajukan Permintaan Baru')
            ->assertDontSee('Setujui</button>')
            ->assertDontSee('Batalkan</button>');

        $this->actingAs($admin)
            ->get(route('requests.show', $pendingRequest))
            ->assertSee('Tolak Permintaan')
            ->assertDontSee('Setujui Permintaan')
            ->assertDontSee('Batalkan Pengajuan');

        $this->actingAs($admin)
            ->post(route('requests.approve', $pendingRequest))
            ->assertForbidden();

        $this->actingAs($admin)
            ->post(route('requests.cancel', $pendingRequest))
            ->assertForbidden();

        $this->assertSame('Menunggu', $pendingRequest->fresh()->status);
        $this->assertSame(10, $barang->fresh()->stok_akhir);

        $this->actingAs($admin)
            ->post(route('requests.reject', $pendingRequest), ['rejection_reason' => 'Tidak tersedia'])
            ->assertRedirect(route('requests.show', $pendingRequest));

        $this->assertSame('Ditolak', $pendingRequest->fresh()->status);

        $this->actingAs($admin)
            ->post(route('requests.receive', $approvedRequest))
            ->assertRedirect(route('requests.show', $approvedRequest));

        $this->assertSame('Selesai', $approvedRequest->fresh()->status);
        $this->assertNotNull($approvedRequest->fresh()->received_at);
        $this->assertDatabaseHas('barangs', [
            'division_id' => $requestingDivision->id,
            'kode_barang' => $barang->kode_barang,
            'stok_akhir' => 3,
        ]);

        $this->actingAs($admin)
            ->get(route('transfers.create'))
            ->assertOk();
    }

    public function test_approval_records_stock_out_and_receipt_records_stock_in_for_both_divisions(): void
    {
        $this->seed(RoleAndPermissionSeeder::class);

        $requestingDivision = Division::create(['name' => 'Lalu Lintas', 'code' => 'LALIN', 'is_active' => true]);
        $providingDivision = Division::create(['name' => 'Angkutan', 'code' => 'ANGKUTAN', 'is_active' => true]);
        $pengelolaRole = Role::where('slug', 'pengelola')->firstOrFail();
        $requester = User::factory()->create([
            'name' => 'Pengelola Lalin',
            'role' => 'pengelola',
            'role_id' => $pengelolaRole->id,
            'division_id' => $requestingDivision->id,
        ]);
        $provider = User::factory()->create([
            'name' => 'Pengelola Angkutan',
            'role' => 'pengelola',
            'role_id' => $pengelolaRole->id,
            'division_id' => $providingDivision->id,
        ]);
        $outsiderDivision = Division::create(['name' => 'Terminal', 'code' => 'TERMINAL', 'is_active' => true]);
        $outsider = User::factory()->create([
            'role' => 'pengelola',
            'role_id' => $pengelolaRole->id,
            'division_id' => $outsiderDivision->id,
        ]);
        $category = KategoriBarang::create(['nama_kategori' => 'Perlengkapan']);
        $unit = Satuan::create(['nama_satuan' => 'Unit']);
        $sourceBarang = Barang::create([
            'division_id' => $providingDivision->id,
            'kode_barang' => 'LL-001',
            'nama_barang' => 'Traffic Cone',
            'kategori_id' => $category->id,
            'satuan_id' => $unit->id,
            'stok_akhir' => 10,
        ]);

        $this->actingAs($requester)
            ->post(route('requests.store'), [
                'to_division_id' => $providingDivision->id,
                'barang_id' => $sourceBarang->id,
                'quantity' => 3,
                'reason' => 'Kebutuhan pengaturan lalu lintas',
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('requests.index'));

        $barangRequest = BarangRequest::firstOrFail();

        $this->actingAs($provider)
            ->get(route('requests.index'))
            ->assertOk()
            ->assertSee('Setujui')
            ->assertSee('Tolak');

        $this->actingAs($provider)
            ->post(route('requests.approve', $barangRequest))
            ->assertRedirect(route('requests.show', $barangRequest));

        $this->assertSame(7, $sourceBarang->fresh()->stok_akhir);
        $this->assertSame('Disetujui', $barangRequest->fresh()->status);
        $this->assertDatabaseHas('stok_keluars', [
            'barang_id' => $sourceBarang->id,
            'jumlah' => 3,
            'alasan_keluar' => 'lainnya',
            'petugas_id' => $provider->id,
        ]);
        $this->assertDatabaseCount('stok_masuks', 0);
        $this->assertDatabaseCount('barangs', 1);

        $admin = User::factory()->create([
            'role' => 'admin',
            'division_id' => null,
        ]);

        $this->actingAs($admin)
            ->get(route('requests.index'))
            ->assertOk()
            ->assertSee('Detail')
            ->assertDontSee('Terima Barang');

        $this->actingAs($outsider)
            ->post(route('requests.receive', $barangRequest))
            ->assertForbidden();

        $this->actingAs($requester)
            ->get(route('requests.show', $barangRequest))
            ->assertOk()
            ->assertSee('Terima Barang');

        $this->actingAs($requester)
            ->post(route('requests.receive', $barangRequest))
            ->assertRedirect(route('requests.show', $barangRequest));

        $barangRequest->refresh();
        $targetBarang = Barang::findOrFail($barangRequest->target_barang_id);

        $this->assertSame('Selesai', $barangRequest->status);
        $this->assertNotNull($barangRequest->received_at);
        $this->assertSame(3, $targetBarang->stok_akhir);
        $this->assertSame($requestingDivision->id, $targetBarang->division_id);
        $this->assertDatabaseHas('stok_masuks', [
            'barang_id' => $targetBarang->id,
            'jumlah' => 3,
            'user_id' => $requester->id,
            'keterangan' => 'Penerimaan permintaan '.$barangRequest->request_number.' dari Divisi Angkutan.',
        ]);
        $this->assertSame(1, StokKeluar::where('barang_id', $sourceBarang->id)->count());
        $this->assertSame(1, StokMasuk::where('barang_id', $targetBarang->id)->count());
        $this->assertDatabaseHas('activity_logs', [
            'action_type' => 'request_approved',
        ]);
        $this->assertDatabaseHas('activity_logs', [
            'action_type' => 'request_received',
            'description' => 'Permintaan #'.$barangRequest->request_number.' diterima oleh Divisi Lalu Lintas dari Divisi Angkutan.',
        ]);

        $this->actingAs($requester)
            ->get(route('requests.show', $barangRequest))
            ->assertOk()
            ->assertSee('Selesai')
            ->assertDontSee('Terima Barang');

        $this->actingAs($admin)
            ->get(route('requests.index'))
            ->assertOk()
            ->assertSee('Detail')
            ->assertSee('Selesai')
            ->assertDontSee('Terima Barang');

        $barangRequest->update(['status' => 'Disetujui']);

        $this->actingAs($admin)
            ->get(route('requests.index'))
            ->assertOk()
            ->assertSee('Selesai')
            ->assertDontSee('Terima Barang');

        $this->actingAs($admin)
            ->post(route('requests.receive', $barangRequest))
            ->assertSessionHas('error', 'Barang hanya dapat diterima setelah permintaan disetujui dan belum pernah diterima.');

        $this->assertSame(1, StokMasuk::where('barang_id', $targetBarang->id)->count());
        $this->assertSame(3, $targetBarang->fresh()->stok_akhir);

        $this->actingAs($requester)
            ->get(route('laporan.index', ['view' => 'pembelian']))
            ->assertOk()
            ->assertSee('Riwayat Pembelian')
            ->assertSee('Divisi Angkutan');

        $this->actingAs($provider)
            ->get(route('laporan.index', ['view' => 'keluar']))
            ->assertOk()
            ->assertSee('Divisi Lalu Lintas');

        $this->actingAs($requester)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('data: [0,0,0,0,0,3]', false);

        $this->assertSame(7, Barang::findOrFail($sourceBarang->id)->stok_akhir);
    }
}
