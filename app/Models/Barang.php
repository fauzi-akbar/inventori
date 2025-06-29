<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    use HasFactory;

    // Tentukan nama tabel jika berbeda dari nama model
    protected $table = 'barangs'; // Pastikan nama tabel sesuai dengan yang ada di database

    // Tentukan kolom yang bisa diisi
    protected $fillable = ['nama_barang', 'harga', 'stok', 'deskripsi'];
    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'kategori_id', 'id');
    }
}


