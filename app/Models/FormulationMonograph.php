<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FormulationMonograph extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'category',
        'tagline',
        'batch_code',
        'serving_size',
        'status',
        'child_friendly',
        'summary',
        'calories',
        'total_fiber',
        'rs2_starch',
        'protein',
        'est_gi',
        'carbs',
        'sugars',
        'fat',
        'sat_fat',
        'sodium',
        'target_taste',
        'target_texture',
        'target_aroma',
        'target_appearance',
        'main_ingredient',
        'ingredients_list',
        'allergens_list',
        'gbf_percent',
        'inulin_percent',
        'baking_temp',
    ];

    protected $casts = [
        'child_friendly' => 'boolean',
        'total_fiber' => 'float',
        'rs2_starch' => 'float',
        'protein' => 'float',
        'carbs' => 'float',
        'sugars' => 'float',
        'fat' => 'float',
        'sat_fat' => 'float',
    ];
}
