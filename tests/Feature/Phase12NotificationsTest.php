<?php

namespace Tests\Feature;

use App\Mail\CustomerNotificationMail;
use App\Models\NotificationLog;
use App\Models\NotificationSetting;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Quotation;
use App\Models\ServiceRequest;
use App\Models\User;
use App\Services\NotificationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class Phase12NotificationsTest extends TestCase
{
    use RefreshDatabase;

    public function test_notification_events_deduplication_and_honest_channel_status(): void
    {
        Mail::fake();
        Config::set('services.africastalking.api_key', null);
        Config::set('services.whatsapp.access_token', null);

        $admin = User::factory()->create(['role' => 'admin']);
        $customer = User::factory()->create(['role' => 'customer']);

        $order = Order::create([
            'tracking_id' => 'TRK-NOTIF-001',
            'user_id' => $customer->id,
            'first_name' => 'Amina',
            'last_name' => 'Saleh',
            'email' => 'amina@example.com',
            'phone' => '+255740999888',
            'city' => 'Arusha',
            'state' => 'Arusha',
            'address' => 'Clock Tower',
            'order_status' => Order::STATUS_PENDING,
            'order_date' => now(),
            'subtotal_amount' => 250000,
            'discount_amount' => 0,
            'delivery_fee' => 0,
            'total_amount' => 250000,
            'notification_method' => 'both',
            'payment_method' => Payment::METHOD_MOBILE_MONEY,
            'payment_status' => 'pending',
        ]);

        $payment = Payment::create([
            'order_id' => $order->id,
            'user_id' => $customer->id,
            'transaction_reference' => 'PAY-20261215-NTF1',
            'provider' => Payment::METHOD_MOBILE_MONEY,
            'amount' => 250000,
            'currency' => 'TZS',
            'status' => Payment::STATUS_PAID,
            'paid_at' => now(),
        ]);

        $quotation = Quotation::create([
            'reference_number' => 'RFQ-NTF-001',
            'access_token' => 'tok-ntf-1',
            'organization_name' => 'Arusha Tech College',
            'organization_type' => 'university',
            'contact_name' => 'Bursar',
            'email' => 'bursar@atc.ac.tz',
            'phone' => '+255755123123',
            'total_amount' => 5000000,
            'status' => Quotation::STATUS_QUOTED,
            'sent_at' => now(),
        ]);

        $sr = ServiceRequest::create([
            'reference_number' => 'SRV-NTF-001',
            'access_token' => 'srv-ntf-1',
            'user_id' => $customer->id,
            'customer_name' => 'Amina Saleh',
            'email' => 'amina@example.com',
            'phone' => '+255740999888',
            'location' => 'Arusha',
            'device_type' => 'Router',
            'issue_description' => 'Configure VLANs',
            'service_type' => 'installation',
            'service_category' => 'router_configuration',
            'status' => 'scheduled',
        ]);

        $notif = app(NotificationService::class);

        // Payment confirmation sent twice -> deduplicated to 1 email log (and skipped_unconfigured for SMS/WhatsApp)
        $notif->sendPaymentConfirmation($order, $payment);
        $notif->sendPaymentConfirmation($order, $payment);

        $this->assertEquals(1, NotificationLog::where('event_type', 'payment_confirmation')->where('channel', 'email')->count());
        $this->assertEquals('skipped_unconfigured', NotificationLog::where('event_type', 'payment_confirmation')->where('channel', 'sms')->value('status'));
        $this->assertEquals('skipped_unconfigured', NotificationLog::where('event_type', 'payment_confirmation')->where('channel', 'whatsapp')->value('status'));

        // Failure, processing, shipment, delivery, quotation, service appointment & completion
        $notif->sendPaymentFailure($order, $payment);
        $notif->sendOrderStatusUpdate($order, 'Pending', Order::STATUS_PROCESSING);
        $notif->sendOrderStatusUpdate($order, 'Processing', Order::STATUS_SHIPPED);
        $notif->sendOrderStatusUpdate($order, 'Shipped', Order::STATUS_DELIVERED);
        $notif->sendQuotationSent($quotation);
        $notif->sendServiceAppointment($sr);
        $notif->sendServiceCompletion($sr);

        Mail::assertQueued(CustomerNotificationMail::class);

        // Admin notifications dashboard honestly shows Not Configured for SMS & WhatsApp
        $this->actingAs($admin)
            ->get(route('admin.notifications.index'))
            ->assertStatus(200)
            ->assertSee('Not Configured');

        // Admin disables event.quotation_sent and saves settings
        $this->actingAs($admin)->put(route('admin.notifications.update'), [
            'settings' => [
                'channel.email.enabled' => '1',
                'event.order_confirmation' => '1',
            ],
        ])->assertRedirect();

        $this->assertFalse(NotificationSetting::isEnabled('event.quotation_sent'));
    }
}
