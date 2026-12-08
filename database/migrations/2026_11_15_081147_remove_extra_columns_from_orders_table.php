<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $extraColumns = [
                'age_range',
                'activity_level',
                'dietary_preferences',
                'nutrition_focus',
                'fiber_goal',
                'recommended_product',
                'order_type',
                'fulfillment_type',
                'shipping_address',
                'city',
                'payment_status',
                'subtotal',
                'pickup_fee',
            ];

            foreach ($extraColumns as $col) {
                if (Schema::hasColumn('orders', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }

    public function down(): void
    {
        //
    }
};