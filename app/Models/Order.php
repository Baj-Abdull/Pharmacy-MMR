<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Order extends Model
{
    public function order_item_products(){
        $this->hasMany(Order_item_product::class);
    }

    public function invoice(){
        $this->hasOne(Invoice::class);
    }

    public function user(){
        $this->belongsTo(User::class);
    }
    use SoftDeletes;
}
