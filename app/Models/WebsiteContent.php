<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WebsiteContent extends Model
{
    use HasFactory;

    protected $fillable = [
        'badge_text',
        'cta_button_text',
        'headline_primary',
        'headline_highlight',
        'description',
        'card1_icon',
        'card1_title',
        'card1_desc',
        'card2_icon',
        'card2_title',
        'card2_desc',
    ];

    /**
     * Default row auto-fetch or create helper
     */
    public static function getMasterSettings()
    {
        return self::firstOrCreate(['id' => 1], [
            'badge_text'         => 'NutriBake Botanical Bakery',
            'cta_button_text'    => 'Taste the Bakes',
            'headline_primary'   => 'Better Nutrition.',
            'headline_highlight' => 'Baked with Love.',
            'description'        => 'Pure prebiotic bakes crafted with sweet green banana flour, wholesome California almonds, and natural dietary fiber. Wholesome bakery comfort made gentle on your digestion.',
            'card1_icon'         => '🍯',
            'card1_title'        => 'Naturally Sweetened',
            'card1_desc'         => 'Sweetened gently with unripe green banana and organic dates—zero refined cane sugars.',
            'card2_icon'         => '🌾',
            'card2_title'        => '7.2g Prebiotic RS2',
            'card2_desc'         => 'Type-2 resistant starch ferments deeply in the microbiome to foster sustained satiety.',
        ]);
    }
}
