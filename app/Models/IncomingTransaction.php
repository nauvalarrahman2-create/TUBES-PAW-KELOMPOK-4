<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class IncomingTransaction extends Model
{
    protected $fillable = [
    'transaction_code', 'product_id', 'store_id', 'vendor_id',
    'user_id', 'quantity', 'transaction_date', 'status', 'notes',
    ];
    public function product() { return $this->belongsTo(Product::class); }
    public function store() { return $this->belongsTo(Store::class); }
    public function vendor() { return $this->belongsTo(Vendor::class); }
    public function user() { return $this->belongsTo(User::class); }
}