<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    protected $table = 'suppliers';
    protected $primaryKey = 'SupplierID';

    protected $fillable = [
        'NamaSupplier',
        'Alamat',
        'Telepon',
        'Email'
    ];

    public function barangs()
    {
        return $this->hasMany(Barang::class, 'SupplierID');
    }
}