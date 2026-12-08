<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'category',
        'price',
        'stock_quantity',
        'status',
        'tagline',
        'description',
        'calories',
        'dietary_fiber',
        'rs2_starch',
        'protein',
        'sugars',
        'serving_size',
        'ingredients',
        'allergens',
        'image',
    ];

    protected $casts = [
        'price'          => 'float',
        'stock_quantity' => 'integer',
    ];
}