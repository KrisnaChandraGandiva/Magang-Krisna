<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    protected $fillable = [
        'division_id',
        'kode_barang',
        'nama_barang',
        'kategori_id',
        'satuan_id',
        'merek',
        'harga_beli',
        'stok_minimum',
        'stok_akhir',
        'kondisi',
        'status',
        'tanggal_expired',
        'lokasi_gudang_id',
        'foto',
        'deskripsi',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tanggal_expired' => 'date',
        ];
    }

    public function division()
    {
        return $this->belongsTo(Division::class, 'division_id');
    }

    public function kategori()
    {
        return $this->belongsTo(KategoriBarang::class, 'kategori_id');
    }

    public function satuan()
    {
        return $this->belongsTo(Satuan::class, 'satuan_id');
    }

    public function lokasiGudang()
    {
        return $this->belongsTo(LokasiGudang::class, 'lokasi_gudang_id');
    }

    public function stokMasuks()
    {
        return $this->hasMany(StokMasuk::class, 'barang_id');
    }

    public function stokKeluars()
    {
        return $this->hasMany(StokKeluar::class, 'barang_id');
    }

    public function pemeliharaans()
    {
        return $this->hasMany(Pemeliharaan::class, 'barang_id');
    }

    public function transfers()
    {
        return $this->hasMany(BarangTransfer::class, 'barang_id');
    }

    public function requests()
    {
        return $this->hasMany(BarangRequest::class, 'barang_id');
    }
}
