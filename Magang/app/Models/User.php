<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $attributes = [
        'is_active' => true,
    ];

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'role_id',
        'division_id',
        'nip',
        'status',
        'is_active',
        'phone',
        'address',
        'profile_photo',
        'approved_at',
        'approved_by',
        'rejected_at',
        'rejected_by',
        'rejection_reason',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'approved_at' => 'datetime',
            'rejected_at' => 'datetime',
            'is_active' => 'boolean',
            'password' => 'hashed',
        ];
    }

    public function division()
    {
        return $this->belongsTo(Division::class, 'division_id');
    }

    public function roleRelation()
    {
        return $this->belongsTo(Role::class, 'role_id');
    }

    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function rejectedBy()
    {
        return $this->belongsTo(User::class, 'rejected_by');
    }

    public function isAdminUtama(): bool
    {
        if ($this->role === 'admin' || ($this->roleRelation && $this->roleRelation->is_global) || ($this->division_id === null && $this->role === 'admin')) {
            return true;
        }

        return false;
    }

    public function isPengelola(): bool
    {
        return $this->role === 'pengelola' || ($this->roleRelation && $this->roleRelation->slug === 'pengelola');
    }

    public function isPimpinan(): bool
    {
        return $this->role === 'pimpinan' || ($this->roleRelation && $this->roleRelation->slug === 'pimpinan');
    }

    public function isPetugasGudang(): bool
    {
        return $this->role === 'petugas_gudang' || ($this->roleRelation && $this->roleRelation->slug === 'petugas_gudang');
    }

    public function getFormattedRoleAttribute(): string
    {
        if ($this->isAdminUtama()) {
            return $this->roleRelation?->name ?? 'Admin Utama';
        }

        $baseRole = $this->roleRelation?->name ?? ucfirst(str_replace('_', ' ', $this->role));

        return $this->division
            ? "{$baseRole} Divisi {$this->division->name}"
            : "{$baseRole} Global";
    }

    public function hasPermission(string $permissionSlug): bool
    {
        if ($this->isAdminUtama()) {
            return true;
        }

        if ($this->roleRelation) {
            return $this->roleRelation->hasPermission($permissionSlug);
        }

        // Fallback checks based on legacy role string
        $defaultPermissions = [
            'admin' => true,
            'pengelola' => in_array($permissionSlug, ['barang.view', 'barang.create', 'barang.edit', 'barang.delete', 'stok.masuk', 'stok.keluar', 'pemeliharaan.manage', 'request.view', 'request.create', 'request.approve', 'user.view', 'user.manage', 'account_approval.manage', 'laporan.view']),
            'pimpinan' => in_array($permissionSlug, ['barang.view', 'request.view', 'laporan.view']),
            'petugas_gudang' => in_array($permissionSlug, ['barang.view', 'stok.masuk', 'stok.keluar', 'pemeliharaan.manage', 'laporan.view']),
        ];

        $role = $this->role ?: 'petugas_gudang';

        return $defaultPermissions[$role] ?? false;
    }
}
