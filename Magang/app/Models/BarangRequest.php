<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BarangRequest extends Model
{
    protected $fillable = [
        'request_number',
        'from_division_id',
        'to_division_id',
        'from_division_name',
        'to_division_name',
        'barang_id',
        'target_barang_id',
        'quantity',
        'reason',
        'status',
        'requester_id',
        'responder_id',
        'rejection_reason',
        'responded_at',
        'received_at',
    ];

    protected $casts = [
        'responded_at' => 'datetime',
        'received_at' => 'datetime',
    ];

    public function fromDivision()
    {
        return $this->belongsTo(Division::class, 'from_division_id');
    }

    public function toDivision()
    {
        return $this->belongsTo(Division::class, 'to_division_id');
    }

    public function barang()
    {
        return $this->belongsTo(Barang::class, 'barang_id');
    }

    public function targetBarang()
    {
        return $this->belongsTo(Barang::class, 'target_barang_id');
    }

    public function requester()
    {
        return $this->belongsTo(User::class, 'requester_id');
    }

    public function responder()
    {
        return $this->belongsTo(User::class, 'responder_id');
    }
}
