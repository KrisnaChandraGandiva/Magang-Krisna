<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'is_global',
        'description',
    ];

    protected $casts = [
        'is_global' => 'boolean',
    ];

    public function users()
    {
        return $this->hasMany(User::class, 'role_id');
    }

    public function permissions()
    {
        return $this->belongsToMany(Permission::class, 'permission_role');
    }

    public function hasPermission(string $permissionSlug): bool
    {
        if ($this->is_global) {
            return true;
        }

        return $this->permissions()->where('slug', $permissionSlug)->exists();
    }
}
