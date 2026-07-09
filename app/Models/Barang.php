<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Barang extends Model
{
    use HasFactory;

    protected $fillable = [
        'kategori_id',
        'kode_barang',
        'nama_barang',
        'stok',
        'satuan'
    ];

    /*
    |--------------------------------------------------------------------------
    | Relasi ke Kategori
    |--------------------------------------------------------------------------
    */
    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Relasi Barang Masuk
    |--------------------------------------------------------------------------
    */
    public function barangMasuks()
    {
        return $this->hasMany(BarangMasuk::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Relasi Barang Keluar
    |--------------------------------------------------------------------------
    */
    public function barangKeluars()
    {
        return $this->hasMany(BarangKeluar::class);
    }
}