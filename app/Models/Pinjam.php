<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pinjam extends Model
{
    protected $fillable =[
        'product_id',
        'nama_peminjam',
        'waktu_pinjam',
        'waktu_kembali',
        'status',
    ];

    public function Product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }
}
