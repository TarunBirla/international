<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('products')) {
            Schema::table('products', function (Blueprint $table) {
                if (!Schema::hasColumn('products', 'delivery_charge')) {
                    $table->decimal('delivery_charge', 12, 2)->default(0.00)->after('b2b_min_qty');
                }
                if (!Schema::hasColumn('products', 'delivery_charge_mode')) {
                    $table->string('delivery_charge_mode', 30)->default('standard')->after('delivery_charge');
                }
                if (!Schema::hasColumn('products', 'free_delivery_min_qty')) {
                    $table->integer('free_delivery_min_qty')->nullable()->after('delivery_charge_mode');
                }
            });
        }

        if (Schema::hasTable('order_items')) {
            Schema::table('order_items', function (Blueprint $table) {
                if (!Schema::hasColumn('order_items', 'product_delivery_charge')) {
                    $table->decimal('product_delivery_charge', 12, 2)->default(0.00)->after('supplier_shipping_share');
                }
                if (!Schema::hasColumn('order_items', 'buyer_delivery_charge')) {
                    $table->decimal('buyer_delivery_charge', 12, 2)->default(0.00)->after('product_delivery_charge');
                }
                if (!Schema::hasColumn('order_items', 'supplier_delivery_charge')) {
                    $table->decimal('supplier_delivery_charge', 12, 2)->default(0.00)->after('buyer_delivery_charge');
                }
                if (!Schema::hasColumn('order_items', 'delivery_payer')) {
                    $table->string('delivery_payer', 20)->default('none')->after('supplier_delivery_charge');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('order_items')) {
            Schema::table('order_items', function (Blueprint $table) {
                foreach (['delivery_payer', 'supplier_delivery_charge', 'buyer_delivery_charge', 'product_delivery_charge'] as $col) {
                    if (Schema::hasColumn('order_items', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }

        if (Schema::hasTable('products')) {
            Schema::table('products', function (Blueprint $table) {
                foreach (['free_delivery_min_qty', 'delivery_charge_mode', 'delivery_charge'] as $col) {
                    if (Schema::hasColumn('products', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }
    }
};
