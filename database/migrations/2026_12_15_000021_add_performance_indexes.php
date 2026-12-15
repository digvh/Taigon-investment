<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            if (Schema::hasColumn('products', 'is_featured')) {
                $table->index(['status', 'is_featured'], 'idx_products_status_featured');
            }
            if (Schema::hasColumn('products', 'is_new_arrival')) {
                $table->index(['status', 'is_new_arrival'], 'idx_products_status_new');
            }
            if (Schema::hasColumn('products', 'sales_count')) {
                $table->index(['status', 'sales_count'], 'idx_products_status_sales');
            }
            $table->index('brand', 'idx_products_brand');
            $table->index('quantity', 'idx_products_quantity');
        });

        Schema::table('orders', function (Blueprint $table) {
            if (Schema::hasColumn('orders', 'payment_status')) {
                $table->index(['payment_status', 'created_at'], 'idx_orders_payment_created');
            }
            $table->index(['courier_id', 'order_status'], 'idx_orders_courier_status');
        });

        Schema::table('order_items', function (Blueprint $table) {
            $table->index(['order_id', 'product_id'], 'idx_order_items_order_product');
        });

        if (Schema::hasTable('quotations')) {
            Schema::table('quotations', function (Blueprint $table) {
                $table->index(['user_id', 'status'], 'idx_quotations_user_status');
                $table->index('created_at', 'idx_quotations_created_at');
            });
        }

        if (Schema::hasTable('payments')) {
            Schema::table('payments', function (Blueprint $table) {
                $table->index(['user_id', 'status'], 'idx_payments_user_status');
                $table->index(['order_id', 'status'], 'idx_payments_order_status');
            });
        }

        if (Schema::hasTable('service_requests')) {
            Schema::table('service_requests', function (Blueprint $table) {
                $table->index(['user_id', 'status'], 'idx_services_user_status');
                if (Schema::hasColumn('service_requests', 'service_category')) {
                    $table->index(['service_category', 'status'], 'idx_services_cat_status');
                }
            });
        }
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            foreach (['idx_products_status_featured', 'idx_products_status_new', 'idx_products_status_sales', 'idx_products_brand', 'idx_products_quantity'] as $idx) {
                $table->dropIndex($idx);
            }
        });

        Schema::table('orders', function (Blueprint $table) {
            foreach (['idx_orders_payment_created', 'idx_orders_courier_status'] as $idx) {
                $table->dropIndex($idx);
            }
        });

        Schema::table('order_items', function (Blueprint $table) {
            $table->dropIndex('idx_order_items_order_product');
        });

        if (Schema::hasTable('quotations')) {
            Schema::table('quotations', function (Blueprint $table) {
                $table->dropIndex('idx_quotations_user_status');
                $table->dropIndex('idx_quotations_created_at');
            });
        }

        if (Schema::hasTable('payments')) {
            Schema::table('payments', function (Blueprint $table) {
                $table->dropIndex('idx_payments_user_status');
                $table->dropIndex('idx_payments_order_status');
            });
        }

        if (Schema::hasTable('service_requests')) {
            Schema::table('service_requests', function (Blueprint $table) {
                $table->dropIndex('idx_services_user_status');
                if (Schema::hasColumn('service_requests', 'service_category')) {
                    $table->dropIndex('idx_services_cat_status');
                }
            });
        }
    }
};
