<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('payments')) {
            Schema::create('payments', function (Blueprint $table) {
                $table->id();
                $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
                $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->string('transaction_reference', 64)->unique();
                $table->string('provider', 40);
                $table->string('channel', 50)->nullable();
                $table->string('provider_reference', 120)->nullable()->index();
                $table->string('payer_phone', 30)->nullable();
                $table->decimal('amount', 12, 2);
                $table->string('currency', 10)->default('TZS');
                $table->enum('status', [
                    'pending',
                    'processing',
                    'paid',
                    'failed',
                    'cancelled',
                    'refund_pending',
                    'refunded',
                ])->default('pending');
                $table->json('gateway_response')->nullable();
                $table->string('failure_reason', 255)->nullable();
                $table->timestamp('paid_at')->nullable();
                $table->decimal('refunded_amount', 12, 2)->default(0);
                $table->string('refund_status', 30)->nullable();
                $table->text('refund_reason')->nullable();
                $table->timestamp('refunded_at')->nullable();
                $table->timestamps();

                $table->index(['order_id', 'status']);
                $table->index(['user_id', 'created_at']);
            });
        }

        if (!Schema::hasTable('payment_webhook_logs')) {
            Schema::create('payment_webhook_logs', function (Blueprint $table) {
                $table->id();
                $table->string('provider', 40);
                $table->string('event_key', 120)->nullable()->unique();
                $table->string('transaction_reference', 64)->nullable();
                $table->json('payload');
                $table->boolean('signature_valid')->default(false);
                $table->boolean('processed')->default(false);
                $table->string('processing_note', 255)->nullable();
                $table->timestamps();

                $table->index(['provider', 'transaction_reference']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_webhook_logs');
        Schema::dropIfExists('payments');
    }
};
