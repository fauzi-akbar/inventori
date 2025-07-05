<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BarangMasuk extends Model
{
    use HasFactory;

    protected $fillable = [
    'produk_id',
    'user_id',
    'alamat',
    'no_telp',
    'jumlah',
    'harga_satuan',
    'total_harga',
    'keterangan',
    'status',
    'kode_transaksi',
    ];
    public function user()
    {
    return $this->belongsTo(User::class);
    }
    public function produk()
    {
        return $this->belongsTo(Produk::class);
    }
}
