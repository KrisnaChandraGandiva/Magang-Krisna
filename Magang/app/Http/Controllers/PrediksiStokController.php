<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\KategoriBarang;
use Illuminate\Http\Request;

class PrediksiStokController extends Controller
{
    /**
     * Dashboard Prediksi Kebutuhan Stok (Metode Reorder Point & Simple Moving Average)
     */
    public function index(Request $request)
    {
        $kategoriId = $request->kategori_id;
        $periodeMonths = $request->get('periode', 3); // 3 atau 6 bulan

        $query = Barang::with('kategori', 'satuan');

        if ($kategoriId) {
            $query->where('kategori_id', $kategoriId);
        }

        $barangs = $query->orderBy('nama_barang', 'asc')->get();

        $predictions = [];
        $summary = [
            'total_items' => 0,
            'warning_items' => 0,  // Stok <= ROP
            'critical_items' => 0, // Stok <= Safety Stock
            'safe_items' => 0,
            'total_predicted_demand' => 0,
        ];

        $chartLabels = [];
        $chartStokAkhir = [];
        $chartRop = [];
        $chartMovingAvg = [];

        foreach ($barangs as $barang) {
            $rop = $barang->calculateRop(30);
            $sma = $barang->calculateMovingAverage($periodeMonths);

            $predictionItem = [
                'barang' => $barang,
                'rop' => $rop,
                'sma' => $sma,
            ];

            $predictions[] = $predictionItem;

            $summary['total_items']++;
            $summary['total_predicted_demand'] += $sma['predicted_demand'];

            if ($barang->stok_akhir <= $rop['safety_stock']) {
                $summary['critical_items']++;
            } elseif ($barang->stok_akhir <= $rop['rop']) {
                $summary['warning_items']++;
            } else {
                $summary['safe_items']++;
            }

            // Top items for Chart
            if (count($chartLabels) < 10) {
                $chartLabels[] = $barang->nama_barang;
                $chartStokAkhir[] = $barang->stok_akhir;
                $chartRop[] = $rop['rop'];
                $chartMovingAvg[] = $sma['predicted_demand'];
            }
        }

        $kategoris = KategoriBarang::all();

        return view('prediksi.index', compact(
            'predictions',
            'summary',
            'kategoris',
            'kategoriId',
            'periodeMonths',
            'chartLabels',
            'chartStokAkhir',
            'chartRop',
            'chartMovingAvg'
        ));
    }
}
