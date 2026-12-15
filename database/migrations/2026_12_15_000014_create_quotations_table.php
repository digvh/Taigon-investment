<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('quotations')) {
            Schema::create('quotations', function (Blueprint $table) {
                $table->id();
                $table->string('reference_number', 40)->unique();
                $table->string('access_token', 64);
                $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->boolean('is_bulk_order')->default(false);
                $table->string('organization_name', 180);
                $table->enum('organization_type', [
                    'school',
                    'university',
                    'hotel',
                    'hospital',
                    'office',
                    'government',
                    'isp',
                    'company',
                    'other',
                ])->default('company');
                $table->string('contact_name', 150);
                $table->string('email', 150);
                $table->string('phone', 30);
                $table->string('city', 100)->nullable();
                $table->string('region', 100)->nullable();
                $table->text('delivery_address')->nullable();
                $table->text('special_requirements')->nullable();
                $table->decimal('subtotal_amount', 12, 2)->default(0);
                $table->decimal('discount_amount', 12, 2)->default(0);
                $table->decimal('total_amount', 12, 2)->default(0);
                $table->enum('status', [
                    'pending',
                    'quoted',
                    'accepted',
                    'rejected',
                    'converted',
                    'expired',
                ])->default('pending');
                $table->date('valid_until')->nullable();
                $table->text('terms_conditions')->nullable();
                $table->text('admin_notes')->nullable();
                $table->timestamp('sent_at')->nullable();
                $table->timestamp('responded_at')->nullable();
                $table->foreignId('converted_order_id')->nullable()->constrained('orders')->nullOnDelete();
                $table->timestamps();

                $table->index(['status', 'is_bulk_order']);
                $table->index(['user_id', 'created_at']);
            });
        }

        if (!Schema::hasTable('quotation_items')) {
            Schema::create('quotation_items', function (Blueprint $table) {
                $table->id();
                $table->foreignId('quotation_id')->constrained('quotations')->cascadeOnDelete();
                $table->foreignId('product_id')->nullable()->constrained('products')->nullOnDelete();
                $table->foreignId('variant_id')->nullable()->constrained('product_variants')->nullOnDelete();
                $table->string('item_name', 255);
                $table->unsignedInteger('quantity');
                $table->decimal('requested_unit_price', 12, 2)->default(0);
                $table->decimal('quoted_unit_price', 12, 2)->default(0);
                $table->decimal('line_total', 12, 2)->default(0);
                $table->string('notes', 255)->nullable();
                $table->timestamps();

                $table->index('quotation_id');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('quotation_items');
        Schema::dropIfExists('quotations');
    }
};
