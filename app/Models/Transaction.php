<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = [
        'product_id',
        'jumlah',
        'harga_satuan',
        'total_harga',
        'tanggal_transaksi',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}