<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Barang;
use App\Models\Division;
use App\Models\KategoriBarang;
use App\Models\LokasiGudang;
use App\Models\Satuan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class BarangController extends Controller
{
    public function index(Request $request): View
    {
        $user = Auth::user();
        $query = Barang::with('kategori', 'satuan', 'lokasiGudang', 'division');

        // Scope to division unless Admin Utama
        if (! $user->isAdminUtama()) {
            $query->where('division_id', $user->division_id);
        } else {
            if ($request->division_id) {
                $query->where('division_id', $request->division_id);
            }
        }

        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('nama_barang', 'like', '%'.$request->search.'%')
                    ->orWhere('kode_barang', 'like', '%'.$request->search.'%');
            });
        }

        if ($request->kategori_id) {
            $query->where('kategori_id', $request->kategori_id);
        }

        if ($request->kondisi) {
            $query->where('kondisi', $request->kondisi);
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        $barangs = $query->latest()->paginate(15)->withQueryString();
        $kategoris = KategoriBarang::all();
        $divisions = $user->isAdminUtama() ? Division::where('is_active', true)->get() : collect();

        return view('master.barang.index', compact('barangs', 'kategoris', 'divisions'));
    }

    public function create(): View
    {
        $user = Auth::user();

        if (! $user->hasPermission('barang.create')) {
            abort(403);
        }

        $kategoris = KategoriBarang::all();
        $satuans = Satuan::all();
        $lokasis = LokasiGudang::all();
        $kodeBarang = 'BRG-'.date('Y').'-'.str_pad(Barang::count() + 1, 4, '0', STR_PAD_LEFT);

        $divisions = $user->isAdminUtama()
            ? Division::where('is_active', true)->get()
            : Division::where('id', $user->division_id)->get();

        return view('master.barang.create', compact('kategoris', 'satuans', 'lokasis', 'kodeBarang', 'divisions'));
    }

    public function store(Request $request): RedirectResponse
    {
        $user = Auth::user();

        if (! $user->hasPermission('barang.create')) {
            abort(403);
        }

        $divisionId = $user->isAdminUtama() ? $request->division_id : $user->division_id;

        $request->validate([
            'kode_barang' => ['required', 'string', function ($attribute, $value, $fail) use ($divisionId) {
                $exists = \App\Models\Barang::where('kode_barang', $value)->where('division_id', $divisionId)->exists();
                if ($exists) { $fail('Kode barang sudah digunakan di divisi ini.'); }
            }],
            'nama_barang' => 'required|string|max:255',
            'kategori_id' => 'required|exists:kategori_barangs,id',
            'satuan_id' => 'required|exists:satuans,id',
            'merek' => 'nullable|string|max:100',
            'harga_beli' => 'required|numeric|min:0',
            'stok_minimum' => 'required|integer|min:0',
            'kondisi' => 'required|in:Baik,Rusak Ringan,Rusak Berat,Hilang',
            'status' => 'required|in:Di Gudang,Terpasang,Dalam Perbaikan,Dihapuskan',
            'tanggal_expired' => 'nullable|date',
            'lokasi_gudang_id' => 'nullable|exists:lokasi_gudangs,id',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'deskripsi' => 'nullable|string',
            'division_id' => 'nullable|exists:divisions,id',
        ]);

        // Division scope already determined above

        $data = $request->except('foto');
        $data['stok_akhir'] = 0;
        $data['division_id'] = $divisionId;

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('barang', 'public');
        }

        $barang = Barang::create($data);
        ActivityLog::record('barang_created', "Barang \"{$barang->nama_barang}\" ({$barang->kode_barang}) ditambahkan di Divisi ".Division::find($divisionId)?->name, null, $barang->toArray());

        return redirect()->route('master.barang.index')
            ->with('success', 'Data barang berhasil ditambahkan.');
    }

    public function show(Barang $barang): View
    {
        $user = Auth::user();
        $this->authorizeBarang($user, $barang);
        $barang->load('kategori', 'satuan', 'lokasiGudang', 'division', 'stokMasuks.supplier', 'stokMasuks.user', 'stokKeluars.petugas', 'pemeliharaans.petugas');

        return view('master.barang.show', compact('barang'));
    }

    public function edit(Barang $barang): View
    {
        $user = Auth::user();
        $this->authorizeBarang($user, $barang);

        if (! $user->hasPermission('barang.edit')) {
            abort(403);
        }

        $kategoris = KategoriBarang::all();
        $satuans = Satuan::all();
        $lokasis = LokasiGudang::all();
        $divisions = $user->isAdminUtama()
            ? Division::where('is_active', true)->get()
            : Division::where('id', $user->division_id)->get();

        return view('master.barang.edit', compact('barang', 'kategoris', 'satuans', 'lokasis', 'divisions'));
    }

    public function update(Request $request, Barang $barang): RedirectResponse
    {
        $user = Auth::user();
        $this->authorizeBarang($user, $barang);

        if (! $user->hasPermission('barang.edit')) {
            abort(403);
        }

        $targetDivisionId = $user->isAdminUtama() && $request->filled('division_id') ? $request->division_id : $barang->division_id;

        $request->validate([
            'kode_barang' => ['required', 'string', function ($attribute, $value, $fail) use ($barang, $targetDivisionId) {
                $exists = \App\Models\Barang::where('kode_barang', $value)->where('division_id', $targetDivisionId)->where('id', '!=', $barang->id)->exists();
                if ($exists) { $fail('Kode barang sudah digunakan di divisi ini.'); }
            }],
            'nama_barang' => 'required|string|max:255',
            'kategori_id' => 'required|exists:kategori_barangs,id',
            'satuan_id' => 'required|exists:satuans,id',
            'merek' => 'nullable|string|max:100',
            'harga_beli' => 'required|numeric|min:0',
            'stok_minimum' => 'required|integer|min:0',
            'kondisi' => 'required|in:Baik,Rusak Ringan,Rusak Berat,Hilang',
            'status' => 'required|in:Di Gudang,Terpasang,Dalam Perbaikan,Dihapuskan',
            'tanggal_expired' => 'nullable|date',
            'lokasi_gudang_id' => 'nullable|exists:lokasi_gudangs,id',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'deskripsi' => 'nullable|string',
            'division_id' => 'nullable|exists:divisions,id',
        ]);

        $old = $barang->toArray();
        $data = $request->except('foto');

        if ($user->isAdminUtama() && $request->filled('division_id')) {
            $data['division_id'] = $request->division_id;
        } else {
            unset($data['division_id']);
        }

        if ($request->hasFile('foto')) {
            if ($barang->foto) {
                Storage::disk('public')->delete($barang->foto);
            }
            $data['foto'] = $request->file('foto')->store('barang', 'public');
        }

        $barang->update($data);
        ActivityLog::record('barang_updated', "Barang \"{$barang->nama_barang}\" ({$barang->kode_barang}) diperbarui", $old, $barang->fresh()->toArray());

        return redirect()->route('master.barang.index')
            ->with('success', 'Data barang berhasil diperbarui.');
    }

    public function destroy(Barang $barang): RedirectResponse
    {
        $user = Auth::user();
        $this->authorizeBarang($user, $barang);

        if (! $user->hasPermission('barang.delete')) {
            abort(403);
        }

        $old = $barang->toArray();

        if ($barang->foto) {
            Storage::disk('public')->delete($barang->foto);
        }

        $nama = $barang->nama_barang;
        $barang->delete();
        ActivityLog::record('barang_deleted', "Barang \"{$nama}\" dihapus dari sistem", $old, null);

        return redirect()->route('master.barang.index')
            ->with('success', 'Data barang berhasil dihapus.');
    }

    private function authorizeBarang($user, Barang $barang): void
    {
        if ($user->isAdminUtama()) {
            return;
        }

        if ((int) $barang->division_id !== (int) $user->division_id) {
            abort(403, 'Anda tidak memiliki akses ke barang dari divisi lain.');
        }
    }
}
