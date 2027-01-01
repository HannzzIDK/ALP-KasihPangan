<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FoodItem extends Model
{
    public $timestamps = false;

    protected $fillable =[
        'category_code',
        'name',
        'unit',
    ];
}
