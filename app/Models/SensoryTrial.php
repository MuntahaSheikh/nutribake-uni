<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SensoryTrial extends Model
{
    use HasFactory;

    protected $fillable = [
        'formulation_name',
        'batch_number',
        'panelist_name',
        'panelist_role',
        'evaluation_date',
        'taste_score',
        'texture_score',
        'aroma_score',
        'appearance_score',
        'overall_score',
        'hedonic_rating',
        'notes',
    ];

    protected $casts = [
        'evaluation_date' => 'date',
        'overall_score' => 'float',
        'hedonic_rating' => 'float',
    ];
}
