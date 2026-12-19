<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\ScanLog;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ScanController extends Controller
{
    /**
     * Halaman Scanner Barcode via Kamera Device (HTML5-QRCode)
     */
    public function index(): View
    {
        return view('scan.index');
    }

    /**
     * AJAX Lookup data barang berdasarkan barcode yang dipindai
     */
    public function lookup(Request $request): JsonResponse
    {
        $request->validate([
            'code' => 'required|string|max:255',
            'scan_type' => 'nullable|string|in:stok_masuk,stok_keluar,detail_barang,quick_scan',
        ]);

        $code = trim($request->code);
        $scanType = $request->scan_type ?? 'quick_scan';
        $path = parse_url($code, PHP_URL_PATH);
        $barang = null;

        if (is_string($path) && preg_match('~(?:^|/)master/barang/(\d+)/?$~', $path, $matches)) {
            $barang = Barang::with('kategori', 'satuan', 'lokasiGudang')->find($matches[1]);
        } else {
            $barang = Barang::with('kategori', 'satuan', 'lokasiGudang')
                ->where(function ($query) use ($code) {
                    $query->where('barcode', $code)
                        ->orWhere('kode_barang', $code);
                })
                ->first();

            if (! $barang && ctype_digit($code)) {
                $barang = Barang::with('kategori', 'satuan', 'lokasiGudang')->find($code);
            }
        }

        if (! $barang) {
            return response()->json([
                'success' => false,
                'message' => "Barang dengan barcode '{$code}' tidak ditemukan di sistem.",
            ], 404);
        }

        $user = $request->user();
        if (! $user->isAdminUtama() && (int) $barang->division_id !== (int) $user->division_id) {
            abort(403, 'Anda tidak memiliki akses ke barang dari divisi lain.');
        }

        // Catat ke scan_logs untuk histori & data pengujian skripsi BAB IV
        ScanLog::create([
            'barang_id' => $barang->id,
            'user_id' => $user->id,
            'scan_type' => $scanType,
            'barcode_scanned' => $code,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Barang ditemukan',
            'data' => [
                'id' => $barang->id,
                'kode_barang' => $barang->kode_barang,
                'barcode' => $barang->barcode,
                'nama_barang' => $barang->nama_barang,
                'kategori' => $barang->kategori ? $barang->kategori->nama_kategori : '-',
                'satuan' => $barang->satuan ? $barang->satuan->nama_satuan : '-',
                'lokasi' => $barang->lokasiGudang ? $barang->lokasiGudang->nama_lokasi : '-',
                'stok_akhir' => $barang->stok_akhir,
                'stok_minimum' => $barang->stok_minimum,
                'kondisi' => $barang->kondisi,
                'status' => $barang->status,
                'harga_beli' => $barang->harga_beli,
                'formatted_harga' => 'Rp '.number_format($barang->harga_beli, 0, ',', '.'),
                'detail_url' => route('master.barang.show', $barang->id),
                'stock_in_url' => route('transaksi.masuk.create', ['barang_id' => $barang->id]),
                'stock_out_url' => route('transaksi.keluar.create', ['barang_id' => $barang->id]),
            ],
        ]);
    }
}
