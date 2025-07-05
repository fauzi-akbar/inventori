<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PengajuanBarangMasuk extends Model
{
    use HasFactory;

    protected $table = 'pengajuan_barang_masuk';

    protected $fillable = [
        'produk_id', 'user_id', 'jumlah', 'harga_satuan',
        'total_harga', 'alamat', 'no_telp', 'keterangan',
        'tanggal_masuk', 'status', 'kode_transaksi',
    ];

    public function produk()
    {
        return $this->belongsTo(Produk::class, 'produk_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
