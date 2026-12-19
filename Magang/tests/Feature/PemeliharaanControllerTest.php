<?php

namespace Tests\Feature;

use App\Models\Barang;
use App\Models\Division;
use App\Models\KategoriBarang;
use App\Models\Pemeliharaan;
use App\Models\Satuan;
use App\Models\StokMasuk;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PemeliharaanControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_completing_a_repair_returns_its_quantity_to_stock_and_records_stock_in(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $division = Division::create(['name' => 'Angkutan', 'code' => 'ANGKUTAN', 'is_active' => true]);
        $barang = $this->createBarang($division, 'BRG-REPAIR-1', 'Rambu Rusak', 0);
        $pemeliharaan = Pemeliharaan::create([
            'barang_id' => $barang->id,
            'tanggal' => '2026-11-05',
            'deskripsi_kerusakan' => 'Lampu tidak menyala.',
            'biaya' => 150000,
            'jumlah' => 2,
            'status' => 'Dalam Perbaikan',
            'petugas_id' => $admin->id,
        ]);

        $this->actingAs($admin)
            ->post(route('pemeliharaan.complete', $pemeliharaan))
            ->assertRedirect(route('pemeliharaan.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('barangs', [
            'id' => $barang->id,
            'stok_akhir' => 2,
            'status' => 'Di Gudang',
            'kondisi' => 'Baik',
        ]);
        $this->assertDatabaseHas('pemeliharaans', [
            'id' => $pemeliharaan->id,
            'status' => 'Sudah Diperbaiki',
        ]);
        $this->assertDatabaseHas('stok_masuks', [
            'barang_id' => $barang->id,
            'jumlah' => 2,
            'user_id' => $admin->id,
            'keterangan' => "Barang kembali dari pemeliharaan #{$pemeliharaan->id}.",
        ]);

        $this->actingAs($admin)
            ->post(route('pemeliharaan.complete', $pemeliharaan))
            ->assertStatus(409);

        $this->assertSame(1, StokMasuk::where('barang_id', $barang->id)->count());
    }

    public function test_external_item_is_registered_with_zero_stock_and_added_to_stock_when_repaired(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $division = Division::create(['name' => 'Lalu Lintas', 'code' => 'LALIN', 'is_active' => true]);
        $kategori = KategoriBarang::create(['nama_kategori' => 'Lampu']);
        $satuan = Satuan::create(['nama_satuan' => 'Unit']);

        $this->actingAs($admin)
            ->post(route('pemeliharaan.store'), [
                'item_source' => 'external',
                'division_id' => $division->id,
                'nama_barang' => 'Lampu Merah Simpang A',
                'kategori_id' => $kategori->id,
                'satuan_id' => $satuan->id,
                'jumlah' => 1,
                'tanggal' => '2026-11-05',
                'deskripsi_kerusakan' => 'Tidak menyala.',
                'biaya' => 0,
                'petugas_id' => $admin->id,
            ])
            ->assertRedirect(route('pemeliharaan.index'))
            ->assertSessionHas('success');

        $barang = Barang::where('nama_barang', 'Lampu Merah Simpang A')->firstOrFail();
        $pemeliharaan = Pemeliharaan::where('barang_id', $barang->id)->firstOrFail();

        $this->assertSame(0, $barang->stok_akhir);
        $this->assertSame('Dalam Perbaikan', $barang->status);
        $this->assertSame('Dalam Perbaikan', $pemeliharaan->status);

        $this->actingAs($admin)
            ->post(route('pemeliharaan.complete', $pemeliharaan))
            ->assertRedirect(route('pemeliharaan.index'));

        $this->assertDatabaseHas('barangs', [
            'id' => $barang->id,
            'stok_akhir' => 1,
            'status' => 'Di Gudang',
        ]);
        $this->assertDatabaseHas('stok_masuks', [
            'barang_id' => $barang->id,
            'jumlah' => 1,
        ]);
        $this->assertDatabaseMissing('stok_keluars', ['barang_id' => $barang->id]);
    }

    public function test_existing_item_is_recorded_as_damaged_stock_out_when_repair_is_started(): void
    {
        $user = User::factory()->create(['role' => 'admin']);
        $division = Division::create(['name' => 'Angkutan', 'code' => 'ANGKUTAN', 'is_active' => true]);
        $barang = $this->createBarang($division, 'BRG-REPAIR-OUT', 'Cat Marka Jalan', 3);

        $this->actingAs($user)
            ->post(route('pemeliharaan.store'), [
                'item_source' => 'existing',
                'barang_id' => $barang->id,
                'jumlah' => 1,
                'tanggal' => '2026-11-05',
                'deskripsi_kerusakan' => 'Kaleng cat rusak.',
                'biaya' => 100000,
                'petugas_id' => $user->id,
            ])
            ->assertRedirect(route('pemeliharaan.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('stok_keluars', [
            'barang_id' => $barang->id,
            'jumlah' => 1,
            'alasan_keluar' => 'rusak',
            'tanggal_keluar' => '2026-11-05',
            'petugas_id' => $user->id,
            'keterangan' => 'Dikeluarkan dari gudang untuk pemeliharaan.',
        ]);
        $this->assertDatabaseHas('barangs', [
            'id' => $barang->id,
            'stok_akhir' => 2,
            'status' => 'Dalam Perbaikan',
        ]);
        $this->assertDatabaseHas('pemeliharaans', [
            'barang_id' => $barang->id,
            'jumlah' => 1,
            'status' => 'Dalam Perbaikan',
        ]);
    }

    public function test_existing_item_cannot_start_repair_when_stock_is_insufficient(): void
    {
        $user = User::factory()->create(['role' => 'admin']);
        $division = Division::create(['name' => 'Angkutan', 'code' => 'ANGKUTAN', 'is_active' => true]);
        $barang = $this->createBarang($division, 'BRG-REPAIR-LOW', 'Cat Marka Jalan', 1);

        $this->actingAs($user)
            ->from(route('pemeliharaan.create'))
            ->post(route('pemeliharaan.store'), [
                'item_source' => 'existing',
                'barang_id' => $barang->id,
                'jumlah' => 2,
                'tanggal' => '2026-11-05',
                'deskripsi_kerusakan' => 'Dua kaleng rusak.',
                'biaya' => 0,
                'petugas_id' => $user->id,
            ])
            ->assertRedirect(route('pemeliharaan.create'))
            ->assertSessionHasErrors('jumlah');

        $this->assertDatabaseHas('barangs', [
            'id' => $barang->id,
            'stok_akhir' => 1,
            'status' => 'Dalam Perbaikan',
        ]);
        $this->assertDatabaseMissing('stok_keluars', ['barang_id' => $barang->id]);
        $this->assertDatabaseMissing('pemeliharaans', ['barang_id' => $barang->id]);
    }

    public function test_user_cannot_complete_a_repair_for_another_division(): void
    {
        $userDivision = Division::create(['name' => 'Angkutan', 'code' => 'ANGKUTAN', 'is_active' => true]);
        $otherDivision = Division::create(['name' => 'Lalu Lintas', 'code' => 'LALIN', 'is_active' => true]);
        $user = User::factory()->create([
            'role' => 'petugas_gudang',
            'division_id' => $userDivision->id,
        ]);
        $barang = $this->createBarang($otherDivision, 'BRG-REPAIR-2', 'Lampu Lalin', 0);
        $pemeliharaan = Pemeliharaan::create([
            'barang_id' => $barang->id,
            'tanggal' => '2026-11-05',
            'deskripsi_kerusakan' => 'Lampu tidak menyala.',
            'biaya' => 0,
            'jumlah' => 1,
            'status' => 'Dalam Perbaikan',
            'petugas_id' => $user->id,
        ]);

        $this->actingAs($user)
            ->post(route('pemeliharaan.complete', $pemeliharaan))
            ->assertForbidden();

        $this->assertDatabaseHas('pemeliharaans', [
            'id' => $pemeliharaan->id,
            'status' => 'Dalam Perbaikan',
        ]);
        $this->assertDatabaseHas('barangs', [
            'id' => $barang->id,
            'stok_akhir' => 0,
        ]);
        $this->assertDatabaseMissing('stok_masuks', ['barang_id' => $barang->id]);
    }

    public function test_existing_item_cannot_receive_a_second_open_repair_record(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $division = Division::create(['name' => 'Angkutan', 'code' => 'ANGKUTAN', 'is_active' => true]);
        $barang = $this->createBarang($division, 'BRG-REPAIR-3', 'Rambu Rusak', 0);
        Pemeliharaan::create([
            'barang_id' => $barang->id,
            'tanggal' => '2026-11-05',
            'deskripsi_kerusakan' => 'Lampu tidak menyala.',
            'biaya' => 0,
            'jumlah' => 1,
            'status' => 'Dalam Perbaikan',
            'petugas_id' => $admin->id,
        ]);

        $this->actingAs($admin)
            ->from(route('pemeliharaan.create'))
            ->post(route('pemeliharaan.store'), [
                'item_source' => 'existing',
                'barang_id' => $barang->id,
                'jumlah' => 1,
                'tanggal' => '2026-11-05',
                'deskripsi_kerusakan' => 'Kerusakan yang sama.',
                'biaya' => 0,
                'petugas_id' => $admin->id,
            ])
            ->assertRedirect(route('pemeliharaan.create'))
            ->assertSessionHasErrors('barang_id');

        $this->assertSame(1, Pemeliharaan::where('barang_id', $barang->id)->count());
    }

    private function createBarang(Division $division, string $code, string $name, int $stock): Barang
    {
        $kategori = KategoriBarang::create(['nama_kategori' => 'Rambu']);
        $satuan = Satuan::create(['nama_satuan' => 'Unit']);

        return Barang::create([
            'division_id' => $division->id,
            'kode_barang' => $code,
            'nama_barang' => $name,
            'kategori_id' => $kategori->id,
            'satuan_id' => $satuan->id,
            'harga_beli' => 0,
            'stok_minimum' => 0,
            'stok_akhir' => $stock,
            'kondisi' => 'Rusak Ringan',
            'status' => 'Dalam Perbaikan',
        ]);
    }
}
