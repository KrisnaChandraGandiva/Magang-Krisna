<?php

namespace Tests\Feature;

use App\Models\Barang;
use App\Models\KategoriBarang;
use App\Models\LokasiGudang;
use App\Models\Pemeliharaan;
use App\Models\Satuan;
use App\Models\StokKeluar;
use App\Models\StokMasuk;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SidebarModuleViewsTest extends TestCase
{
    use RefreshDatabase;

    public function test_required_sidebar_views_exist(): void
    {
        $views = [
            'master.satuan.index',
            'master.satuan.create',
            'master.satuan.edit',
            'master.supplier.index',
            'master.supplier.create',
            'master.supplier.edit',
            'master.supplier.show',
            'master.barang.index',
            'master.barang.create',
            'master.barang.edit',
            'master.barang.show',
            'master.lokasi.index',
            'master.lokasi.create',
            'master.lokasi.edit',
            'transaksi.masuk.index',
            'transaksi.masuk.create',
            'transaksi.masuk.show',
            'transaksi.keluar.index',
            'transaksi.keluar.create',
            'transaksi.keluar.show',
            'pemeliharaan.index',
            'pemeliharaan.create',
            'pemeliharaan.edit',
            'pemeliharaan.show',
            'laporan.index',
            'laporan.pdf',
        ];

        foreach ($views as $view) {
            $this->assertTrue(view()->exists($view), "View {$view} tidak ditemukan.");
        }
    }

    public function test_dashboard_shows_add_category_button(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('Tambah Kategori');
    }

    public function test_transaction_and_maintenance_pages_show_delete_buttons(): void
    {
        $user = User::factory()->create(['role' => 'admin']);

        $kategori = KategoriBarang::create(['nama_kategori' => 'ATK']);
        $satuan = Satuan::create(['nama_satuan' => 'Unit']);
        $lokasi = LokasiGudang::create([
            'nama_gudang' => 'Gudang Utama',
            'nama_rak' => 'A1',
            'keterangan' => 'Rak utama',
        ]);
        $supplier = Supplier::create([
            'nama_supplier' => 'PT Demo',
            'alamat' => 'Banjarmasin',
            'kontak' => '081234567890',
        ]);
        $barang = Barang::create([
            'kode_barang' => 'BRG-001',
            'nama_barang' => 'Komputer',
            'kategori_id' => $kategori->id,
            'satuan_id' => $satuan->id,
            'merek' => 'Dell',
            'harga_beli' => 1000000,
            'stok_minimum' => 1,
            'stok_akhir' => 5,
            'kondisi' => 'Baik',
            'status' => 'Di Gudang',
            'lokasi_gudang_id' => $lokasi->id,
            'deskripsi' => 'Barang demo',
        ]);

        StokMasuk::create([
            'barang_id' => $barang->id,
            'supplier_id' => $supplier->id,
            'jumlah' => 5,
            'harga_beli_saat_itu' => 1000000,
            'no_bast' => 'BAST-001',
            'sumber_dana' => 'APBD',
            'tanggal_masuk' => now()->toDateString(),
            'user_id' => $user->id,
            'keterangan' => 'Pembelian awal',
        ]);

        StokKeluar::create([
            'barang_id' => $barang->id,
            'jumlah' => 1,
            'alasan_keluar' => 'lainnya',
            'lokasi_pemasangan' => 'Kantor',
            'tanggal_keluar' => now()->toDateString(),
            'petugas_id' => $user->id,
            'keterangan' => 'Pemakaian rutin',
        ]);

        Pemeliharaan::create([
            'barang_id' => $barang->id,
            'tanggal' => now()->toDateString(),
            'deskripsi_kerusakan' => 'Keyboard tidak berfungsi',
            'tindakan' => 'Penggantian keyboard',
            'biaya' => 250000,
            'jumlah' => 1,
            'status' => 'Dalam Perbaikan',
            'petugas_id' => $user->id,
        ]);

        $this->actingAs($user)
            ->get('/transaksi/masuk')
            ->assertOk()
            ->assertSee('Hapus');

        $this->actingAs($user)
            ->get('/transaksi/keluar')
            ->assertOk()
            ->assertSee('Hapus');

        $this->actingAs($user)
            ->get('/pemeliharaan')
            ->assertOk()
            ->assertSee('Hapus');
    }

    public function test_master_pages_show_detail_buttons(): void
    {
        $user = User::factory()->create(['role' => 'admin']);

        KategoriBarang::create(['nama_kategori' => 'ATK']);
        Satuan::create(['nama_satuan' => 'Unit']);
        LokasiGudang::create([
            'nama_gudang' => 'Gudang Utama',
            'nama_rak' => 'A1',
            'keterangan' => 'Rak utama',
        ]);

        $this->actingAs($user)
            ->get('/master/kategori')
            ->assertOk()
            ->assertSee('Detail');

        $this->actingAs($user)
            ->get('/master/satuan')
            ->assertOk()
            ->assertSee('Detail');

        $this->actingAs($user)
            ->get('/master/lokasi')
            ->assertOk()
            ->assertSee('Detail');
    }
}
