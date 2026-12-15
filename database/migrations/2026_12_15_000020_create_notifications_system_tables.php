<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('notification_settings')) {
            Schema::create('notification_settings', function (Blueprint $table) {
                $table->id();
                $table->string('key', 80)->unique();
                $table->string('label', 150);
                $table->boolean('enabled')->default(true);
                $table->string('group', 40)->default('event');
                $table->string('description', 255)->nullable();
                $table->timestamps();
            });
        }

        if (DB::table('notification_settings')->count() === 0) {
            $now = now();
            DB::table('notification_settings')->insert([
                ['key' => 'channel.email.enabled', 'label' => 'Email Notifications', 'enabled' => true, 'group' => 'channel', 'description' => 'Send transactional emails via Laravel Mail.', 'created_at' => $now, 'updated_at' => $now],
                ['key' => 'channel.sms.enabled', 'label' => 'SMS Notifications (Africa\'s Talking)', 'enabled' => true, 'group' => 'channel', 'description' => 'Dispatches SMS only when AFRICA_TALKING_API_KEY is configured.', 'created_at' => $now, 'updated_at' => $now],
                ['key' => 'channel.whatsapp.enabled', 'label' => 'WhatsApp Cloud API Notifications', 'enabled' => true, 'group' => 'channel', 'description' => 'Dispatches WhatsApp messages only when WHATSAPP_ACCESS_TOKEN and WHATSAPP_PHONE_NUMBER_ID are configured.', 'created_at' => $now, 'updated_at' => $now],

                ['key' => 'event.order_confirmation', 'label' => 'Order Confirmation', 'enabled' => true, 'group' => 'event', 'description' => 'Notify customer when an order is placed.', 'created_at' => $now, 'updated_at' => $now],
                ['key' => 'event.payment_confirmation', 'label' => 'Payment Confirmation', 'enabled' => true, 'group' => 'event', 'description' => 'Notify customer when payment is verified as paid.', 'created_at' => $now, 'updated_at' => $now],
                ['key' => 'event.payment_failure', 'label' => 'Payment Failure Alert', 'enabled' => true, 'group' => 'event', 'description' => 'Notify customer if a payment fails or is declined.', 'created_at' => $now, 'updated_at' => $now],
                ['key' => 'event.order_processing', 'label' => 'Order Processing', 'enabled' => true, 'group' => 'event', 'description' => 'Notify customer when order enters processing.', 'created_at' => $now, 'updated_at' => $now],
                ['key' => 'event.order_shipped', 'label' => 'Shipment Dispatched', 'enabled' => true, 'group' => 'event', 'description' => 'Notify customer when order is handed to courier.', 'created_at' => $now, 'updated_at' => $now],
                ['key' => 'event.order_delivered', 'label' => 'Order Delivered / Completed', 'enabled' => true, 'group' => 'event', 'description' => 'Notify customer upon delivery confirmation.', 'created_at' => $now, 'updated_at' => $now],
                ['key' => 'event.quotation_sent', 'label' => 'Business Quotations (RFQ)', 'enabled' => true, 'group' => 'event', 'description' => 'Notify organization when an administrator sends a formal quotation.', 'created_at' => $now, 'updated_at' => $now],
                ['key' => 'event.service_appointment', 'label' => 'IT Service Appointment & Scheduling', 'enabled' => true, 'group' => 'event', 'description' => 'Notify customer when a repair/installation booking is created or scheduled.', 'created_at' => $now, 'updated_at' => $now],
                ['key' => 'event.service_completed', 'label' => 'IT Service Completion', 'enabled' => true, 'group' => 'event', 'description' => 'Notify customer when technician marks service job complete.', 'created_at' => $now, 'updated_at' => $now],
            ]);
        }

        if (!Schema::hasTable('notification_logs')) {
            Schema::create('notification_logs', function (Blueprint $table) {
                $table->id();
                $table->string('dedup_key', 140)->unique();
                $table->string('event_type', 60)->index();
                $table->string('channel', 30)->index();
                $table->string('recipient', 160);
                $table->string('subject', 200)->nullable();
                $table->text('message');
                $table->enum('status', ['queued', 'sent', 'skipped_unconfigured', 'failed'])->default('queued')->index();
                $table->text('error_message')->nullable();
                $table->string('notifiable_type', 100)->nullable();
                $table->unsignedBigInteger('notifiable_id')->nullable();
                $table->timestamp('sent_at')->nullable();
                $table->timestamps();
            });
        }

        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'notify_email')) {
                $table->boolean('notify_email')->default(true)->after('is_active');
            }
            if (!Schema::hasColumn('users', 'notify_sms')) {
                $table->boolean('notify_sms')->default(true)->after('notify_email');
            }
            if (!Schema::hasColumn('users', 'notify_whatsapp')) {
                $table->boolean('notify_whatsapp')->default(true)->after('notify_sms');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            foreach (['notify_email', 'notify_sms', 'notify_whatsapp'] as $col) {
                if (Schema::hasColumn('users', $col)) {
                    $table->dropColumn($col);
                }
            }
        });

        Schema::dropIfExists('notification_logs');
        Schema::dropIfExists('notification_settings');
    }
};
