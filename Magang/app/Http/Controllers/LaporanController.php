<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Division;
use App\Models\KategoriBarang;
use App\Models\LokasiGudang;
use App\Models\StokKeluar;
use App\Models\StokMasuk;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $view = $request->string('view', 'stok')->toString();
        if (! in_array($view, ['stok', 'pembelian', 'keluar', 'semua'], true)) {
            $view = 'stok';
        }

        $kategoris = KategoriBarang::all();
        $lokasis = LokasiGudang::all();
        $divisions = $user->isAdminUtama() ? Division::where('is_active', true)->get() : collect();
        $selectedDates = collect($request->input('tanggal', []))->filter()->values()->all();

        $query = Barang::with('kategori', 'satuan', 'lokasiGudang', 'division');

        if (! $user->isAdminUtama()) {
            $query->where('division_id', $user->division_id);
        } elseif ($request->filled('division_id')) {
            $query->where('division_id', $request->division_id);
        }

        if ($request->kategori_id) {
            $query->where('kategori_id', $request->kategori_id);
        }

        if ($request->lokasi_id) {
            $query->where('lokasi_gudang_id', $request->lokasi_id);
        }

        if ($request->kondisi) {
            $query->where('kondisi', $request->kondisi);
        }

        $barangs = $query->get();
        $barangIds = $barangs->pluck('id');

        $riwayatPembelian = StokMasuk::with(['barang.kategori', 'supplier'])
            ->whereIn('barang_id', $barangIds)
            ->when($selectedDates, fn ($q) => $q->whereIn('tanggal_masuk', $selectedDates))
            ->when(! $selectedDates && $request->tanggal_dari, fn ($q) => $q->where('tanggal_masuk', '>=', $request->tanggal_dari))
            ->when(! $selectedDates && $request->tanggal_sampai, fn ($q) => $q->where('tanggal_masuk', '<=', $request->tanggal_sampai))
            ->orderBy('tanggal_masuk', 'asc')
            ->orderBy('created_at', 'asc')
            ->get();

        $riwayatStokKeluar = StokKeluar::with(['barang', 'petugas'])
            ->whereIn('barang_id', $barangIds)
            ->when($selectedDates, fn ($q) => $q->whereIn('tanggal_keluar', $selectedDates))
            ->when(! $selectedDates && $request->tanggal_dari, fn ($q) => $q->where('tanggal_keluar', '>=', $request->tanggal_dari))
            ->when(! $selectedDates && $request->tanggal_sampai, fn ($q) => $q->where('tanggal_keluar', '<=', $request->tanggal_sampai))
            ->orderBy('tanggal_keluar', 'asc')
            ->orderBy('created_at', 'asc')
            ->get();

        $totalNilai = $barangs->sum(fn ($b) => $b->stok_akhir * $b->harga_beli);

        // Laporan kartu stok per barang (jika barang dipilih)
        $kartuStok = null;
        $barangDipilih = null;
        if ($request->barang_id_kartu) {
            $candidateBarang = Barang::find($request->barang_id_kartu);
            if ($candidateBarang && ($user->isAdminUtama() || (int) $candidateBarang->division_id === (int) $user->division_id)) {
                $barangDipilih = $candidateBarang;
                $kartuStokMasuk = StokMasuk::where('barang_id', $barangDipilih->id)
                    ->when($request->tanggal_dari, fn ($q) => $q->where('tanggal_masuk', '>=', $request->tanggal_dari))
                    ->when($request->tanggal_sampai, fn ($q) => $q->where('tanggal_masuk', '<=', $request->tanggal_sampai))
                    ->get()->map(fn ($s) => [
                        'tanggal' => $s->tanggal_masuk,
                        'keterangan' => 'Masuk - '.($s->no_bast ?? '-'),
                        'masuk' => $s->jumlah,
                        'keluar' => 0,
                        'saldo' => 0,
                    ]);

                $kartuStokKeluar = StokKeluar::where('barang_id', $barangDipilih->id)
                    ->when($request->tanggal_dari, fn ($q) => $q->where('tanggal_keluar', '>=', $request->tanggal_dari))
                    ->when($request->tanggal_sampai, fn ($q) => $q->where('tanggal_keluar', '<=', $request->tanggal_sampai))
                    ->get()->map(fn ($s) => [
                        'tanggal' => $s->tanggal_keluar,
                        'keterangan' => 'Keluar - '.ucfirst($s->alasan_keluar),
                        'masuk' => 0,
                        'keluar' => $s->jumlah,
                        'saldo' => 0,
                    ]);

                $kartuStok = $kartuStokMasuk->concat($kartuStokKeluar)->sortBy('tanggal')->values();
                $saldo = 0;
                $kartuStok = $kartuStok->map(function ($item) use (&$saldo) {
                    $saldo = $saldo + $item['masuk'] - $item['keluar'];
                    $item['saldo'] = $saldo;

                    return $item;
                });
            }
        }

        $allBarangsQuery = Barang::orderBy('nama_barang');
        if (! $user->isAdminUtama()) {
            $allBarangsQuery->where('division_id', $user->division_id);
        }
        $allBarangs = $allBarangsQuery->get();

        return view('laporan.index', compact('barangs', 'kategoris', 'lokasis', 'divisions', 'totalNilai', 'kartuStok', 'barangDipilih', 'allBarangs', 'riwayatPembelian', 'riwayatStokKeluar', 'view', 'selectedDates'));
    }

    public function exportPdf(Request $request)
    {
        $user = Auth::user();
        $view = $request->string('view', 'stok')->toString();
        $query = Barang::with('kategori', 'satuan', 'lokasiGudang', 'division');

        if (! $user->isAdminUtama()) {
            $query->where('division_id', $user->division_id);
        } elseif ($request->filled('division_id')) {
            $query->where('division_id', $request->division_id);
        }

        if ($request->kategori_id) {
            $query->where('kategori_id', $request->kategori_id);
        }

        if ($request->kondisi) {
            $query->where('kondisi', $request->kondisi);
        }

        $barangs = $query->get();
        $barangIds = $barangs->pluck('id');
        $selectedDates = collect($request->input('tanggal', []))->filter()->values()->all();

        $riwayatPembelian = StokMasuk::with(['barang.kategori', 'supplier'])
            ->whereIn('barang_id', $barangIds)
            ->when($selectedDates, fn ($q) => $q->whereIn('tanggal_masuk', $selectedDates))
            ->when(! $selectedDates && $request->tanggal_dari, fn ($q) => $q->where('tanggal_masuk', '>=', $request->tanggal_dari))
            ->when(! $selectedDates && $request->tanggal_sampai, fn ($q) => $q->where('tanggal_masuk', '<=', $request->tanggal_sampai))
            ->orderBy('tanggal_masuk', 'asc')
            ->orderBy('created_at', 'asc')
            ->get();

        $riwayatStokKeluar = StokKeluar::with(['barang', 'petugas'])
            ->whereIn('barang_id', $barangIds)
            ->when($selectedDates, fn ($q) => $q->whereIn('tanggal_keluar', $selectedDates))
            ->when(! $selectedDates && $request->tanggal_dari, fn ($q) => $q->where('tanggal_keluar', '>=', $request->tanggal_dari))
            ->when(! $selectedDates && $request->tanggal_sampai, fn ($q) => $q->where('tanggal_keluar', '<=', $request->tanggal_sampai))
            ->orderBy('tanggal_keluar', 'asc')
            ->get();

        $totalNilai = $barangs->sum(fn ($b) => $b->stok_akhir * $b->harga_beli);
        $title = match ($view) {
            'pembelian' => 'Riwayat Pembelian & Stok Masuk - Dishub Kota Banjarmasin',
            'keluar' => 'Riwayat Stok Keluar - Dishub Kota Banjarmasin',
            default => 'Laporan Stok Barang - Dishub Kota Banjarmasin',
        };

        $pdf = Pdf::loadView('laporan.pdf', compact('barangs', 'riwayatPembelian', 'riwayatStokKeluar', 'totalNilai', 'title', 'view'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('laporan-stok-barang-'.date('Y-m-d').'.pdf');
    }

    public function exportExcel(Request $request)
    {
        $user = Auth::user();
        $view = $request->string('view', 'stok')->toString();
        if ($view === 'pembelian') {
            return $this->exportPurchaseExcel($request);
        }
        if ($view === 'keluar') {
            return $this->exportStockOutExcel($request);
        }

        $query = Barang::with(['kategori', 'satuan', 'lokasiGudang', 'division']);

        if (! $user->isAdminUtama()) {
            $query->where('division_id', $user->division_id);
        } elseif ($request->filled('division_id')) {
            $query->where('division_id', $request->division_id);
        }

        if ($request->kategori_id) {
            $query->where('kategori_id', $request->kategori_id);
        }

        if ($request->lokasi_id) {
            $query->where('lokasi_gudang_id', $request->lokasi_id);
        }

        if ($request->kondisi) {
            $query->where('kondisi', $request->kondisi);
        }

        $barangs = $query->orderBy('nama_barang')->get();

        $spreadsheet = new Spreadsheet;
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Laporan Stok Barang');

        $headers = [
            'Kode',
            'Barang',
            'Divisi',
            'Kategori',
            'Harga Beli',
            'Stok',
            'Kondisi',
            'Nilai',
        ];

        $sheet->fromArray($headers, null, 'A1');
        $sheet->getStyle('A1:H1')->getFont()->setBold(true);
        $sheet->getStyle('A1:H1')->getFill()->setFillType(Fill::FILL_SOLID)
            ->getStartColor()->setARGB('FF1E40AF');
        $sheet->getStyle('A1:H1')->getFont()->getColor()->setARGB('FFFFFFFF');

        $row = 2;
        foreach ($barangs as $barang) {
            $sheet->fromArray([
                $barang->kode_barang ?? '-',
                $barang->nama_barang ?? '-',
                $barang->division->name ?? 'Semua',
                $barang->kategori->nama_kategori ?? '-',
                (float) ($barang->harga_beli ?? 0),
                (int) ($barang->stok_akhir ?? 0),
                $barang->kondisi ?? '-',
                (float) (($barang->stok_akhir ?? 0) * ($barang->harga_beli ?? 0)),
            ], null, 'A'.$row);

            $row++;
        }

        foreach (range('A', 'H') as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }

        $filename = 'laporan-stok-barang-'.date('Y-m-d').'.xlsx';

        return response()->streamDownload(function () use ($spreadsheet) {
            $writer = new Xlsx($spreadsheet);
            $writer->save('php://output');
        }, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    private function exportPurchaseExcel(Request $request)
    {
        $user = Auth::user();
        $selectedDates = collect($request->input('tanggal', []))->filter()->values()->all();

        $query = StokMasuk::with(['barang.kategori', 'barang.division', 'supplier']);

        if (! $user->isAdminUtama()) {
            $query->whereHas('barang', fn ($b) => $b->where('division_id', $user->division_id));
        } elseif ($request->filled('division_id')) {
            $query->whereHas('barang', fn ($b) => $b->where('division_id', $request->division_id));
        }

        $items = $query->when($request->kategori_id, fn ($q) => $q->whereHas('barang', fn ($b) => $b->where('kategori_id', $request->kategori_id)))
            ->when($selectedDates, fn ($q) => $q->whereIn('tanggal_masuk', $selectedDates))
            ->when(! $selectedDates && $request->tanggal_dari, fn ($q) => $q->where('tanggal_masuk', '>=', $request->tanggal_dari))
            ->when(! $selectedDates && $request->tanggal_sampai, fn ($q) => $q->where('tanggal_masuk', '<=', $request->tanggal_sampai))
            ->orderBy('tanggal_masuk')->get();

        $spreadsheet = new Spreadsheet;
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Stok Masuk');
        $sheet->fromArray(['Tanggal', 'Kode', 'Barang', 'Divisi', 'Supplier', 'Keterangan', 'Harga Beli', 'Jumlah', 'Total'], null, 'A1');
        $row = 2;
        foreach ($items as $item) {
            $sheet->fromArray([
                $item->tanggal_masuk,
                $item->barang->kode_barang ?? '-',
                $item->barang->nama_barang ?? '-',
                $item->barang->division->name ?? '-',
                $item->supplier->nama_supplier ?? '-',
                $item->keterangan ?? '-',
                (float) $item->harga_beli_saat_itu,
                (int) $item->jumlah,
                (float) ($item->harga_beli_saat_itu * $item->jumlah),
            ], null, 'A'.$row++);
        }

        return $this->downloadSpreadsheet($spreadsheet, 'riwayat-stok-masuk-'.date('Y-m-d').'.xlsx');
    }

    private function exportStockOutExcel(Request $request)
    {
        $user = Auth::user();
        $selectedDates = collect($request->input('tanggal', []))->filter()->values()->all();

        $query = StokKeluar::with(['barang.division', 'petugas']);

        if (! $user->isAdminUtama()) {
            $query->whereHas('barang', fn ($b) => $b->where('division_id', $user->division_id));
        } elseif ($request->filled('division_id')) {
            $query->whereHas('barang', fn ($b) => $b->where('division_id', $request->division_id));
        }

        $items = $query->when($request->kategori_id, fn ($q) => $q->whereHas('barang', fn ($b) => $b->where('kategori_id', $request->kategori_id)))
            ->when($selectedDates, fn ($q) => $q->whereIn('tanggal_keluar', $selectedDates))
            ->when(! $selectedDates && $request->tanggal_dari, fn ($q) => $q->where('tanggal_keluar', '>=', $request->tanggal_dari))
            ->when(! $selectedDates && $request->tanggal_sampai, fn ($q) => $q->where('tanggal_keluar', '<=', $request->tanggal_sampai))
            ->orderBy('tanggal_keluar')->get();

        $spreadsheet = new Spreadsheet;
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Riwayat Stok Keluar');
        $headers = ['Tanggal', 'Kode', 'Barang', 'Divisi', 'Alasan', 'Jumlah', 'Lokasi Pemasangan', 'Keterangan'];
        if ($user->isAdminUtama()) {
            $headers[] = 'Pelaksana';
        }
        $sheet->fromArray($headers, null, 'A1');
        $row = 2;
        foreach ($items as $item) {
            $rowData = [
                $item->tanggal_keluar,
                $item->barang->kode_barang ?? '-',
                $item->barang->nama_barang ?? '-',
                $item->barang->division->name ?? '-',
                ucfirst($item->alasan_keluar ?? '-'),
                (int) $item->jumlah,
                $item->lokasi_pemasangan ?? '-',
                $item->keterangan ?? '-',
            ];
            if ($user->isAdminUtama()) {
                $rowData[] = $item->petugas->name ?? 'Akun tidak ditemukan';
            }
            $sheet->fromArray($rowData, null, 'A'.$row++);
        }

        return $this->downloadSpreadsheet($spreadsheet, 'riwayat-stok-keluar-'.date('Y-m-d').'.xlsx');
    }

    private function downloadSpreadsheet(Spreadsheet $spreadsheet, string $filename)
    {
        return response()->streamDownload(function () use ($spreadsheet) {
            (new Xlsx($spreadsheet))->save('php://output');
        }, $filename, ['Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet']);
    }
}
