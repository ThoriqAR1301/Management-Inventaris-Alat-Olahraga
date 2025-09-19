<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'nama_barang',
        'status_barang',
        'jumlah_barang',
        'gambar_barang',
    ];

    public function pinjams()
    {
        return $this->hasMany(Pinjam::class);
    }
}
