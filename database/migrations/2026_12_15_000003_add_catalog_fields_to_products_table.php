<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            if (!Schema::hasColumn('products', 'sku')) {
                $table->string('sku', 64)->nullable()->unique();
            }
            if (!Schema::hasColumn('products', 'barcode')) {
                $table->string('barcode', 64)->nullable()->unique();
            }
            if (!Schema::hasColumn('products', 'slug')) {
                $table->string('slug', 255)->nullable()->unique();
            }
            if (!Schema::hasColumn('products', 'discount_price')) {
                $table->decimal('discount_price', 10, 2)->nullable();
            }
            if (!Schema::hasColumn('products', 'is_featured')) {
                $table->boolean('is_featured')->default(false)->index();
            }
            if (!Schema::hasColumn('products', 'is_new_arrival')) {
                $table->boolean('is_new_arrival')->default(false)->index();
            }
            if (!Schema::hasColumn('products', 'view_count')) {
                $table->unsignedBigInteger('view_count')->default(0);
            }
            if (!Schema::hasColumn('products', 'sales_count')) {
                $table->unsignedBigInteger('sales_count')->default(0)->index();
            }
        });

        // Backfill SKU and slug for existing products
        $products = DB::table('products')->select('id', 'name', 'sku', 'slug')->get();
        foreach ($products as $product) {
            $updates = [];
            if (empty($product->sku)) {
                $updates['sku'] = 'TGN-' . str_pad((string) $product->id, 5, '0', STR_PAD_LEFT);
            }
            if (empty($product->slug)) {
                $baseSlug = Str::slug($product->name ?: 'product-' . $product->id);
                $slug = $baseSlug . '-' . $product->id;
                $updates['slug'] = $slug;
            }
            if (!empty($updates)) {
                DB::table('products')->where('id', $product->id)->update($updates);
            }
        }
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $columns = ['sku', 'barcode', 'slug', 'discount_price', 'is_featured', 'is_new_arrival', 'view_count', 'sales_count'];
            foreach ($columns as $column) {
                if (Schema::hasColumn('products', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
