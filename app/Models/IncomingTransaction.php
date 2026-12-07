<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class IncomingTransaction extends Model
{
    protected $fillable = [
        'kode_transaksi', 'id_produk', 'id_toko', 'id_vendor',
        'id_user', 'jumlah', 'tanggal transaksi barang masuk', 'status', 'notes'
    ];
    public function product() { return $this->belongsTo(Product::class); }
    public function store() { return $this->belongsTo(Store::class); }
    public function vendor() { return $this->belongsTo(Vendor::class); }
    public function user() { return $this->belongsTo(User::class); }
}