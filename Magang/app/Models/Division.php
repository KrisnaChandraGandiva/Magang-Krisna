<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Division extends Model
{
    protected $fillable = [
        'name',
        'code',
        'description',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function users()
    {
        return $this->hasMany(User::class, 'division_id');
    }

    public function barangs()
    {
        return $this->hasMany(Barang::class, 'division_id');
    }

    public function incomingRequests()
    {
        return $this->hasMany(BarangRequest::class, 'to_division_id');
    }

    public function outgoingRequests()
    {
        return $this->hasMany(BarangRequest::class, 'from_division_id');
    }
}
