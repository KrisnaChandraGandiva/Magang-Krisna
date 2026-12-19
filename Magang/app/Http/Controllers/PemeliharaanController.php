<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Barang;
use App\Models\Division;
use App\Models\KategoriBarang;
use App\Models\Pemeliharaan;
use App\Models\Satuan;
use App\Models\StokKeluar;
use App\Models\StokMasuk;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class PemeliharaanController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $query = Pemeliharaan::with('barang.division', 'petugas');

        if (! $user->isAdminUtama()) {
            $query->whereHas('barang', fn ($q) => $q->where('division_id', $user->division_id));
        } elseif ($request->filled('division_id')) {
            $query->whereHas('barang', fn ($q) => $q->where('division_id', $request->division_id));
        }

        if ($request->search) {
            $query->whereHas('barang', function ($q) use ($request) {
                $q->where('nama_barang', 'like', '%'.$request->search.'%')
                    ->orWhere('kode_barang', 'like', '%'.$request->search.'%');
            });
        }

        $pemeliharaans = $query->latest()->paginate(15)->withQueryString();
        $divisions = $user->isAdminUtama() ? Division::where('is_active', true)->get() : collect();

        return view('pemeliharaan.index', compact('pemeliharaans', 'divisions'));
    }

    public function create(Request $request)
    {
        $user = Auth::user();

        $barangQuery = Barang::orderBy('nama_barang');
        $petugasQuery = User::whereIn('role', ['admin', 'petugas_gudang', 'pengelola']);

        if (! $user->isAdminUtama()) {
            $barangQuery->where('division_id', $user->division_id);
            $petugasQuery->where('division_id', $user->division_id);
        }

        $barangs = $barangQuery->get();
        $petugas = $petugasQuery->get();
        $kategoris = KategoriBarang::orderBy('nama_kategori')->get();
        $satuans = Satuan::orderBy('nama_satuan')->get();
        $divisions = $user->isAdminUtama() ? Division::where('is_active', true)->orderBy('name')->get() : collect();
        $selectedBarang = null;

        if ($request->barang_id) {
            $candidate = Barang::find($request->barang_id);
            if ($candidate && ($user->isAdminUtama() || (int) $candidate->division_id === (int) $user->division_id)) {
                $selectedBarang = $candidate;
            }
        }

        return view('pemeliharaan.create', compact('barangs', 'petugas', 'kategoris', 'satuans', 'divisions', 'selectedBarang'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        $rules = [
            'item_source' => ['required', Rule::in(['existing', 'external'])],
            'barang_id' => 'required_if:item_source,existing|nullable|exists:barangs,id',
            'nama_barang' => 'required_if:item_source,external|nullable|string|max:255',
            'kategori_id' => 'required_if:item_source,external|nullable|exists:kategori_barangs,id',
            'satuan_id' => 'required_if:item_source,external|nullable|exists:satuans,id',
            'jumlah' => 'required|integer|min:1',
            'tanggal' => 'required|date',
            'deskripsi_kerusakan' => 'required|string',
            'tindakan' => 'nullable|string',
            'biaya' => 'required|numeric|min:0',
            'petugas_id' => ['required', Rule::exists('users', 'id')],
        ];

        if ($user->isAdminUtama()) {
            $rules['division_id'] = [
                'required_if:item_source,external',
                'nullable',
                Rule::exists('divisions', 'id')->where('is_active', true),
            ];
        } else {
            $rules['petugas_id'][] = Rule::exists('users', 'id')->where('division_id', $user->division_id);
        }

        $validated = $request->validate($rules);

        $pemeliharaan = DB::transaction(function () use ($validated, $user): Pemeliharaan {
            if ($validated['item_source'] === 'external') {
                $kodeBarang = 'BRG-EXT-'.Str::upper(Str::random(10));

                while (Barang::where('kode_barang', $kodeBarang)->exists()) {
                    $kodeBarang = 'BRG-EXT-'.Str::upper(Str::random(10));
                }

                $divisionId = $user->isAdminUtama()
                    ? (int) $validated['division_id']
                    : (int) $user->division_id;
                $barang = Barang::create([
                    'division_id' => $divisionId,
                    'kode_barang' => $kodeBarang,
                    'nama_barang' => $validated['nama_barang'],
                    'kategori_id' => $validated['kategori_id'],
                    'satuan_id' => $validated['satuan_id'],
                    'harga_beli' => 0,
                    'stok_minimum' => 0,
                    'stok_akhir' => 0,
                    'kondisi' => 'Rusak Ringan',
                    'status' => 'Dalam Perbaikan',
                    'deskripsi' => 'Aset dari luar yang dicatat melalui pemeliharaan.',
                ]);
            } else {
                $barang = Barang::whereKey($validated['barang_id'])->lockForUpdate()->firstOrFail();

                if (! $user->isAdminUtama() && (int) $barang->division_id !== (int) $user->division_id) {
                    abort(403, 'Anda tidak memiliki hak untuk mencatat pemeliharaan barang divisi lain.');
                }

                if (Pemeliharaan::where('barang_id', $barang->id)->where('status', 'Dalam Perbaikan')->exists()) {
                    throw ValidationException::withMessages([
                        'barang_id' => 'Barang ini sudah memiliki catatan pemeliharaan yang belum selesai.',
                    ]);
                }

                if ($validated['jumlah'] > $barang->stok_akhir) {
                    throw ValidationException::withMessages([
                        'jumlah' => 'Jumlah yang diperbaiki melebihi stok tersedia. Untuk barang yang sudah terpasang atau dari luar, pilih sumber barang dari luar.',
                    ]);
                }

                StokKeluar::create([
                    'barang_id' => $barang->id,
                    'jumlah' => $validated['jumlah'],
                    'alasan_keluar' => 'rusak',
                    'tanggal_keluar' => $validated['tanggal'],
                    'petugas_id' => $validated['petugas_id'],
                    'keterangan' => 'Dikeluarkan dari gudang untuk pemeliharaan.',
                ]);
                $barang->decrement('stok_akhir', $validated['jumlah']);
                $barang->update(['status' => 'Dalam Perbaikan']);
            }

            $pemeliharaan = Pemeliharaan::create([
                'barang_id' => $barang->id,
                'tanggal' => $validated['tanggal'],
                'deskripsi_kerusakan' => $validated['deskripsi_kerusakan'],
                'tindakan' => $validated['tindakan'] ?? null,
                'biaya' => $validated['biaya'],
                'jumlah' => $validated['jumlah'],
                'status' => 'Dalam Perbaikan',
                'petugas_id' => $validated['petugas_id'],
            ]);

            ActivityLog::record(
                'pemeliharaan_created',
                "Pencatatan pemeliharaan {$validated['jumlah']} unit barang \"{$barang->nama_barang}\": {$validated['deskripsi_kerusakan']}"
            );

            return $pemeliharaan;
        });

        return redirect()->route('pemeliharaan.index')
            ->with('success', 'Log pemeliharaan berhasil ditambahkan.');
    }

    public function show(Pemeliharaan $pemeliharaan)
    {
        $user = Auth::user();
        $pemeliharaan->load('barang.division', 'petugas');

        if (! $user->isAdminUtama() && (int) $pemeliharaan->barang?->division_id !== (int) $user->division_id) {
            abort(403);
        }

        return view('pemeliharaan.show', compact('pemeliharaan'));
    }

    public function edit(Pemeliharaan $pemeliharaan)
    {
        $user = Auth::user();

        if (! $user->isAdminUtama() && (int) $pemeliharaan->barang?->division_id !== (int) $user->division_id) {
            abort(403);
        }

        if ($pemeliharaan->status !== 'Dalam Perbaikan') {
            return redirect()->route('pemeliharaan.index')
                ->with('error', 'Catatan yang sudah selesai diperbaiki tidak dapat diubah.');
        }

        $petugasQuery = User::whereIn('role', ['admin', 'petugas_gudang', 'pengelola']);

        if (! $user->isAdminUtama()) {
            $petugasQuery->where('division_id', $user->division_id);
        }

        $petugas = $petugasQuery->get();

        return view('pemeliharaan.edit', compact('pemeliharaan', 'petugas'));
    }

    public function update(Request $request, Pemeliharaan $pemeliharaan)
    {
        $user = Auth::user();

        if (! $user->isAdminUtama() && (int) $pemeliharaan->barang?->division_id !== (int) $user->division_id) {
            abort(403);
        }

        if ($pemeliharaan->status !== 'Dalam Perbaikan') {
            return redirect()->route('pemeliharaan.index')
                ->with('error', 'Catatan yang sudah selesai diperbaiki tidak dapat diubah.');
        }

        $petugasRule = Rule::exists('users', 'id');
        if (! $user->isAdminUtama()) {
            $petugasRule->where('division_id', $user->division_id);
        }

        $validated = $request->validate([
            'jumlah' => 'required|integer|min:1',
            'tanggal' => 'required|date',
            'deskripsi_kerusakan' => 'required|string',
            'tindakan' => 'nullable|string',
            'biaya' => 'required|numeric|min:0',
            'petugas_id' => ['required', $petugasRule],
        ]);
        $barang = $pemeliharaan->barang;
        $pemeliharaan->update($validated);

        ActivityLog::record(
            'pemeliharaan_updated',
            "Pembaruan pemeliharaan untuk barang \"{$barang->nama_barang}\""
        );

        return redirect()->route('pemeliharaan.index')
            ->with('success', 'Log pemeliharaan berhasil diperbarui.');
    }

    public function complete(Pemeliharaan $pemeliharaan)
    {
        $user = Auth::user();
        $this->authorizeMaintenance($user, $pemeliharaan);

        DB::transaction(function () use ($pemeliharaan, $user): void {
            $lockedMaintenance = Pemeliharaan::whereKey($pemeliharaan->id)->lockForUpdate()->firstOrFail();

            if ($lockedMaintenance->status !== 'Dalam Perbaikan') {
                abort(409, 'Pemeliharaan ini sudah selesai diperbaiki.');
            }

            $barang = Barang::whereKey($lockedMaintenance->barang_id)->lockForUpdate()->firstOrFail();
            $oldStok = $barang->stok_akhir;
            $barang->increment('stok_akhir', $lockedMaintenance->jumlah);
            $barang->update([
                'status' => 'Di Gudang',
                'kondisi' => 'Baik',
            ]);

            StokMasuk::create([
                'barang_id' => $barang->id,
                'jumlah' => $lockedMaintenance->jumlah,
                'harga_beli_saat_itu' => 0,
                'tanggal_masuk' => now()->toDateString(),
                'user_id' => $user->id,
                'keterangan' => "Barang kembali dari pemeliharaan #{$lockedMaintenance->id}.",
            ]);

            $lockedMaintenance->update([
                'status' => 'Sudah Diperbaiki',
                'repaired_at' => now(),
            ]);

            ActivityLog::record(
                'pemeliharaan_completed',
                "{$lockedMaintenance->jumlah} unit barang \"{$barang->nama_barang}\" selesai diperbaiki dan dikembalikan ke gudang.",
                ['stok_akhir' => $oldStok],
                ['stok_akhir' => $barang->fresh()->stok_akhir],
            );
        });

        return redirect()->route('pemeliharaan.index')
            ->with('success', 'Barang selesai diperbaiki dan stok masuk gudang berhasil dicatat.');
    }

    public function destroy(Pemeliharaan $pemeliharaan)
    {
        $user = Auth::user();

        if (! $user->isAdminUtama() && (int) $pemeliharaan->barang?->division_id !== (int) $user->division_id) {
            abort(403);
        }

        if ($pemeliharaan->status !== 'Dalam Perbaikan') {
            return redirect()->route('pemeliharaan.index')
                ->with('error', 'Catatan pemeliharaan yang sudah selesai tidak dapat dihapus.');
        }

        $barangName = $pemeliharaan->barang?->nama_barang;
        $pemeliharaan->delete();

        ActivityLog::record(
            'pemeliharaan_deleted',
            "Penghapusan catatan pemeliharaan untuk barang \"{$barangName}\""
        );

        return redirect()->route('pemeliharaan.index')
            ->with('success', 'Log pemeliharaan berhasil dihapus.');
    }

    private function authorizeMaintenance(User $user, Pemeliharaan $pemeliharaan): void
    {
        $pemeliharaan->loadMissing('barang');

        if (! $user->isAdminUtama() && (int) $pemeliharaan->barang?->division_id !== (int) $user->division_id) {
            abort(403);
        }
    }
}
