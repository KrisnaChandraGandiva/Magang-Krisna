<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Division;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $user = Auth::user();

        if ($user->isAdminUtama()) {
            $query = User::with('division', 'roleRelation');

            if ($request->division_id) {
                $query->where('division_id', $request->division_id);
            }

            if ($request->search) {
                $query->where(function ($q) use ($request) {
                    $q->where('name', 'like', '%'.$request->search.'%')
                        ->orWhere('email', 'like', '%'.$request->search.'%')
                        ->orWhere('nip', 'like', '%'.$request->search.'%');
                });
            }

            $users = $query->get();
            $groupedByDivision = collect();

            // Group: Admin Utama first
            $adminUsers = $users->filter(fn ($u) => $u->isAdminUtama());
            if ($adminUsers->count()) {
                $groupedByDivision->put('__admin__', ['label' => 'Admin Utama', 'users' => $adminUsers]);
            }

            // Then divide by division, sorted by role hierarchy
            $roleOrder = ['pimpinan' => 1, 'pengelola' => 2, 'petugas_gudang' => 3];
            $divisions = Division::orderBy('name')->get();
            foreach ($divisions as $div) {
                $divUsers = $users->filter(fn ($u) => $u->division_id === $div->id && ! $u->isAdminUtama())
                    ->sortBy(fn ($u) => $roleOrder[$u->roleRelation?->slug ?? $u->role] ?? 99);
                if ($divUsers->count()) {
                    $groupedByDivision->put($div->id, ['label' => $div->name, 'users' => $divUsers]);
                }
            }

            return view('admin.users.index', [
                'groupedByDivision' => $groupedByDivision,
                'divisions' => $divisions,
                'filters' => $request->only('search', 'division_id'),
                'isAdmin' => true,
            ]);
        }

        // Pengelola Divisi: manage only pimpinan and warehouse staff in their division.
        if (! $user->isPengelola()) {
            abort(403);
        }

        $query = User::with('division', 'roleRelation')
            ->where('division_id', $user->division_id)
            ->where(function ($query) {
                $query->whereIn('role', ['petugas_gudang', 'pimpinan'])
                    ->orWhereHas('roleRelation', fn ($roleQuery) => $roleQuery->whereIn('slug', ['petugas_gudang', 'pimpinan']));
            });

        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%'.$request->search.'%')
                    ->orWhere('email', 'like', '%'.$request->search.'%');
            });
        }

        $myUsers = $query->get();

        return view('admin.users.index', [
            'groupedByDivision' => collect([
                $user->division_id => ['label' => $user->division?->name ?? 'Divisi Saya', 'users' => $myUsers],
            ]),
            'divisions' => collect(),
            'filters' => $request->only('search'),
            'isAdmin' => false,
        ]);
    }

    public function create(): View
    {
        $currentUser = Auth::user();

        if ($currentUser->isAdminUtama()) {
            $roles = Role::all();
            $divisions = Division::where('is_active', true)->get();
        } else {
            // Pengelola can only create Petugas Gudang in their division
            $roles = Role::where('slug', 'petugas_gudang')->get();
            $divisions = Division::where('id', $currentUser->division_id)->get();
        }

        return view('admin.users.create', compact('roles', 'divisions'));
    }

    public function store(Request $request): RedirectResponse
    {
        $currentUser = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'nip' => 'nullable|string|max:50',
            'phone' => 'nullable|string|max:30',
            'password' => 'required|min:8|confirmed',
            'role' => ['required', function ($attribute, $value, $fail) {
                if (! Role::where('slug', $value)->exists() && ! in_array($value, ['admin', 'pengelola', 'pimpinan', 'petugas_gudang'], true)) {
                    $fail('The selected role is invalid.');
                }
            }],
            'division_id' => [
                'nullable',
                Rule::exists('divisions', 'id')->where('is_active', true),
            ],
        ]);

        $selectedRole = Role::where('slug', $request->role)->first();
        $roleSlug = $selectedRole ? $selectedRole->slug : $request->role;
        $isGlobal = $selectedRole ? $selectedRole->is_global : ($roleSlug === 'admin');

        // Pengelola cannot create pengelola/pimpinan/admin roles
        if (! $currentUser->isAdminUtama()) {
            if ($roleSlug !== 'petugas_gudang') {
                abort(403, 'Pengelola hanya dapat membuat akun Petugas Gudang.');
            }

            if ((int) $request->division_id !== (int) $currentUser->division_id) {
                abort(403, 'Pengelola hanya dapat membuat pengguna di divisinya sendiri.');
            }
        }

        $newUser = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'nip' => $request->nip,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
            'role' => $roleSlug,
            'role_id' => $selectedRole?->id,
            'division_id' => $isGlobal ? null : $request->division_id,
            'status' => 'approved',
            'approved_at' => now(),
            'approved_by' => $currentUser->id,
        ]);

        ActivityLog::record('user_created', "Pengguna baru {$newUser->name} ({$newUser->formatted_role}) berhasil dibuat", null, $newUser->toArray());

        return redirect()->route('admin.users.index')
            ->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function edit(User $user): View
    {
        $currentUser = Auth::user();

        if (! $currentUser->isAdminUtama()) {
            if ((int) $user->division_id !== (int) $currentUser->division_id || (! $user->isPimpinan() && ! $user->isPetugasGudang())) {
                abort(403);
            }
        }

        if (! $currentUser->isAdminUtama()) {
            $roles = collect();
            $divisions = Division::where('id', $currentUser->division_id)->get();
        } else {
            $roles = Role::all();
            $divisions = Division::orderBy('name')->get();
        }

        return view('admin.users.edit', compact('user', 'roles', 'divisions'));
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $currentUser = Auth::user();

        if (! $currentUser->isAdminUtama()) {
            if ((int) $user->division_id !== (int) $currentUser->division_id || (! $user->isPimpinan() && ! $user->isPetugasGudang())) {
                abort(403);
            }
        }

        $selectedRole = $currentUser->isAdminUtama()
            ? Role::where('slug', $request->input('role'))->first()
            : $user->roleRelation;
        $roleSlug = $currentUser->isAdminUtama()
            ? ($selectedRole ? $selectedRole->slug : $request->input('role'))
            : ($user->roleRelation?->slug ?? $user->role);
        $isGlobal = $selectedRole ? $selectedRole->is_global : ($roleSlug === 'admin');

        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,'.$user->id,
            'nip' => 'nullable|string|max:50',
            'phone' => 'nullable|string|max:30',
            'address' => 'nullable|string|max:1000',
            'profile_photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'password' => 'nullable|min:8|confirmed',
        ];

        if ($currentUser->isAdminUtama()) {
            $rules['role'] = ['required', function ($attribute, $value, $fail) {
                if (! Role::where('slug', $value)->exists() && ! in_array($value, ['admin', 'pengelola', 'pimpinan', 'petugas_gudang'], true)) {
                    $fail('The selected role is invalid.');
                }
            }];
            $rules['division_id'] = $isGlobal
                ? 'nullable|exists:divisions,id'
                : ['required', Rule::exists('divisions', 'id')->where('is_active', true)];
        }

        $request->validate($rules);

        $oldData = $user->toArray();
        $data = $request->only('name', 'email', 'nip', 'phone', 'address');

        if ($currentUser->isAdminUtama()) {
            $data['role'] = $roleSlug;
            $data['role_id'] = $selectedRole?->id;
            $data['division_id'] = $isGlobal ? null : $request->division_id;

        }

        if ($request->hasFile('profile_photo')) {
            if ($user->profile_photo) {
                Storage::disk('public')->delete($user->profile_photo);
            }

            $data['profile_photo'] = $request->file('profile_photo')->store('profile-photos', 'public');
        }

        if ($request->password) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);
        $nameChanged = $oldData['name'] !== $user->name;
        $description = $nameChanged
            ? "Nama pengguna {$oldData['name']} diubah menjadi {$user->name} ({$user->formatted_role})."
            : "Data pengguna {$user->name} ({$user->formatted_role}) diperbarui.";

        ActivityLog::record('user_updated', $description, $oldData, $user->fresh()->toArray());

        return redirect()->route('admin.users.index')
            ->with('success', 'Pengguna berhasil diperbarui.');
    }

    public function destroy(User $user): RedirectResponse
    {
        $currentUser = Auth::user();

        if ($user->id === $currentUser->id) {
            return redirect()->route('admin.users.index')
                ->with('error', 'Anda tidak bisa menghapus akun Anda sendiri.');
        }

        if (! $currentUser->isAdminUtama()) {
            abort(403);
        }

        $oldData = $user->toArray();
        $user->delete();
        ActivityLog::record('user_deleted', "Pengguna {$oldData['name']} dihapus dari sistem", $oldData, null);

        return redirect()->route('admin.users.index')
            ->with('success', 'Pengguna berhasil dihapus.');
    }

    public function toggleActive(User $user): RedirectResponse
    {
        $currentUser = Auth::user();

        if (! $currentUser->isAdminUtama() && (int) $user->division_id !== (int) $currentUser->division_id) {
            abort(403);
        }

        if ($user->status !== 'approved') {
            return back()->with('error', 'Hanya akun yang sudah disetujui yang dapat diaktifkan atau dinonaktifkan.');
        }

        $isActive = ! $user->is_active;
        if ($isActive && $user->division && ! $user->division->is_active) {
            return back()->with('error', 'Akun tidak dapat diaktifkan karena divisinya sedang nonaktif.');
        }

        $oldIsActive = $user->is_active;
        $user->update(['is_active' => $isActive]);
        ActivityLog::record(
            'user_status_changed',
            "Akun pengguna {$user->name} diubah menjadi ".($isActive ? 'aktif' : 'nonaktif'),
            ['is_active' => $oldIsActive],
            ['is_active' => $isActive],
        );

        return back()->with('success', 'Status pengguna berhasil diperbarui.');
    }
}
