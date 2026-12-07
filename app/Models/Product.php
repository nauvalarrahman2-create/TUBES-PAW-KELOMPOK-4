<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['kode', 'nama', 'kategori', 'min_stock'];
    public function stocks() { return $this->hasMany(StokProduk::class); }
    public function transactions() { return $this->hasMany(TransaksiBarangMasuk::class); }
}