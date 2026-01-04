<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class Produk extends Model
{
    use HasFactory;
    protected $fillable = [
        'id',
        'kategori_id',
        'user_id',
        'status',
        'nama_produk',
        'detail',
        'harga',
        'total_barang_masuk',
        'stok',
        'berat',
        'foto',
        'harga_jual'
        
    ];
    public $timestamps = true; 
    protected $table = "produk"; 
    protected $guarded = ['id']; 
    public function kategori() 
    { 
        return $this->belongsTo(Kategori::class, 'kategori_id', 'id'); 
    } 
    public function user() 
    { 
        return $this->belongsTo(User::class); 
    }
    
    public function fotoProduk() 
    { 
        return $this->hasMany(FotoProduk::class, 'produk_id', 'id'); 
    }

    public function gambar() 
    { 
        return $this->hasMany(FotoProduk::class, 'produk_id', 'id'); 
    }
    
    public function produk()
    {
        return $this->belongsTo(Produk::class, 'produk_id', 'id');
    }
    public function keluarBarangs()
    {
        return $this->hasMany(KeluarBarang::class, 'produk_id');
    }
    
}
