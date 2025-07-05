<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KeluarBarang extends Model
{
    use HasFactory;

    protected $table = "keluar_barangs";
    protected $fillable = ['nomor_resi', 'produk_id', 'jumlah', 'keterangan', 'status', 'user_id', 'alamat', 'no_telp', 'harga_jual', 'total_harga', 'created_at', 'updated_at',];
    public $timestamps = true; 
     
    protected $guarded = ['id'];

    public function produk()
    {
        return $this->belongsTo(Produk::class, 'produk_id');
    }
    public function user() 
    {

        return $this->belongsTo(User::class);
    }
}
