<?php

// app/Models/LaporanSupplier.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LaporanSupplier extends Model
{
    use HasFactory;

    protected $table = "laporan_suppliers";

    protected $fillable = ['nama_supplier', 'barang', 'jumlah', 'harga_satuan', 'tanggal_pembelian'];

    public $timestamps = true; 
     
    protected $guarded = ['id'];


    // Relasi dengan Supplier
    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    // Relasi dengan Barang
    public function barang()
    {
        return $this->belongsTo(Barang::class);
    }
}


