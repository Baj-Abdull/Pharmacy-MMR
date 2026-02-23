<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Order_item_product extends Model
{
    public function item_product(){
        $this->belongsTo(Item_product::class);
    }

    public function order(){
        $this->belongsTo(Order::class);
    }

    use SoftDeletes;
}
