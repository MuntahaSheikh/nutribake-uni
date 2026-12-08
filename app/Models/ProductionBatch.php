<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductionBatch extends Model
{
    use HasFactory;

    protected $fillable = [
        'batch_code',
        'product_name',
        'batch_multiplier',
        'planned_units',
        'actual_saleable_units',
        'total_input_weight_g',
        'wastage_weight_g',
        'wastage_percentage',
        'baking_temp',
        'baking_duration',
        'ingredient_cost',
        'packaging_cost',
        'labour_cost',
        'utilities_cost',
        'total_production_cost',
        'unit_cost',
        'qc_passed',
        'stock_log',
        'notes',
    ];

    protected $casts = [
        'qc_passed' => 'boolean',
        'stock_log' => 'array',
    ];
}