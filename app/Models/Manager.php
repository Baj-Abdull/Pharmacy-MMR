<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class Manager extends Model
{
   
    public function employees(){
        $this->hasMany(Employee::class);
    }
    public function site(){
        $this->belongsTo(Site::class);
    }
    use SoftDeletes;
}
