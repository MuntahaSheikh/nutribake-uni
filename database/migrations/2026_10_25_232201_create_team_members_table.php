<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('team_members', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('role'); // e.g. Group Leader | Frontend & Analyst
            $table->string('department')->default('Software Eng.'); // e.g. Software Eng., Nutrition Science
            $table->text('focus')->nullable(); // e.g. UI/UX layout, navigation...
            $table->string('institution')->default('University of Sindh, Jamshoro');
            $table->string('status')->default('Verified');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('team_members');
    }
};