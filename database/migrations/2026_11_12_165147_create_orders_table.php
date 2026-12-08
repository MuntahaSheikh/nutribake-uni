<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            // Agar user login ho to uski ID, warna guest (nullable)
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            
            // Unique Batch / Order Tracking Number (e.g. NB-2026-TR-8823)
            $table->string('order_number')->unique();

            // Step 1: Profile Fields
            $table->string('age_range');          // 13–19, 20–35, 36–55, 55+
            $table->string('activity_level');     // light, moderate, athletic

            // Step 2: Dietary Preferences (Multi-select Checkboxes)
            $table->json('dietary_preferences')->nullable(); // ['vegetarian', 'gluten-aware', etc.]

            // Step 3: Nutrition Focus & Target
            $table->string('nutrition_focus');    // fiber, protein, lower-sugar, energy
            $table->decimal('fiber_goal', 4, 1);  // 3.0 to 7.0 g

            // Step 4: Algorithm Matched Recommendation
            $table->string('recommended_product'); // e.g. Golden Crumb Cupcakes
            
            // Supply Chain / Clinical Status (Admin Dashboard Connection)
            $table->string('status')->default('Pending Formulation'); // Pending Formulation, Lab Blended, Dispatched, Delivered
            $table->text('notes')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};