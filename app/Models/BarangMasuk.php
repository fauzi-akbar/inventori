<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BarangMasuk extends Model
{
    use HasFactory;

    protected $fillable = ['produk_id', 'jumlah', 'harga_satuan', 'total_harga', 'keterangan', 'status', 'alamat', 'no_telp', 'user_id'];
    public function user()
    {
    return $this->belongsTo(User::class);
    }
    public function produk()
    {
        return $this->belongsTo(Produk::class);
    }
}
