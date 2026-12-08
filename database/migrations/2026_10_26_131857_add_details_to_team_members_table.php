<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('team_members', function (Blueprint $table) {
            $table->string('group_type')->default('software')->after('department'); // software, nutrition
            $table->string('roll_no')->nullable()->after('role');                  // e.g. 08/2K23/SWE
            $table->string('badge')->nullable()->after('roll_no');                 // e.g. Founder & CEO, IDH
            $table->text('tags')->nullable()->after('focus');                      // e.g. Education, Python, AI
        });
    }

    public function down(): void
    {
        Schema::table('team_members', function (Blueprint $table) {
            $table->dropColumn(['group_type', 'roll_no', 'badge', 'tags']);
        });
    }
};
