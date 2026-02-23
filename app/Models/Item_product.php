<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class Item_product extends Model
{
    public function order_item_products(){
        $this->hasMany(Order_item_product::class);
    }
    public function product(){
        $this->belongsTo(Product::class);
    }
    use SoftDeletes;
}
