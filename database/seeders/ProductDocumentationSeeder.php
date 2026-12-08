<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductDocumentationSeeder extends Seeder
{
    public function run(): void
    {
        // Rename legacy "Golden Crumb Cupcakes" if present so no duplicate cupcake remains
        Product::where('name', 'Golden Crumb Cupcakes')->update(['name' => 'Banana Flour Cupcakes']);

        $products = [
            [
                'name'          => 'NutriBalls',
                'category'      => 'nutriballs',
                'price'         => 180,
                'status'        => 'Approved',
                'tagline'       => 'Natural snack / Energy bites with dates, almonds, walnuts, seeds & coconut',
                'description'   => 'No-bake lightly roasted energy bites crafted from seedless dates, almonds, walnuts, mixed seeds, and crushed coconut. Yield: 50 pieces (20 g each) per 1 kg batch.',
                'calories'      => 80,
                'dietary_fiber' => 1.8,
                'rs2_starch'    => 0.5,
                'protein'       => 1.7,
                'sugars'        => 7.0,
                'serving_size'  => '20 g (1 ball)',
                'ingredients'   => 'Dates (seedless 50%), Almonds (15%), Walnuts (15%), Mixed seeds (10%), Crushed coconut (10%)',
                'allergens'     => 'Tree nuts (almonds and walnuts); seeds depending on formulation',
                'image'         => '/assets/images/nutribake_nutriballs_1789159111855-CUMMIgFB.jpg',
            ],
            [
                'name'          => 'Cocolina Cookies',
                'category'      => 'cookies',
                'price'         => 150,
                'status'        => 'Approved',
                'tagline'       => 'Coconut-based semolina cookies baked crisp at 160–170°C',
                'description'   => 'Coconut and semolina-based cookie developed for a crisp, slightly crumbly texture and cardamom-coconut aroma. Pilot 100 g dough yields 5–6 cookies.',
                'calories'      => 73,
                'dietary_fiber' => 0.8,
                'rs2_starch'    => 0.2,
                'protein'       => 1.1,
                'sugars'        => 2.7,
                'serving_size'  => '15 g (1 cookie)',
                'ingredients'   => 'Semolina (25%), Desiccated Coconut (20%), All-Purpose Flour (18%), Sugar (15%), Butter (12%), Milk (8%), Baking Powder (1%), Cardamom (0.5%), Salt (0.5%)',
                'allergens'     => 'Wheat (gluten), Milk, Coconut',
                'image'         => '/assets/images/nutribake_cookies_1789159094420-DReMtL44.jpg',
            ],
            [
                'name'          => 'Banana Flour Cupcakes',
                'category'      => 'cupcakes',
                'price'         => 220,
                'status'        => 'Approved',
                'tagline'       => 'Vanilla cupcakes formulated with banana flour replacing all-purpose flour',
                'description'   => 'Soft, tender cupcakes baked at 180°C for 18–22 minutes using banana flour instead of wheat flour. ~12 cupcakes (40 g each) per 480 g batch.',
                'calories'      => 168,
                'dietary_fiber' => 0.8,
                'rs2_starch'    => 0.4,
                'protein'       => 1.8,
                'sugars'        => 11.2,
                'serving_size'  => '40 g (1 cupcake)',
                'ingredients'   => 'Banana flour (125 g), Butter (125 g), Sugar (125 g), Eggs (2 large), Baking powder (5 g), Vanilla essence (5 ml), Milk (30–60 ml), Salt (1/4 tsp)',
                'allergens'     => 'Milk, Eggs (wheat-free only if banana flour is certified gluten-free)',
                'image'         => '/assets/images/nutribake_cupcakes_1789159074122-BxGXnKml.webp',
            ],
        ];

        foreach ($products as $data) {
            Product::updateOrCreate(['name' => $data['name']], $data);
        }
    }
}