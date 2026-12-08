<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('production_batches', function (Blueprint $table) {
            $table->id();
            $table->string('batch_code')->unique();
            $table->string('product_name');
            $table->decimal('batch_multiplier', 8, 2)->default(1);
            $table->integer('planned_units')->default(0);
            $table->integer('actual_saleable_units')->default(0);
            $table->decimal('total_input_weight_g', 10, 2)->default(0);
            $table->decimal('wastage_weight_g', 10, 2)->default(0);
            $table->decimal('wastage_percentage', 6, 2)->default(0);
            $table->string('baking_temp')->nullable();
            $table->string('baking_duration')->nullable();
            $table->decimal('ingredient_cost', 10, 2)->default(0);
            $table->decimal('packaging_cost', 10, 2)->default(0);
            $table->decimal('labour_cost', 10, 2)->default(0);
            $table->decimal('utilities_cost', 10, 2)->default(0);
            $table->decimal('total_production_cost', 10, 2)->default(0);
            $table->decimal('unit_cost', 10, 2)->default(0);
            $table->boolean('qc_passed')->default(true);
            $table->json('stock_log')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('production_batches');
    }
};