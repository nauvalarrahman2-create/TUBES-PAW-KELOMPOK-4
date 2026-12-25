<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['code', 'name', 'category', 'min_stock'];

    public function stocks()
    {
        return $this->hasMany(ProductStock::class);
    }

    public function transactions()
    {
        return $this->hasMany(IncomingTransaction::class);
    }
}