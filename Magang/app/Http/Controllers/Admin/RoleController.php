<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Permission;
use App\Models\Role;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RoleController extends Controller
{
    public function index(): View
    {
        $roles = Role::withCount('users')->with('permissions')->get();
        $permissions = Permission::orderBy('module')->orderBy('name')->get()->groupBy('module');

        return view('admin.roles.index', compact('roles', 'permissions'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:50|unique:roles,slug|regex:/^[a-z0-9_]+$/',
            'is_global' => 'boolean',
            'description' => 'nullable|string|max:1000',
            'permissions' => 'nullable|array',
            'permissions.*' => 'exists:permissions,id',
        ]);

        $role = Role::create([
            'name' => $request->name,
            'slug' => $request->slug,
            'is_global' => $request->boolean('is_global'),
            'description' => $request->description,
        ]);

        if ($request->permissions) {
            $role->permissions()->sync($request->permissions);
        }

        ActivityLog::record('role_created', "Role baru \"{$role->name}\" berhasil dibuat", null, $role->toArray());

        return redirect()->route('admin.roles.index')
            ->with('success', "Role \"{$role->name}\" berhasil ditambahkan.");
    }

    public function update(Request $request, Role $role): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:50|unique:roles,slug,'.$role->id.'|regex:/^[a-z0-9_]+$/',
            'is_global' => 'boolean',
            'description' => 'nullable|string|max:1000',
            'permissions' => 'nullable|array',
            'permissions.*' => 'exists:permissions,id',
        ]);

        $old = $role->toArray();
        $role->update([
            'name' => $request->name,
            'slug' => $request->slug,
            'is_global' => $request->boolean('is_global'),
            'description' => $request->description,
        ]);

        $role->permissions()->sync($request->permissions ?? []);
        ActivityLog::record('role_updated', "Role \"{$role->name}\" diperbarui", $old, $role->fresh()->toArray());

        return redirect()->route('admin.roles.index')
            ->with('success', "Role \"{$role->name}\" berhasil diperbarui.");
    }

    public function destroy(Role $role): RedirectResponse
    {
        if ($role->users()->count() > 0) {
            return back()->with('error', "Role \"{$role->name}\" masih digunakan oleh {$role->users()->count()} pengguna. Ubah role pengguna terlebih dahulu.");
        }

        $name = $role->name;
        $old = $role->toArray();
        $role->permissions()->detach();
        $role->delete();
        ActivityLog::record('role_deleted', "Role \"{$name}\" dihapus dari sistem", $old, null);

        return redirect()->route('admin.roles.index')
            ->with('success', "Role \"{$name}\" berhasil dihapus.");
    }
}
