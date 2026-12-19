<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BarangTransfer extends Model
{
    protected $fillable = [
        'barang_id',
        'from_division_id',
        'to_division_id',
        'from_division_name',
        'to_division_name',
        'quantity',
        'user_id',
        'notes',
    ];

    public function barang()
    {
        return $this->belongsTo(Barang::class, 'barang_id');
    }

    public function fromDivision()
    {
        return $this->belongsTo(Division::class, 'from_division_id');
    }

    public function toDivision()
    {
        return $this->belongsTo(Division::class, 'to_division_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
