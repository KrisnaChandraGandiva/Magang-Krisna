<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pemeliharaan extends Model
{
    protected $fillable = [
        'barang_id',
        'tanggal',
        'deskripsi_kerusakan',
        'tindakan',
        'biaya',
        'jumlah',
        'status',
        'repaired_at',
        'petugas_id',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'repaired_at' => 'datetime',
        ];
    }

    public function barang()
    {
        return $this->belongsTo(Barang::class, 'barang_id');
    }

    public function petugas()
    {
        return $this->belongsTo(User::class, 'petugas_id');
    }
}
