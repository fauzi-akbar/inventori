<?php 
namespace App\Models; 
use Illuminate\Database\Eloquent\Factories\HasFactory; 
use Illuminate\Database\Eloquent\Model; 

class Kategori extends Model 
{ 
    public $timestamps = false; 
    protected $table = "kategori"; 
    protected $fillable = ['kategori_id', 'nama_kategori']; 
    protected $guarded = ['id']; 
    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'kategori_id', 'id');
    }
    public function barangs()
    {
    return $this->hasMany(Barang::class);
    }

} 
