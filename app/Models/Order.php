<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = ['order_date', 'product_id', 'quantity'];

    public function category()
    {
        return $this->hasOne(Product::class);
    }
}