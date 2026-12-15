<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('product_reviews')) {
            Schema::create('product_reviews', function (Blueprint $table) {
                $table->id();
                $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
                $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
                $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
                $table->unsignedSmallInteger('rating');
                $table->string('title', 150)->nullable();
                $table->text('comment');
                $table->json('photos')->nullable();
                $table->boolean('is_verified_purchase')->default(true);
                $table->enum('status', ['approved', 'pending', 'rejected'])->default('approved');
                $table->unsignedInteger('report_count')->default(0);
                $table->foreignId('moderated_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamp('moderated_at')->nullable();
                $table->timestamps();

                $table->unique(['user_id', 'product_id', 'order_id']);
                $table->index(['product_id', 'status']);
                $table->index('report_count');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('product_reviews');
    }
};
