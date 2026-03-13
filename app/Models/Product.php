<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'provider_id',
        'provider_code',
        'image',
        'code',
        'name',
        'brand',
        'description',
        'original_price',
        'profit',
        'price',
        'status',
        'is_active',
        'category',
        'type'
    ];
    //
}
