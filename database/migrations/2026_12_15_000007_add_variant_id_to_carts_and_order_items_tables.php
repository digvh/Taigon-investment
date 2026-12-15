<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('carts')) {
            // Allow multiple variants of the same product in carts
            try {
                Schema::table('carts', function (Blueprint $table) {
                    $table->dropUnique('carts_user_id_product_id_unique');
                });
            } catch (\Throwable $e) {
                // Index may not exist in all environments
            }

            Schema::table('carts', function (Blueprint $table) {
                if (!Schema::hasColumn('carts', 'variant_id')) {
                    $table->foreignId('variant_id')->nullable()->constrained('product_variants')->nullOnDelete();
                }
            });
        }

        if (Schema::hasTable('order_items')) {
            Schema::table('order_items', function (Blueprint $table) {
                if (!Schema::hasColumn('order_items', 'variant_id')) {
                    $table->foreignId('variant_id')->nullable()->constrained('product_variants')->nullOnDelete();
                }
                if (!Schema::hasColumn('order_items', 'variant_name')) {
                    $table->string('variant_name', 150)->nullable();
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('order_items')) {
            Schema::table('order_items', function (Blueprint $table) {
                if (Schema::hasColumn('order_items', 'variant_id')) {
                    $table->dropConstrainedForeignId('variant_id');
                }
                if (Schema::hasColumn('order_items', 'variant_name')) {
                    $table->dropColumn('variant_name');
                }
            });
        }

        if (Schema::hasTable('carts') && Schema::hasColumn('carts', 'variant_id')) {
            Schema::table('carts', function (Blueprint $table) {
                $table->dropConstrainedForeignId('variant_id');
            });
        }
    }
};
