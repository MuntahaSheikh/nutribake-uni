<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('website_contents', function (Blueprint $table) {
            $table->id();

            // Hero Storytelling
            $table->string('badge_text')->default('NutriBake Botanical Bakery');
            $table->string('cta_button_text')->default('Taste the Bakes');
            $table->string('headline_primary')->default('Better Nutrition.');
            $table->string('headline_highlight')->default('Baked with Love.');
            $table->text('description')->nullable();

            // Sensory Promise Highlight Card 1
            $table->string('card1_icon')->default('🍯');
            $table->string('card1_title')->default('Naturally Sweetened');
            $table->text('card1_desc')->nullable();

            // Sensory Promise Highlight Card 2
            $table->string('card2_icon')->default('🌾');
            $table->string('card2_title')->default('7.2g Prebiotic RS2');
            $table->text('card2_desc')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('website_contents');
    }
};
