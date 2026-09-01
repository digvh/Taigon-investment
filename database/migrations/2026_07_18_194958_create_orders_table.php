<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('tracking_id')->unique();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('first_name', 50);
            $table->string('last_name', 50);
            $table->string('email', 100);
            $table->string('phone', 20);
            $table->string('city', 50);
            $table->string('state', 50);
            $table->text('address')->nullable();
            $table->enum('order_status', ['Pending','Processing','Shipped','Delivered','Completed','Cancelled'])->default('Pending');
            $table->timestamp('order_date')->useCurrent();
            $table->decimal('total_amount', 10, 2)->default(0);
            $table->foreignId('courier_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('notification_method')->default('email');
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();

            // Indexes
            $table->index(['user_id', 'created_at']);
            $table->index(['order_status', 'created_at']);
            $table->index('tracking_id');
            $table->index('email');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
