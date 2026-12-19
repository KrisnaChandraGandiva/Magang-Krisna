<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LokasiGudang extends Model
{
    protected $fillable = ['nama_gudang', 'nama_rak', 'keterangan'];

    public function barangs()
    {
        return $this->hasMany(Barang::class, 'lokasi_gudang_id');
    }
}
