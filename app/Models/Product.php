<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class Product extends Model
{
    public function product_sites(){
        $this->hasMany(Product_site::class);
    }

    public function item_products(){
        $this->hasMany(Item_product::class);
    }

    public function company(){
        $this->belongsTo(Company::class);
    }

    use SoftDeletes;
}
