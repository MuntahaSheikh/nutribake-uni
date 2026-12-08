<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('category'); // cupcakes, cookies, nutriballs
            $table->decimal('price', 8, 2);
            $table->string('tagline')->nullable();
            $table->text('description')->nullable();
            
            // Nutrition Stats
            $table->integer('calories')->default(0);
            $table->decimal('dietary_fiber', 5, 2)->default(0);
            $table->decimal('rs2_starch', 5, 2)->default(0);
            $table->decimal('protein', 5, 2)->nullable()->default(0);
            $table->decimal('sugars', 5, 2)->nullable()->default(0);
            $table->string('serving_size')->nullable(); // e.g. "1 Ball (50g)"

            // Ingredients & Allergens
            $table->text('ingredients')->nullable();
            $table->text('allergens')->nullable();

            // Image
            $table->string('image')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
