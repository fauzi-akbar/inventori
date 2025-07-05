<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PurchaseOrder extends Model
{
    protected $table = 'purchase_orders';

    protected $fillable = [
    'kode_po',
    'produk_id',
    'user_id',
    'jumlah',
    'harga_satuan',
    'total_harga',
    'status',
    'tanggal_kebutuhan',
    'catatan',

    ];

    public function produk()
    {
        return $this->belongsTo(Produk::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

