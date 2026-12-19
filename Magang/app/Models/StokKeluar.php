<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StokKeluar extends Model
{
    protected $fillable = [
        'barang_id',
        'jumlah',
        'alasan_keluar',
        'lokasi_pemasangan',
        'tanggal_keluar',
        'petugas_id',
        'keterangan',
    ];

    public function barang()
    {
        return $this->belongsTo(Barang::class, 'barang_id');
    }

    public function petugas()
    {
        return $this->belongsTo(User::class, 'petugas_id');
    }
}
