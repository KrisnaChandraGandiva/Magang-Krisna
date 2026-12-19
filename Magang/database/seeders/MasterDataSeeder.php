<?php

namespace Database\Seeders;

use App\Models\Barang;
use App\Models\KategoriBarang;
use App\Models\LokasiGudang;
use App\Models\Satuan;
use App\Models\StokMasuk;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Database\Seeder;

class MasterDataSeeder extends Seeder
{
    public function run(): void
    {
        // Kategori Barang
        $kategori = [
            'Rambu Lalu Lintas',
            'Traffic Light (APILL)',
            'Marka Jalan',
            'Perlengkapan Jalan',
            'CCTV & Pengawasan',
            'Rambu Petunjuk',
            'Delineator',
        ];

        $kategoriIds = [];
        foreach ($kategori as $nama) {
            $k = KategoriBarang::create(['nama_kategori' => $nama]);
            $kategoriIds[$nama] = $k->id;
        }

        // Satuan
        $satuans = ['Unit', 'Set', 'Lembar', 'Buah', 'Meter', 'Pasang', 'Box'];
        $satuanIds = [];
        foreach ($satuans as $nama) {
            $s = Satuan::create(['nama_satuan' => $nama]);
            $satuanIds[$nama] = $s->id;
        }

        // Supplier
        $suppliers = [
            ['nama_supplier' => 'CV. Mitra Jaya Teknik', 'alamat' => 'Jl. A. Yani No. 12, Banjarmasin', 'kontak' => '0511-3254789'],
            ['nama_supplier' => 'PT. Sarana Infrastruktur Kalimantan', 'alamat' => 'Jl. Gatot Subroto No. 45, Banjarmasin', 'kontak' => '0511-4231100'],
            ['nama_supplier' => 'UD. Elektronik Borneo', 'alamat' => 'Jl. Veteran No. 22, Banjarmasin', 'kontak' => '082154321098'],
        ];
        foreach ($suppliers as $s) {
            Supplier::create($s);
        }

        // Lokasi Gudang
        $lokasis = [
            ['nama_gudang' => 'Gudang Utama Dishub', 'nama_rak' => 'Rak A', 'keterangan' => 'Gudang penyimpanan utama bidang lalu lintas'],
            ['nama_gudang' => 'Gudang Utama Dishub', 'nama_rak' => 'Rak B', 'keterangan' => 'Rak untuk peralatan elektronik'],
            ['nama_gudang' => 'Gudang Cadangan', 'nama_rak' => 'Rak C', 'keterangan' => 'Gudang cadangan untuk barang rusak'],
        ];
        $lokasiIds = [];
        foreach ($lokasis as $l) {
            $lok = LokasiGudang::create($l);
            $lokasiIds[] = $lok->id;
        }

        // Data Barang (20+ item)
        $barangs = [
            ['kode_barang' => 'RLL-001', 'nama_barang' => 'Rambu Stop (R1)', 'kategori' => 'Rambu Lalu Lintas', 'satuan' => 'Buah', 'merek' => 'Korindo', 'harga_beli' => 350000, 'stok_minimum' => 5, 'stok_akhir' => 25, 'kondisi' => 'Baik', 'status' => 'Di Gudang'],
            ['kode_barang' => 'RLL-002', 'nama_barang' => 'Rambu Dilarang Parkir (R8)', 'kategori' => 'Rambu Lalu Lintas', 'satuan' => 'Buah', 'merek' => 'Korindo', 'harga_beli' => 275000, 'stok_minimum' => 5, 'stok_akhir' => 18, 'kondisi' => 'Baik', 'status' => 'Di Gudang'],
            ['kode_barang' => 'RLL-003', 'nama_barang' => 'Rambu Batas Kecepatan 40km/h', 'kategori' => 'Rambu Lalu Lintas', 'satuan' => 'Buah', 'merek' => 'Elnusa', 'harga_beli' => 300000, 'stok_minimum' => 5, 'stok_akhir' => 12, 'kondisi' => 'Baik', 'status' => 'Di Gudang'],
            ['kode_barang' => 'RLL-004', 'nama_barang' => 'Rambu Hati-Hati (W1)', 'kategori' => 'Rambu Lalu Lintas', 'satuan' => 'Buah', 'merek' => 'Elnusa', 'harga_beli' => 290000, 'stok_minimum' => 3, 'stok_akhir' => 2, 'kondisi' => 'Baik', 'status' => 'Di Gudang'],
            ['kode_barang' => 'TL-001', 'nama_barang' => 'Traffic Light LED 3 Aspek', 'kategori' => 'Traffic Light (APILL)', 'satuan' => 'Set', 'merek' => 'Siemens', 'harga_beli' => 15000000, 'stok_minimum' => 2, 'stok_akhir' => 5, 'kondisi' => 'Baik', 'status' => 'Di Gudang'],
            ['kode_barang' => 'TL-002', 'nama_barang' => 'Traffic Light LED 4 Aspek', 'kategori' => 'Traffic Light (APILL)', 'satuan' => 'Set', 'merek' => 'Siemens', 'harga_beli' => 18500000, 'stok_minimum' => 1, 'stok_akhir' => 3, 'kondisi' => 'Baik', 'status' => 'Di Gudang'],
            ['kode_barang' => 'TL-003', 'nama_barang' => 'Controller Traffic Light', 'kategori' => 'Traffic Light (APILL)', 'satuan' => 'Unit', 'merek' => 'Aldridge', 'harga_beli' => 8000000, 'stok_minimum' => 2, 'stok_akhir' => 4, 'kondisi' => 'Baik', 'status' => 'Di Gudang'],
            ['kode_barang' => 'TL-004', 'nama_barang' => 'Traffic Light Rusak (Perbaikan)', 'kategori' => 'Traffic Light (APILL)', 'satuan' => 'Set', 'merek' => 'Siemens', 'harga_beli' => 15000000, 'stok_minimum' => 1, 'stok_akhir' => 1, 'kondisi' => 'Rusak Ringan', 'status' => 'Dalam Perbaikan'],
            ['kode_barang' => 'MJ-001', 'nama_barang' => 'Cat Marka Jalan Thermoplastic Putih', 'kategori' => 'Marka Jalan', 'satuan' => 'Box', 'merek' => 'Propan', 'harga_beli' => 850000, 'stok_minimum' => 10, 'stok_akhir' => 35, 'kondisi' => 'Baik', 'status' => 'Di Gudang', 'tanggal_expired' => '2027-06-01'],
            ['kode_barang' => 'MJ-002', 'nama_barang' => 'Cat Marka Jalan Thermoplastic Kuning', 'kategori' => 'Marka Jalan', 'satuan' => 'Box', 'merek' => 'Propan', 'harga_beli' => 870000, 'stok_minimum' => 10, 'stok_akhir' => 20, 'kondisi' => 'Baik', 'status' => 'Di Gudang', 'tanggal_expired' => '2027-06-01'],
            ['kode_barang' => 'MJ-003', 'nama_barang' => 'Manik Kaca (Glass Bead) Retroreflective', 'kategori' => 'Marka Jalan', 'satuan' => 'Box', 'merek' => 'Potters', 'harga_beli' => 420000, 'stok_minimum' => 5, 'stok_akhir' => 8, 'kondisi' => 'Baik', 'status' => 'Di Gudang', 'tanggal_expired' => '2026-12-31'],
            ['kode_barang' => 'PJ-001', 'nama_barang' => 'Guard Rail Besi', 'kategori' => 'Perlengkapan Jalan', 'satuan' => 'Meter', 'merek' => 'Krakatau Steel', 'harga_beli' => 250000, 'stok_minimum' => 20, 'stok_akhir' => 150, 'kondisi' => 'Baik', 'status' => 'Di Gudang'],
            ['kode_barang' => 'PJ-002', 'nama_barang' => 'Paku Macan Jalan', 'kategori' => 'Perlengkapan Jalan', 'satuan' => 'Box', 'merek' => 'Lokal', 'harga_beli' => 125000, 'stok_minimum' => 5, 'stok_akhir' => 30, 'kondisi' => 'Baik', 'status' => 'Di Gudang'],
            ['kode_barang' => 'PJ-003', 'nama_barang' => 'Cermin Tikungan 600mm', 'kategori' => 'Perlengkapan Jalan', 'satuan' => 'Buah', 'merek' => 'Lokal', 'harga_beli' => 450000, 'stok_minimum' => 3, 'stok_akhir' => 7, 'kondisi' => 'Baik', 'status' => 'Di Gudang'],
            ['kode_barang' => 'PJ-004', 'nama_barang' => 'Lampu PJU LED 50 Watt', 'kategori' => 'Perlengkapan Jalan', 'satuan' => 'Unit', 'merek' => 'Philips', 'harga_beli' => 750000, 'stok_minimum' => 5, 'stok_akhir' => 4, 'kondisi' => 'Baik', 'status' => 'Di Gudang'],
            ['kode_barang' => 'CCTV-001', 'nama_barang' => 'Kamera CCTV Outdoor 2MP', 'kategori' => 'CCTV & Pengawasan', 'satuan' => 'Unit', 'merek' => 'Hikvision', 'harga_beli' => 1200000, 'stok_minimum' => 2, 'stok_akhir' => 8, 'kondisi' => 'Baik', 'status' => 'Di Gudang'],
            ['kode_barang' => 'CCTV-002', 'nama_barang' => 'Kamera CCTV PTZ 4MP', 'kategori' => 'CCTV & Pengawasan', 'satuan' => 'Unit', 'merek' => 'Dahua', 'harga_beli' => 3500000, 'stok_minimum' => 1, 'stok_akhir' => 3, 'kondisi' => 'Baik', 'status' => 'Di Gudang'],
            ['kode_barang' => 'CCTV-003', 'nama_barang' => 'DVR 16 Channel', 'kategori' => 'CCTV & Pengawasan', 'satuan' => 'Unit', 'merek' => 'Hikvision', 'harga_beli' => 2200000, 'stok_minimum' => 1, 'stok_akhir' => 2, 'kondisi' => 'Baik', 'status' => 'Di Gudang'],
            ['kode_barang' => 'DEL-001', 'nama_barang' => 'Delineator Plastik Fleksibel', 'kategori' => 'Delineator', 'satuan' => 'Buah', 'merek' => 'Lokal', 'harga_beli' => 85000, 'stok_minimum' => 20, 'stok_akhir' => 75, 'kondisi' => 'Baik', 'status' => 'Di Gudang'],
            ['kode_barang' => 'DEL-002', 'nama_barang' => 'Water Barrier Plastik 800mm', 'kategori' => 'Delineator', 'satuan' => 'Buah', 'merek' => 'Lokal', 'harga_beli' => 200000, 'stok_minimum' => 10, 'stok_akhir' => 1, 'kondisi' => 'Baik', 'status' => 'Di Gudang'],
            ['kode_barang' => 'RP-001', 'nama_barang' => 'Rambu Petunjuk Jalan Besi', 'kategori' => 'Rambu Petunjuk', 'satuan' => 'Buah', 'merek' => 'Korindo', 'harga_beli' => 500000, 'stok_minimum' => 3, 'stok_akhir' => 9, 'kondisi' => 'Baik', 'status' => 'Di Gudang'],
            ['kode_barang' => 'RP-002', 'nama_barang' => 'Tiang Rambu Galvanis 3m', 'kategori' => 'Rambu Petunjuk', 'satuan' => 'Buah', 'merek' => 'Lokal', 'harga_beli' => 350000, 'stok_minimum' => 5, 'stok_akhir' => 14, 'kondisi' => 'Baik', 'status' => 'Di Gudang'],
        ];

        $createdBarangs = [];
        foreach ($barangs as $b) {
            $kategoriId = $kategoriIds[$b['kategori']];
            $satuanId = $satuanIds[$b['satuan']];
            $lokasiId = $lokasiIds[array_rand($lokasiIds)];

            $data = [
                'kode_barang' => $b['kode_barang'],
                'nama_barang' => $b['nama_barang'],
                'kategori_id' => $kategoriId,
                'satuan_id' => $satuanId,
                'merek' => $b['merek'],
                'harga_beli' => $b['harga_beli'],
                'stok_minimum' => $b['stok_minimum'],
                'stok_akhir' => $b['stok_akhir'],
                'kondisi' => $b['kondisi'],
                'status' => $b['status'],
                'lokasi_gudang_id' => $lokasiId,
                'deskripsi' => 'Data dummy untuk Sistem Informasi Manajemen Stok Dishub Kota Banjarmasin',
            ];

            if (isset($b['tanggal_expired'])) {
                $data['tanggal_expired'] = $b['tanggal_expired'];
            }

            $barang = Barang::create($data);
            $createdBarangs[] = $barang;
        }

        $supplierIds = Supplier::pluck('id')->all();
        $adminUserId = User::first()?->id ?? 1;

        $purchaseDates = [
            '2025-01-15',
            '2025-03-12',
            '2025-05-28',
            '2025-08-10',
            '2025-11-04',
            '2026-01-18',
            '2026-03-22',
            '2026-06-11',
        ];

        foreach ($createdBarangs as $index => $barang) {
            $baseQty = max(4, 12 - ($index % 6));
            $dates = array_values(array_slice($purchaseDates, 0, 2 + ($index % 3)));

            foreach ($dates as $offset => $tanggal) {
                $supplierId = $supplierIds[$index % count($supplierIds)];
                $quantity = $baseQty + $offset * 2;
                $purchasePrice = (float) $barang->harga_beli * (1 + ($offset * 0.04));

                StokMasuk::create([
                    'barang_id' => $barang->id,
                    'supplier_id' => $supplierId,
                    'jumlah' => $quantity,
                    'harga_beli_saat_itu' => $purchasePrice,
                    'no_bast' => 'BAST-'.strtoupper($barang->kode_barang).'-'.($offset + 1),
                    'sumber_dana' => 'APBD Dishub',
                    'tanggal_masuk' => $tanggal,
                    'user_id' => $adminUserId,
                    'keterangan' => 'Pembelian rutin persediaan alat dan perlengkapan jalan.',
                ]);
            }
        }
    }
}
