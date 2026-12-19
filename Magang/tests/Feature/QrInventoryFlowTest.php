<?php

namespace Tests\Feature;

use App\Models\Barang;
use App\Models\Division;
use App\Models\KategoriBarang;
use App\Models\Satuan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class QrInventoryFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_barang_detail_contains_its_id_based_qr_and_stock_actions(): void
    {
        $division = Division::create(['name' => 'Lalu Lintas', 'code' => 'LALIN']);
        $user = User::factory()->create(['division_id' => $division->id]);
        $barang = $this->createBarang($division, 'QR-001', 8);

        $this->actingAs($user)
            ->get(route('master.barang.show', $barang))
            ->assertSee('id="qr-code"', false)
            ->assertSee('data-qr-value="'.route('master.barang.show', $barang).'"', false)
            ->assertSee('https://cdn.jsdelivr.net/npm/qrcode-generator@1.4.4/qrcode.js', false)
            ->assertSee('Stok Saat Ini')
            ->assertSee(route('transaksi.masuk.create', ['barang_id' => $barang->id]), false)
            ->assertSee(route('transaksi.keluar.create', ['barang_id' => $barang->id]), false);
    }

    public function test_qr_url_lookup_returns_the_item_details_and_records_the_scan(): void
    {
        $division = Division::create(['name' => 'Lalu Lintas', 'code' => 'LALIN']);
        $user = User::factory()->create(['division_id' => $division->id]);
        $barang = $this->createBarang($division, 'QR-002', 7);
        $qrUrl = route('master.barang.show', $barang);

        $this->actingAs($user)
            ->postJson(route('scan.lookup'), [
                'code' => $qrUrl,
                'scan_type' => 'quick_scan',
            ])
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.id', $barang->id)
            ->assertJsonPath('data.nama_barang', $barang->nama_barang)
            ->assertJsonPath('data.stok_akhir', 7);

        $this->assertDatabaseHas('scan_logs', [
            'barang_id' => $barang->id,
            'user_id' => $user->id,
            'barcode_scanned' => $qrUrl,
        ]);
    }

    public function test_scanner_can_find_a_barang_using_its_plain_id(): void
    {
        $division = Division::create(['name' => 'Lalu Lintas', 'code' => 'LALIN']);
        $user = User::factory()->create(['division_id' => $division->id]);
        $barang = $this->createBarang($division, 'QR-006', 6);

        $this->actingAs($user)
            ->postJson(route('scan.lookup'), [
                'code' => (string) $barang->id,
                'scan_type' => 'quick_scan',
            ])
            ->assertJsonPath('data.id', $barang->id)
            ->assertJsonPath('data.stok_akhir', 6);
    }

    public function test_scanner_cannot_read_another_divisions_barang_from_its_qr_url(): void
    {
        $userDivision = Division::create(['name' => 'Lalu Lintas', 'code' => 'LALIN']);
        $otherDivision = Division::create(['name' => 'Angkutan', 'code' => 'ANGKUTAN']);
        $user = User::factory()->create(['division_id' => $userDivision->id]);
        $barang = $this->createBarang($otherDivision, 'QR-003', 5);

        $this->actingAs($user)
            ->postJson(route('scan.lookup'), [
                'code' => route('master.barang.show', $barang),
                'scan_type' => 'quick_scan',
            ])
            ->assertForbidden();

        $this->assertDatabaseMissing('scan_logs', [
            'barang_id' => $barang->id,
            'user_id' => $user->id,
        ]);
    }

    public function test_stock_forms_preselect_the_barang_opened_from_its_qr(): void
    {
        $division = Division::create(['name' => 'Lalu Lintas', 'code' => 'LALIN']);
        $user = User::factory()->create(['division_id' => $division->id]);
        $barang = $this->createBarang($division, 'QR-004', 5);

        $this->actingAs($user)
            ->get(route('transaksi.masuk.create', ['barang_id' => $barang->id]))
            ->assertSee('value="'.$barang->id.'" selected', false);

        $this->get(route('transaksi.keluar.create', ['barang_id' => $barang->id]))
            ->assertSee('value="'.$barang->id.'" selected', false);

        $this->post(route('transaksi.masuk.store'), [
            'barang_id' => $barang->id,
            'jumlah' => 2,
            'harga_beli_saat_itu' => 1000,
            'tanggal_masuk' => '2026-12-15',
        ])->assertRedirect(route('transaksi.masuk.index'));

        $this->assertSame(7, $barang->fresh()->stok_akhir);

        $this->post(route('transaksi.keluar.store'), [
            'barang_id' => $barang->id,
            'jumlah' => 3,
            'alasan_keluar' => 'lainnya',
            'tanggal_keluar' => '2026-12-15',
        ])->assertRedirect(route('transaksi.keluar.index'));

        $this->assertSame(4, $barang->fresh()->stok_akhir);
    }

    public function test_qr_item_detail_still_requires_an_authenticated_user(): void
    {
        $division = Division::create(['name' => 'Lalu Lintas', 'code' => 'LALIN']);
        $barang = $this->createBarang($division, 'QR-005', 3);

        $this->get(route('master.barang.show', $barang))
            ->assertRedirect(route('login'));
    }

    private function createBarang(Division $division, string $code, int $stock): Barang
    {
        $kategori = KategoriBarang::create(['nama_kategori' => 'Perlengkapan']);
        $satuan = Satuan::create(['nama_satuan' => 'Unit']);

        return Barang::create([
            'division_id' => $division->id,
            'kode_barang' => $code,
            'nama_barang' => 'Barang '.$code,
            'kategori_id' => $kategori->id,
            'satuan_id' => $satuan->id,
            'harga_beli' => 1000,
            'stok_minimum' => 1,
            'stok_akhir' => $stock,
            'kondisi' => 'Baik',
            'status' => 'Di Gudang',
        ]);
    }
}
