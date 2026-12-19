<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\BarangRequest;
use App\Models\Division;
use App\Models\KategoriBarang;
use App\Models\StokKeluar;
use App\Models\StokMasuk;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        $barangQuery = Barang::query();
        $selectedDivision = null;

        if (! $user->isAdminUtama()) {
            $barangQuery->where('division_id', $user->division_id);
        } elseif ($request->filled('division_id')) {
            $barangQuery->where('division_id', $request->division_id);
            $selectedDivision = Division::find($request->division_id);
        }

        $totalJenisBarang = (clone $barangQuery)->count();
        $totalNilaiStok = (clone $barangQuery)->selectRaw('SUM(stok_akhir * harga_beli) as total')->value('total') ?? 0;
        $totalBawahStokMin = (clone $barangQuery)->whereColumn('stok_akhir', '<=', 'stok_minimum')->count();

        $threeDaysFromNow = Carbon::now()->addDays(30);
        $totalMendekatiExpired = (clone $barangQuery)->whereNotNull('tanggal_expired')
            ->where('tanggal_expired', '<=', $threeDaysFromNow)
            ->where('tanggal_expired', '>=', Carbon::today())
            ->count();

        $totalExpired = (clone $barangQuery)->whereNotNull('tanggal_expired')
            ->where('tanggal_expired', '<', Carbon::today())
            ->count();

        $barangBawahStokMin = (clone $barangQuery)->with('kategori', 'satuan', 'division')
            ->whereColumn('stok_akhir', '<=', 'stok_minimum')
            ->limit(10)
            ->get();

        $barangMendekatiExpired = (clone $barangQuery)->with('kategori', 'satuan', 'division')
            ->whereNotNull('tanggal_expired')
            ->where('tanggal_expired', '<=', $threeDaysFromNow)
            ->orderBy('tanggal_expired')
            ->limit(10)
            ->get();

        // Grafik stok masuk vs keluar per bulan (6 bulan terakhir)
        $masukPerBulan = [];
        $keluarPerBulan = [];
        $labelBulan = [];

        for ($i = 5; $i >= 0; $i--) {
            $bulan = Carbon::now()->subMonths($i);
            $labelBulan[] = $bulan->format('M Y');

            $masukQuery = StokMasuk::whereYear('tanggal_masuk', $bulan->year)
                ->whereMonth('tanggal_masuk', $bulan->month);

            $keluarQuery = StokKeluar::whereYear('tanggal_keluar', $bulan->year)
                ->whereMonth('tanggal_keluar', $bulan->month);

            if (! $user->isAdminUtama()) {
                $masukQuery->whereHas('barang', fn ($q) => $q->where('division_id', $user->division_id));
                $keluarQuery->whereHas('barang', fn ($q) => $q->where('division_id', $user->division_id));
            } elseif ($request->filled('division_id')) {
                $masukQuery->whereHas('barang', fn ($q) => $q->where('division_id', $request->division_id));
                $keluarQuery->whereHas('barang', fn ($q) => $q->where('division_id', $request->division_id));
            }

            $masukPerBulan[] = $masukQuery->sum('jumlah');
            $keluarPerBulan[] = $keluarQuery->sum('jumlah');
        }

        // Grafik barang berdasarkan kategori
        if (! $user->isAdminUtama()) {
            $kategoriData = KategoriBarang::withCount(['barangs' => fn ($q) => $q->where('division_id', $user->division_id)])->get();
        } elseif ($request->filled('division_id')) {
            $kategoriData = KategoriBarang::withCount(['barangs' => fn ($q) => $q->where('division_id', $request->division_id)])->get();
        } else {
            $kategoriData = KategoriBarang::withCount('barangs')->get();
        }

        // Data Permintaan Barang Pending
        $pendingRequestsQuery = BarangRequest::where('status', 'Menunggu');
        if (! $user->isAdminUtama()) {
            $pendingRequestsQuery->where(function ($q) use ($user) {
                $q->where('from_division_id', $user->division_id)
                    ->orWhere('to_division_id', $user->division_id);
            });
        }
        $pendingRequestsCount = $pendingRequestsQuery->count();

        // Data Persetujuan Pendaftaran Akun Pending
        $pendingApprovalsCount = 0;
        if ($user->isAdminUtama()) {
            $pendingApprovalsCount = User::where('status', 'pending')
                ->where(function ($query) {
                    $query->whereNull('division_id')
                        ->orWhereHas('division', fn ($divisionQuery) => $divisionQuery->where('is_active', true));
                })
                ->count();
        } elseif ($user->isPengelola()) {
            $pendingApprovalsCount = User::where('status', 'pending')->where('division_id', $user->division_id)->count();
        }

        // Rekap Divisi untuk Admin Utama
        $divisions = $user->isAdminUtama() ? Division::withCount('barangs')->where('is_active', true)->get() : collect();

        return view('dashboard', compact(
            'totalJenisBarang',
            'totalNilaiStok',
            'totalBawahStokMin',
            'totalMendekatiExpired',
            'totalExpired',
            'barangBawahStokMin',
            'barangMendekatiExpired',
            'masukPerBulan',
            'keluarPerBulan',
            'labelBulan',
            'kategoriData',
            'pendingRequestsCount',
            'pendingApprovalsCount',
            'divisions',
            'selectedDivision'
        ));
    }
}
