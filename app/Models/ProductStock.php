<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class ProductStock extends Model
{
    protected $fillable = ['id_produk', 'id_toko', 'stok'];
    public function product() { return $this->belongsTo(Product::class); }
    public function store() { return $this->belongsTo(Store::class); }
}