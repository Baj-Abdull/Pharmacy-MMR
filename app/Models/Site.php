<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Site extends Model
{
    public function manger(){
        $this->hasOne(Manager::class);
    }
    public function employees(){
        $this->hasMany(Employee::class);
    }
    use SoftDeletes;
}
