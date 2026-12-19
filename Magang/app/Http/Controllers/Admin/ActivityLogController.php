<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Barang;
use App\Models\Division;
use App\Models\KategoriBarang;
use App\Models\LokasiGudang;
use App\Models\Role;
use App\Models\Satuan;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class ActivityLogController extends Controller
{
    public function index(Request $request): View
    {
        $query = ActivityLog::with('user')->latest();

        if ($request->from_date) {
            $query->whereDate('created_at', '>=', $request->from_date);
        }

        if ($request->to_date) {
            $query->whereDate('created_at', '<=', $request->to_date);
        }

        if ($request->division_name) {
            $query->where('division_name', 'like', '%'.$request->division_name.'%');
        }

        if ($request->role_name) {
            $query->where('role_name', 'like', '%'.$request->role_name.'%');
        }

        if ($request->user_name) {
            $query->where('user_name', 'like', '%'.$request->user_name.'%');
        }

        if ($request->action_type) {
            $query->where('action_type', $request->action_type);
        }

        if ($request->search) {
            $query->where('description', 'like', '%'.$request->search.'%');
        }

        $logs = $query->paginate(25)->withQueryString();
        $referenceMaps = $this->loadReferenceMaps($logs);
        $roleNames = $this->loadRoleNames($logs);
        $logs->getCollection()->transform(function (ActivityLog $log) use ($referenceMaps, $roleNames) {
            $log->setAttribute('display_changes', $this->formatChanges($log, $referenceMaps, $roleNames));

            return $log;
        });

        $actionTypes = ActivityLog::distinct()->pluck('action_type')->sort()->values();

        return view('admin.activity-logs.index', compact('logs', 'actionTypes'));
    }

    /**
     * @param  array<string, array<int|string, mixed>>  $referenceMaps
     * @param  array<string, string>  $roleNames
     * @return array<int, array{label: string, before: string, after: string}>
     */
    private function formatChanges(ActivityLog $log, array $referenceMaps, array $roleNames): array
    {
        $oldData = $log->old_data ?? [];
        $newData = $log->new_data ?? [];
        $fields = array_diff(
            array_unique(array_merge(array_keys($oldData), array_keys($newData))),
            ['created_at', 'updated_at', 'deleted_at'],
        );
        $nameLabel = match (true) {
            str_starts_with($log->action_type, 'division_') => 'Nama Divisi',
            str_starts_with($log->action_type, 'role_') => 'Nama Role',
            default => 'Nama Pengguna',
        };
        $labels = [
            'name' => $nameLabel,
            'email' => 'Email',
            'phone' => 'Nomor Telepon',
            'address' => 'Alamat',
            'nip' => 'NIP',
            'division_id' => 'Divisi',
            'from_division_id' => 'Divisi Asal',
            'to_division_id' => 'Divisi Tujuan',
            'from_division_name' => 'Nama Divisi Asal',
            'to_division_name' => 'Nama Divisi Tujuan',
            'division_name' => 'Divisi',
            'role_id' => 'Role',
            'status' => 'Status Akun',
            'is_active' => 'Status Divisi',
            'code' => 'Kode Divisi',
            'kategori_id' => 'Kategori',
            'satuan_id' => 'Satuan',
            'lokasi_gudang_id' => 'Lokasi Gudang',
            'barang_id' => 'Barang',
            'target_barang_id' => 'Barang Tujuan',
            'supplier_id' => 'Supplier',
            'user_id' => 'Pengguna',
            'approved_by' => 'Disetujui Oleh',
            'rejected_by' => 'Ditolak Oleh',
            'requester_id' => 'Pemohon',
            'responder_id' => 'Pemroses',
            'petugas_id' => 'Petugas',
        ];
        $changes = [];

        foreach ($fields as $field) {
            $hasOldValue = array_key_exists($field, $oldData);
            $hasNewValue = array_key_exists($field, $newData);

            if ($hasOldValue && $hasNewValue && $oldData[$field] == $newData[$field]) {
                continue;
            }

            $changes[] = [
                'label' => $labels[$field] ?? str($field)->headline()->toString(),
                'before' => $hasOldValue ? $this->formatValue($field, $oldData[$field], $referenceMaps, $roleNames) : 'Belum ada',
                'after' => $hasNewValue ? $this->formatValue($field, $newData[$field], $referenceMaps, $roleNames) : 'Dihapus',
            ];
        }

        return $changes;
    }

    /**
     * @param  array<string, array<int|string, mixed>>  $referenceMaps
     * @param  array<string, string>  $roleNames
     */
    private function formatValue(string $field, mixed $value, array $referenceMaps, array $roleNames): string
    {
        if ($value === null || $value === '') {
            return 'Kosong';
        }

        if (is_bool($value)) {
            return $value ? 'Ya' : 'Tidak';
        }

        if (is_string($value) && $this->isDateField($field) && strtotime($value) !== false) {
            $date = Carbon::parse($value)->setTimezone('Asia/Makassar')->locale('id');

            if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) {
                return $date->translatedFormat('d F Y').' (jam tidak dicatat)';
            }

            return $date->translatedFormat('d F Y, H:i:s').' WITA';
        }

        if ($field === 'role' && isset($roleNames[(string) $value])) {
            return $roleNames[(string) $value];
        }

        if (isset($referenceMaps[$field]) && is_numeric($value)) {
            return $referenceMaps[$field][(int) $value] ?? 'Data tidak ditemukan (ID: '.$value.')';
        }

        if (is_array($value)) {
            return json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?: 'Data tidak dapat ditampilkan';
        }

        return (string) $value;
    }

    private function isDateField(string $field): bool
    {
        return $field === 'date'
            || $field === 'tanggal'
            || str_starts_with($field, 'tanggal_')
            || str_ends_with($field, '_at')
            || str_ends_with($field, '_date');
    }

    /**
     * @return array<string, array<int|string, mixed>>
     */
    private function loadReferenceMaps(LengthAwarePaginator $logs): array
    {
        $divisionIds = $this->collectIds($logs, ['division_id', 'from_division_id', 'to_division_id']);
        $roleIds = $this->collectIds($logs, ['role_id']);
        $categoryIds = $this->collectIds($logs, ['kategori_id']);
        $unitIds = $this->collectIds($logs, ['satuan_id']);
        $locationIds = $this->collectIds($logs, ['lokasi_gudang_id']);
        $barangIds = $this->collectIds($logs, ['barang_id', 'target_barang_id']);
        $supplierIds = $this->collectIds($logs, ['supplier_id']);
        $userIds = $this->collectIds($logs, ['user_id', 'approved_by', 'rejected_by', 'requester_id', 'responder_id', 'petugas_id']);

        $divisionNames = $divisionIds ? Division::whereIn('id', $divisionIds)->pluck('name', 'id')->all() : [];
        $roleLabels = $roleIds ? Role::whereIn('id', $roleIds)->pluck('name', 'id')->all() : [];
        $categoryNames = $categoryIds ? KategoriBarang::whereIn('id', $categoryIds)->pluck('nama_kategori', 'id')->all() : [];
        $unitNames = $unitIds ? Satuan::whereIn('id', $unitIds)->pluck('nama_satuan', 'id')->all() : [];
        $locationNames = $locationIds
            ? LokasiGudang::whereIn('id', $locationIds)->get(['id', 'nama_gudang', 'nama_rak'])
                ->mapWithKeys(fn (LokasiGudang $location) => [$location->id => collect([$location->nama_gudang, $location->nama_rak])->filter()->implode(' - ')])
                ->all()
            : [];
        $barangNames = $barangIds
            ? Barang::whereIn('id', $barangIds)->get(['id', 'kode_barang', 'nama_barang'])
                ->mapWithKeys(fn (Barang $barang) => [$barang->id => $barang->kode_barang.' - '.$barang->nama_barang])
                ->all()
            : [];
        $supplierNames = $supplierIds ? Supplier::whereIn('id', $supplierIds)->pluck('nama_supplier', 'id')->all() : [];
        $userNames = $userIds ? User::whereIn('id', $userIds)->pluck('name', 'id')->all() : [];

        return [
            'division_id' => $divisionNames,
            'from_division_id' => $divisionNames,
            'to_division_id' => $divisionNames,
            'role_id' => $roleLabels,
            'kategori_id' => $categoryNames,
            'satuan_id' => $unitNames,
            'lokasi_gudang_id' => $locationNames,
            'barang_id' => $barangNames,
            'target_barang_id' => $barangNames,
            'supplier_id' => $supplierNames,
            'user_id' => $userNames,
            'approved_by' => $userNames,
            'rejected_by' => $userNames,
            'requester_id' => $userNames,
            'responder_id' => $userNames,
            'petugas_id' => $userNames,
        ];
    }

    /**
     * @param  array<int, string>  $fields
     * @return array<int, int>
     */
    private function collectIds(LengthAwarePaginator $logs, array $fields): array
    {
        $ids = [];

        foreach ($logs->items() as $log) {
            foreach ([$log->old_data ?? [], $log->new_data ?? []] as $snapshot) {
                foreach ($fields as $field) {
                    $value = $snapshot[$field] ?? null;
                    if (is_numeric($value)) {
                        $ids[] = (int) $value;
                    }
                }
            }
        }

        return array_values(array_unique($ids));
    }

    /**
     * @return array<string, string>
     */
    private function loadRoleNames(LengthAwarePaginator $logs): array
    {
        $roleSlugs = [];
        foreach ($logs->items() as $log) {
            foreach ([$log->old_data ?? [], $log->new_data ?? []] as $snapshot) {
                if (isset($snapshot['role']) && is_string($snapshot['role'])) {
                    $roleSlugs[] = $snapshot['role'];
                }
            }
        }

        return $roleSlugs ? Role::whereIn('slug', array_unique($roleSlugs))->pluck('name', 'slug')->all() : [];
    }

    public function exportExcel(Request $request)
    {
        $query = ActivityLog::with('user')->latest();
        $this->applyFilters($query, $request);
        $logs = $query->get();

        // Simple CSV export
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="log-aktivitas-'.now()->format('Y-m-d-His').'.csv"',
        ];

        $callback = function () use ($logs) {
            $handle = fopen('php://output', 'w');
            // BOM for UTF-8
            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, ['Waktu (WITA)', 'Pengguna', 'Role', 'Divisi', 'Jenis Aksi', 'Deskripsi', 'IP Address']);
            foreach ($logs as $log) {
                $wita = $log->created_at ? $log->created_at->setTimezone('Asia/Makassar')->format('d/m/Y H:i:s') : '-';
                fputcsv($handle, [
                    $wita,
                    $log->user_name,
                    $log->role_name ?? '-',
                    $log->division_name ?? '-',
                    $log->action_type,
                    $log->description,
                    $log->ip_address ?? '-',
                ]);
            }
            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }

    private function applyFilters($query, Request $request): void
    {
        if ($request->from_date) {
            $query->whereDate('created_at', '>=', $request->from_date);
        }
        if ($request->to_date) {
            $query->whereDate('created_at', '<=', $request->to_date);
        }
        if ($request->division_name) {
            $query->where('division_name', 'like', '%'.$request->division_name.'%');
        }
        if ($request->role_name) {
            $query->where('role_name', 'like', '%'.$request->role_name.'%');
        }
        if ($request->user_name) {
            $query->where('user_name', 'like', '%'.$request->user_name.'%');
        }
        if ($request->action_type) {
            $query->where('action_type', $request->action_type);
        }
        if ($request->search) {
            $query->where('description', 'like', '%'.$request->search.'%');
        }
    }
}
