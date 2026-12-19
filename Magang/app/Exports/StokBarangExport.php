<?php

namespace App\Exports;

use App\Models\Barang;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class StokBarangExport implements FromCollection, WithHeadings, WithStyles, ShouldAutoSize, WithTitle
{
    protected array $filters;

    public function __construct(array $filters = [])
    {
        $this->filters = $filters;
    }

    public function collection()
    {
        $query = Barang::with('kategori', 'satuan', 'lokasiGudang');

        if (!empty($this->filters['kategori_id'])) {
            $query->where('kategori_id', $this->filters['kategori_id']);
        }

        if (!empty($this->filters['kondisi'])) {
            $query->where('kondisi', $this->filters['kondisi']);
        }

        return $query->get()->map(function ($barang) {
            return [
                'Kode Barang'      => $barang->kode_barang,
                'Nama Barang'      => $barang->nama_barang,
                'Kategori'         => $barang->kategori->nama_kategori ?? '-',
                'Merek'            => $barang->merek ?? '-',
                'Satuan'           => $barang->satuan->nama_satuan ?? '-',
                'Harga Beli (Rp)'  => number_format($barang->harga_beli, 0, ',', '.'),
                'Stok Akhir'       => $barang->stok_akhir,
                'Stok Minimum'     => $barang->stok_minimum,
                'Total Nilai (Rp)' => number_format($barang->stok_akhir * $barang->harga_beli, 0, ',', '.'),
                'Kondisi'          => $barang->kondisi,
                'Status'           => $barang->status,
                'Lokasi'           => ($barang->lokasiGudang->nama_gudang ?? '-') . ' - ' . ($barang->lokasiGudang->nama_rak ?? '-'),
                'Tgl Expired'      => $barang->tanggal_expired ?? '-',
            ];
        });
    }

    public function headings(): array
    {
        return [
            'Kode Barang',
            'Nama Barang',
            'Kategori',
            'Merek',
            'Satuan',
            'Harga Beli (Rp)',
            'Stok Akhir',
            'Stok Minimum',
            'Total Nilai (Rp)',
            'Kondisi',
            'Status',
            'Lokasi',
            'Tgl Expired',
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => ['font' => ['bold' => true, 'color' => ['argb' => 'FFFFFFFF']], 'fill' => ['fillType' => 'solid', 'startColor' => ['argb' => 'FF1e40af']]],
        ];
    }

    public function title(): string
    {
        return 'Laporan Stok Barang';
    }
}
