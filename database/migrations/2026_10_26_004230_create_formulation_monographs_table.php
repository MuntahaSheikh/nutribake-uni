<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('formulation_monographs', function (Blueprint $table) {
            $table->id();
            // 1. Identity
            $table->string('name');
            $table->string('category')->default('nutriballs'); // cupcakes, cookies, nutriballs
            $table->string('tagline')->nullable();
            $table->string('batch_code')->unique();
            $table->string('serving_size')->default('2 balls (50g)');
            $table->string('status')->default('Approved'); // Approved, Formulation Testing, Sensory Trial
            $table->boolean('child_friendly')->default(true);
            $table->text('summary')->nullable();

            // 2. Chemical & Nutritional Assay
            $table->integer('calories')->default(175);
            $table->decimal('total_fiber', 5, 2)->default(11.9);
            $table->decimal('rs2_starch', 5, 2)->default(4.4);
            $table->decimal('protein', 5, 2)->default(5.2);
            $table->integer('est_gi')->default(48);
            $table->decimal('carbs', 5, 2)->default(26.0);
            $table->decimal('sugars', 5, 2)->default(8.0);
            $table->decimal('fat', 5, 2)->default(6.5);
            $table->decimal('sat_fat', 5, 2)->default(0.8);
            $table->integer('sodium')->default(45);

            // 3. Quality Targets
            $table->integer('target_taste')->default(95);
            $table->integer('target_texture')->default(96);
            $table->integer('target_aroma')->default(94);
            $table->integer('target_appearance')->default(95);

            // 4. Ingredients & Allergens
            $table->string('main_ingredient')->default('Green Banana Flour (Musa acuminata)');
            $table->text('ingredients_list')->nullable();
            $table->string('allergens_list')->nullable();

            // 5. Engine Parameters
            $table->integer('gbf_percent')->default(25);
            $table->decimal('inulin_percent', 4, 1)->default(4.0);
            $table->integer('baking_temp')->default(165);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('formulation_monographs');
    }
};
