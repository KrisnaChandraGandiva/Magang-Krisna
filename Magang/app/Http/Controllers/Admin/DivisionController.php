<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\BarangRequest;
use App\Models\Division;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class DivisionController extends Controller
{
    public function index(Request $request): View
    {
        $divisions = Division::withCount('users', 'barangs')->latest()->get();

        return view('admin.divisions.index', compact('divisions'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:20|unique:divisions,code',
            'description' => 'nullable|string|max:1000',
        ]);

        $division = Division::create([
            'name' => $request->name,
            'code' => strtoupper($request->code),
            'description' => $request->description,
            'is_active' => true,
        ]);

        ActivityLog::record('division_created', "Divisi baru \"{$division->name}\" ({$division->code}) berhasil ditambahkan", null, $division->toArray());

        return redirect()->route('admin.divisions.index')
            ->with('success', "Divisi \"{$division->name}\" berhasil ditambahkan.");
    }

    public function update(Request $request, Division $division): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:20|unique:divisions,code,'.$division->id,
            'description' => 'nullable|string|max:1000',
            'is_active' => 'boolean',
        ]);

        $old = $division->toArray();
        $isActive = $request->boolean('is_active');

        if ((bool) $old['is_active'] && ! $isActive && $this->approvedRequestsCount($division) > 0) {
            return back()->with('error', "Divisi \"{$division->name}\" masih memiliki permintaan yang menunggu penerimaan barang. Selesaikan penerimaan sebelum menonaktifkan divisi.");
        }

        DB::transaction(function () use ($division, $request, $isActive, $old) {
            if ((bool) $old['is_active'] && ! $isActive) {
                $this->cancelPendingRequests($division);
            }

            $division->update([
                'name' => $request->name,
                'code' => strtoupper($request->code),
                'description' => $request->description,
                'is_active' => $isActive,
            ]);
        });

        $updatedDivision = $division->fresh();
        $newData = $updatedDivision->toArray();
        $statusDescription = (bool) $old['is_active'] !== $isActive
            ? ' Divisi diubah menjadi '.($isActive ? 'aktif' : 'nonaktif').'.'
            : '';

        ActivityLog::record(
            'division_updated',
            "Divisi \"{$updatedDivision->name}\" diperbarui.".$statusDescription,
            $old,
            $newData,
        );

        return redirect()->route('admin.divisions.index')
            ->with('success', "Divisi \"{$updatedDivision->name}\" berhasil diperbarui.");
    }

    public function destroy(Division $division): RedirectResponse
    {
        if ($this->approvedRequestsCount($division) > 0) {
            return back()->with('error', "Divisi \"{$division->name}\" masih memiliki permintaan yang menunggu penerimaan barang. Selesaikan penerimaan sebelum menghapus divisi.");
        }

        $name = $division->name;
        $users = $division->users()->get(['id', 'profile_photo']);
        $old = $division->toArray();
        $old['deleted_user_count'] = $users->count();

        DB::transaction(function () use ($division) {
            $this->cancelPendingRequests($division);
            $division->users()->delete();
            $division->delete();
        });

        $users->pluck('profile_photo')->filter()->each(fn (string $photo) => Storage::disk('public')->delete($photo));
        ActivityLog::record(
            'division_deleted',
            "Divisi \"{$name}\" dihapus dari sistem beserta {$users->count()} akun. Stok dan riwayat transaksi tetap disimpan.",
            $old,
            null,
        );

        return redirect()->route('admin.divisions.index')
            ->with('success', "Divisi \"{$name}\" dan {$users->count()} akun berhasil dihapus. Stok dan riwayat transaksi tetap disimpan.");
    }

    private function approvedRequestsCount(Division $division): int
    {
        return BarangRequest::query()
            ->where('status', 'Disetujui')
            ->where(function ($query) use ($division) {
                $query->where('from_division_id', $division->id)
                    ->orWhere('to_division_id', $division->id);
            })
            ->count();
    }

    private function cancelPendingRequests(Division $division): void
    {
        $pendingRequests = BarangRequest::query()
            ->where('status', 'Menunggu')
            ->where(function ($query) use ($division) {
                $query->where('from_division_id', $division->id)
                    ->orWhere('to_division_id', $division->id);
            })
            ->lockForUpdate()
            ->get();

        foreach ($pendingRequests as $pendingRequest) {
            $pendingRequest->update([
                'status' => 'Dibatalkan',
                'rejection_reason' => "Dibatalkan karena Divisi {$division->name} dinonaktifkan atau dihapus.",
                'responded_at' => now(),
            ]);
            ActivityLog::record(
                'request_cancelled',
                "Permintaan #{$pendingRequest->request_number} dibatalkan karena Divisi {$division->name} dinonaktifkan atau dihapus.",
                ['status' => 'Menunggu'],
                ['status' => 'Dibatalkan'],
            );
        }
    }
}
