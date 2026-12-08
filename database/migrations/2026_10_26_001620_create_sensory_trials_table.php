<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sensory_trials', function (Blueprint $table) {
            $table->id();
            $table->string('formulation_name'); // e.g. Golden Sesame Prebiotic Cupcakes
            $table->string('batch_number');     // e.g. NB-2026-CUP-01
            $table->string('panelist_name');    // e.g. Lydia Shaloom
            $table->string('panelist_role');    // Trained Descriptive, Student Researcher, Faculty Supervisor
            $table->date('evaluation_date')->default(now());

            // Scores (0-100)
            $table->integer('taste_score')->default(90);
            $table->integer('texture_score')->default(90);
            $table->integer('aroma_score')->default(90);
            $table->integer('appearance_score')->default(90);
            $table->decimal('overall_score', 5, 2)->default(90.00);

            // Hedonic Scale (1 - 9)
            $table->decimal('hedonic_rating', 3, 1)->default(8.5);

            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sensory_trials');
    }
};
