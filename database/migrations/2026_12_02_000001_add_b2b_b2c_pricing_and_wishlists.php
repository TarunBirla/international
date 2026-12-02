<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            if (!Schema::hasColumn('products', 'b2b_price')) {
                $table->decimal('b2b_price', 12, 2)->nullable()->after('base_price');
            }
            if (!Schema::hasColumn('products', 'b2c_price')) {
                $table->decimal('b2c_price', 12, 2)->nullable()->after('b2b_price');
            }
            if (!Schema::hasColumn('products', 'b2b_min_qty')) {
                $table->integer('b2b_min_qty')->default(100)->after('b2c_price');
            }
        });

        // Backfill existing products with B2B (base_price) and B2C (+25% retail) prices
        DB::table('products')->whereNull('b2b_price')->update([
            'b2b_price' => DB::raw('base_price'),
        ]);
        DB::table('products')->whereNull('b2c_price')->update([
            'b2c_price' => DB::raw('ROUND(base_price * 1.25, 2)'),
        ]);
        DB::table('products')->whereNull('b2b_min_qty')->orWhere('b2b_min_qty', '<=', 0)->update([
            'b2b_min_qty' => 100,
        ]);

        if (!Schema::hasTable('wishlists')) {
            Schema::create('wishlists', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
                $table->foreignId('product_id')->constrained('products')->onDelete('cascade');
                $table->timestamps();
                $table->unique(['user_id', 'product_id']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('wishlists');

        Schema::table('products', function (Blueprint $table) {
            if (Schema::hasColumn('products', 'b2b_min_qty')) {
                $table->dropColumn('b2b_min_qty');
            }
            if (Schema::hasColumn('products', 'b2c_price')) {
                $table->dropColumn('b2c_price');
            }
            if (Schema::hasColumn('products', 'b2b_price')) {
                $table->dropColumn('b2b_price');
            }
        });
    }
};
