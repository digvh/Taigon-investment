<?php

namespace Tests\Feature;

use App\Models\ServiceRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Phase10ServicesTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_and_admin_it_service_booking_lifecycle(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'full_name' => 'Lead Admin']);
        $technician = User::factory()->create(['role' => 'courier', 'full_name' => 'Baraka Tech', 'is_active' => true]);
        $customer = User::factory()->create(['role' => 'customer']);
        $intruder = User::factory()->create(['role' => 'customer']);

        $this->get(route('services.create'))
            ->assertStatus(200)
            ->assertSee('Laptop & Desktop Repairs')
            ->assertSee('CCTV Installation')
            ->assertSee('Router Configuration');

        $preferredDate = now()->addDays(3)->format('Y-m-d');

        $response = $this->actingAs($customer)->post(route('services.store'), [
            'customer_name' => 'Baraka Lodge Arusha',
            'email' => 'it@barakalodge.co.tz',
            'phone' => '+255740555666',
            'location' => 'Sakina, Arusha',
            'service_category' => 'cctv_installation',
            'device_type' => '8-Channel NVR + IP Cameras',
            'device_brand' => 'Hikvision',
            'device_model' => 'DS-7608NI',
            'issue_description' => 'Mount 6 IP bullet cameras around reception and perimeter with mobile viewing setup.',
            'preferred_date' => $preferredDate,
            'preferred_time' => 'Morning (09:00 - 12:00)',
        ]);

        $sr = ServiceRequest::with('updates')->firstOrFail();
        $response->assertRedirect(route('services.show', [
            'serviceRequest' => $sr->id,
            'token' => $sr->access_token,
        ]));
        $this->assertStringStartsWith('SRV-', $sr->reference_number);
        $this->assertEquals('installation', $sr->service_type);
        $this->assertEquals('Sakina, Arusha', $sr->location);
        $this->assertCount(1, $sr->updates);

        // IDOR check: intruder blocked
        $this->actingAs($intruder)
            ->get(route('services.show', $sr))
            ->assertStatus(403);

        // Tracking lookup by reference + email
        $this->post(route('services.lookup'), [
            'reference_number' => $sr->reference_number,
            'email' => 'it@barakalodge.co.tz',
        ])->assertRedirect(route('services.show', [
            'serviceRequest' => $sr->id,
            'token' => $sr->access_token,
        ]));

        // Admin assigns technician, provides estimate, and updates job progress
        $this->actingAs($admin)->put(route('admin.services.update', $sr), [
            'status' => 'in_progress',
            'assigned_technician_id' => $technician->id,
            'estimated_cost' => 350000,
            'technician_notes' => 'Site survey complete; cabling underway.',
            'progress_note' => 'Team arrived on site.',
        ])->assertRedirect();

        $sr->refresh();
        $this->assertEquals('in_progress', $sr->status);
        $this->assertEquals($technician->id, $sr->assigned_technician_id);
        $this->assertEquals(350000.0, (float) $sr->estimated_cost);
        $this->assertCount(2, $sr->updates);

        $this->actingAs($admin)->put(route('admin.services.update', $sr), [
            'status' => 'completed',
            'assigned_technician_id' => $technician->id,
            'estimated_cost' => 350000,
            'actual_cost' => 340000,
            'progress_note' => 'All 6 cameras tested and remote view configured.',
        ])->assertRedirect();

        $sr->refresh();
        $this->assertEquals('completed', $sr->status);
        $this->assertNotNull($sr->completed_at);
        $this->assertEquals(340000.0, (float) $sr->actual_cost);
    }
}
