<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            if (!Schema::hasColumn('orders', 'order_type')) {
                $table->string('order_type', 30)->default('checkout')->after('order_number');
            }
            if (!Schema::hasColumn('orders', 'fulfillment_type')) {
                $table->string('fulfillment_type', 30)->default('pickup')->after('order_type');
            }
            if (!Schema::hasColumn('orders', 'recipient_name')) {
                $table->string('recipient_name')->nullable()->after('fulfillment_type');
            }
            if (!Schema::hasColumn('orders', 'recipient_email')) {
                $table->string('recipient_email')->nullable()->after('recipient_name');
            }
            if (!Schema::hasColumn('orders', 'recipient_phone')) {
                $table->string('recipient_phone', 30)->nullable()->after('recipient_email');
            }
            if (!Schema::hasColumn('orders', 'pickup_location')) {
                $table->string('pickup_location')->nullable()->after('recipient_phone');
            }
            if (!Schema::hasColumn('orders', 'pickup_slot')) {
                $table->string('pickup_slot', 100)->nullable()->after('pickup_location');
            }
            if (!Schema::hasColumn('orders', 'shipping_address')) {
                $table->string('shipping_address', 500)->nullable()->after('pickup_slot');
            }
            if (!Schema::hasColumn('orders', 'city')) {
                $table->string('city', 100)->nullable()->after('shipping_address');
            }
            if (!Schema::hasColumn('orders', 'payment_method')) {
                $table->string('payment_method', 50)->nullable()->after('city');
            }
            if (!Schema::hasColumn('orders', 'payment_status')) {
                $table->string('payment_status', 50)->default('pending')->after('payment_method');
            }
            if (!Schema::hasColumn('orders', 'subtotal')) {
                $table->decimal('subtotal', 10, 2)->nullable()->after('payment_status');
            }
            if (!Schema::hasColumn('orders', 'pickup_fee')) {
                $table->decimal('pickup_fee', 10, 2)->default(0)->after('subtotal');
            }
            if (!Schema::hasColumn('orders', 'total_amount')) {
                $table->decimal('total_amount', 10, 2)->nullable()->after('pickup_fee');
            }
            if (!Schema::hasColumn('orders', 'items')) {
                $table->json('items')->nullable()->after('total_amount');
            }
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $columns = [
                'order_type',
                'fulfillment_type',
                'recipient_name',
                'recipient_email',
                'recipient_phone',
                'pickup_location',
                'pickup_slot',
                'shipping_address',
                'city',
                'payment_method',
                'payment_status',
                'subtotal',
                'pickup_fee',
                'total_amount',
                'items',
            ];

            foreach ($columns as $col) {
                if (Schema::hasColumn('orders', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};