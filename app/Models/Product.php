<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    public $timestamps = false;
    protected $fillable = [
        'id',
        'category_id',
        'name',
        'description',
        'picture',
        'price',
        'stock'
    ];
}
