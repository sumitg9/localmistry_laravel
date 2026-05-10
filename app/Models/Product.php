<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name',
        'category',
        'category_id',
        'description',
        'price',
        'rating',
        'badge',
        'badge_class',
        'action',
        'svg',
        'image',
        'active',
    ];

    protected $casts = [
        'active'      => 'boolean',
        'price'       => 'integer',
        'rating'      => 'integer',
        'category_id' => 'integer',
    ];
}
