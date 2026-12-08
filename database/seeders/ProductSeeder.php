<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            // 1. Golden Crumb Cupcakes
            [
                'name'          => 'Golden Crumb Cupcakes',
                'category'      => 'cupcakes',
                'price'         => 50.00,
                'status'        => 'Approved',
                'tagline'       => 'Nutrient-dense baked items rich in fiber and essential nutrients.',
                'description'   => 'Baked to golden tender perfection in fluted liners using unripe green banana composite flour and garnished with toasted white sesame seeds. Formulated with green banana RS2 resistant starch and organic inulin to nourish gut microbiome microflora without post-meal blood sugar surges.',
                'calories'      => 175,
                'dietary_fiber' => 6.8,
                'rs2_starch'    => 4.6,
                'protein'       => 5.6,
                'sugars'        => 3.8,
                'serving_size'  => '1 Cupcake (65g)',
                'ingredients'   => 'Green Banana RS2 Flour, Toasted White Sesame Seeds, Organic Inulin, California Almonds, Cold-Pressed Vegetable Oils, Natural Spices',
                'allergens'     => 'Contains: Almonds, sesame seeds, and eggs.',
                'image'         => 'assets/images/nutribake_cupcakes_1789159074122-BxGXnKml.webp',
            ],

            // 2. Cocolina Cookies
            [
                'name'          => 'Cocolina Cookies',
                'category'      => 'cookies',
                'price'         => 35.00,
                'status'        => 'Approved',
                'tagline'       => 'Formulated with natural coconut, seeds, and low-glycemic sweeteners.',
                'description'   => 'Crispy golden edges give way to a chewy, satisfying center. Each cookie is crafted from natural coconut flakes, whole rolled oats, calcium-rich stoneground sesame tahini, and slow-fermenting prebiotic fiber for steady metabolic balance.',
                'calories'      => 140,
                'dietary_fiber' => 5.6,
                'rs2_starch'    => 3.8,
                'protein'       => 4.8,
                'sugars'        => 3.2,
                'serving_size'  => '2 Cookies (50g)',
                'ingredients'   => 'Natural Coconut Flakes, Whole Rolled Oats, Stoneground Sesame Tahini, Green Banana Starch, Chicory Root Inulin, Pure Almond Meal',
                'allergens'     => 'Contains: Sesame, almonds, and coconut.',
                'image'         => 'assets/images/nutribake_cookies_1789159094420-DReMtL44.jpg',
            ],

            // 3. Nutri Balls
            [
                'name'          => 'Nutri Balls',
                'category'      => 'nutriballs',
                'price'         => 10.00,
                'status'        => 'Approved',
                'tagline'       => 'Wholesome, naturally sweet energy bites made with dates, nuts, desi ghee & chocolate coating.',
                'description'   => 'Wholesome, naturally sweet energy bites made with dates, almonds, walnuts, mixed seeds and desi ghee, finished with a delicious coconut husk and chocolate coating. A convenient, satisfying snack with a rich nutty texture.',
                'calories'      => 145,
                'dietary_fiber' => 5.2,
                'rs2_starch'    => 3.2,
                'protein'       => 4.5,
                'sugars'        => 11.2,
                'serving_size'  => '1 Nutri Ball (50g)',
                'ingredients'   => 'Pure Sindh Dates (Aseel), California Almonds, Roasted Walnuts, Mixed Chia & Flax Seeds, Pure Desi Ghee, Raw Coconut Husk, Dark Cacao Coating',
                'allergens'     => 'Contains: Almonds, walnuts, and dairy (desi ghee). May contain traces of other tree nuts.',
                'image'         => 'assets/images/nutribake_nutriballs_1789159111855-CUMMIgFB.jpg',
            ]
        ];

        foreach ($products as $product) {
            Product::updateOrCreate(
                ['name' => $product['name']], // Duplicate hone se rokega
                $product
            );
        }
    }
}
