<?php

namespace Tests\Feature;

use App\Models\Barang;
use App\Models\KategoriBarang;
use App\Models\LokasiGudang;
use App\Models\Satuan;
use App\Models\StokMasuk;
use App\Models\StokKeluar;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LaporanPurchaseHistoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_laporan_shows_purchase_history_sorted_by_purchase_date(): void
    {
        $user = User::factory()->create();

        $kategori = KategoriBarang::create(['nama_kategori' => 'Elektronik']);
        $satuan = Satuan::create(['nama_satuan' => 'Unit']);
        $lokasi = LokasiGudang::create(['nama_gudang' => 'Gudang Utama', 'nama_rak' => 'A-01']);
        $supplier = Supplier::create(['nama_supplier' => 'CV Maju', 'alamat' => 'Banjarmasin']);

        $barang = Barang::create([
            'kode_barang' => 'BRG-001',
            'nama_barang' => 'Router',
            'kategori_id' => $kategori->id,
            'satuan_id' => $satuan->id,
            'merek' => 'TP-Link',
            'harga_beli' => 250000,
            'stok_minimum' => 5,
            'stok_akhir' => 10,
            'kondisi' => 'Baik',
            'status' => 'Di Gudang',
            'tanggal_expired' => null,
            'lokasi_gudang_id' => $lokasi->id,
            'deskripsi' => 'Router kantor',
        ]);

        StokMasuk::create([
            'barang_id' => $barang->id,
            'supplier_id' => $supplier->id,
            'jumlah' => 5,
            'harga_beli_saat_itu' => 200000,
            'no_bast' => 'BAST-001',
            'sumber_dana' => 'APBD',
            'tanggal_masuk' => '2026-02-10',
            'user_id' => $user->id,
            'keterangan' => 'Pembelian awal',
        ]);

        StokMasuk::create([
            'barang_id' => $barang->id,
            'supplier_id' => $supplier->id,
            'jumlah' => 5,
            'harga_beli_saat_itu' => 250000,
            'no_bast' => 'BAST-002',
            'sumber_dana' => 'APBD',
            'tanggal_masuk' => '2026-03-05',
            'user_id' => $user->id,
            'keterangan' => 'Pembelian berikutnya',
        ]);

        $purchaseDates = StokMasuk::orderBy('tanggal_masuk', 'asc')->pluck('tanggal_masuk')->all();
        $this->assertSame(['2026-02-10', '2026-03-05'], $purchaseDates);

        $response = $this->actingAs($user)->get(route('laporan.index', ['view' => 'pembelian']));

        $response->assertOk();
        $response->assertSee('Riwayat Pembelian');
        $response->assertDontSee('Data persediaan barang');
        $response->assertSee('Harga Beli');
        $response->assertSee('Tanggal');
        $response->assertSee('Supplier');
        $response->assertSee('Jumlah');
        $response->assertSee('Total');
        $response->assertSee('Rp 200.000');
        $response->assertSee('Rp 250.000');
    }

    public function test_laporan_shows_only_stock_out_history_when_selected(): void
    {
        $user = User::factory()->create(['name' => 'Admin Pelacak', 'role' => 'admin']);
        $kategori = KategoriBarang::create(['nama_kategori' => 'Perlengkapan']);
        $satuan = Satuan::create(['nama_satuan' => 'Unit']);
        $lokasi = LokasiGudang::create(['nama_gudang' => 'Gudang Utama', 'nama_rak' => 'A-01']);
        $barang = Barang::create([
            'kode_barang' => 'BRG-002',
            'nama_barang' => 'Rambu Jalan',
            'kategori_id' => $kategori->id,
            'satuan_id' => $satuan->id,
            'merek' => 'Lokal',
            'harga_beli' => 100000,
            'stok_minimum' => 1,
            'stok_akhir' => 4,
            'kondisi' => 'Baik',
            'status' => 'Di Gudang',
            'lokasi_gudang_id' => $lokasi->id,
        ]);
        StokKeluar::create([
            'barang_id' => $barang->id,
            'jumlah' => 2,
            'alasan_keluar' => 'dipasang',
            'lokasi_pemasangan' => 'Jl. Ahmad Yani',
            'tanggal_keluar' => '2026-04-10',
            'petugas_id' => $user->id,
        ]);

        $response = $this->actingAs($user)->get(route('laporan.index', ['view' => 'keluar']));

        $response->assertOk();
        $response->assertSee('Riwayat Stok Keluar');
        $response->assertSee('Dipasang');
        $response->assertSee('Jl. Ahmad Yani');
        $response->assertSee('Admin Pelacak');
        $response->assertDontSee('Data persediaan barang');
        $response->assertDontSee('Urut berdasarkan tanggal pembelian');
    }

    public function test_purchase_history_accepts_multiple_specific_dates(): void
    {
        $user = User::factory()->create();
        $kategori = KategoriBarang::create(['nama_kategori' => 'Elektronik']);
        $satuan = Satuan::create(['nama_satuan' => 'Unit']);
        $lokasi = LokasiGudang::create(['nama_gudang' => 'Gudang Utama', 'nama_rak' => 'A-01']);
        $supplier = Supplier::create(['nama_supplier' => 'CV Maju', 'alamat' => 'Banjarmasin']);
        $barang = Barang::create([
            'kode_barang' => 'BRG-003',
            'nama_barang' => 'Kamera',
            'kategori_id' => $kategori->id,
            'satuan_id' => $satuan->id,
            'merek' => 'Lokal',
            'harga_beli' => 300000,
            'stok_minimum' => 1,
            'stok_akhir' => 4,
            'kondisi' => 'Baik',
            'status' => 'Di Gudang',
            'lokasi_gudang_id' => $lokasi->id,
        ]);

        foreach ([['2026-01-10', 111000], ['2026-02-10', 222000], ['2026-03-10', 333000]] as [$date, $price]) {
            StokMasuk::create([
                'barang_id' => $barang->id,
                'supplier_id' => $supplier->id,
                'jumlah' => 1,
                'harga_beli_saat_itu' => $price,
                'tanggal_masuk' => $date,
                'user_id' => $user->id,
            ]);
        }

        $response = $this->actingAs($user)->get(route('laporan.index', [
            'view' => 'pembelian',
            'tanggal' => ['2026-01-10', '2026-03-10'],
        ]));

        $response->assertOk();
        $response->assertSee('Rp 111.000');
        $response->assertSee('Rp 333.000');
        $response->assertDontSee('Rp 222.000');
    }
}
