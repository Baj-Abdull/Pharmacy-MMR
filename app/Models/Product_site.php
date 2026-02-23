<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product_site extends Model
{
    public function site(){
        $this->belongsTo(Site::class);
    }

    public function product(){
        $this->belongsTo(Product::class);
    }
}
