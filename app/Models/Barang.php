<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    use HasFactory;

    protected $table = 'barangs';

    // PRIMARY KEY default Laravel = id (JANGAN DIOVERRIDE)

    protected $fillable = [
        'KategoriID',
        'NamaBarang',
        'Harga',
        'Stok',
        'Foto',
        'Deskripsi',
    ];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'KategoriID', 'KategoriID');
    }

    // Barang Masuk
public function barangMasuk()
{
    return $this->hasMany(BarangMasuk::class, 'barang_id');
}

// Barang Keluar
public function barangKeluar()
{
    return $this->hasMany(BarangKeluar::class, 'barang_id');
}
}
