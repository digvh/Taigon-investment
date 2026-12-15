<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('delivery_zones')) {
            Schema::create('delivery_zones', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('region', 80);
                $table->text('cities')->nullable();
                $table->decimal('fee', 12, 2)->default(0);
                $table->unsignedTinyInteger('estimated_days_min')->default(1);
                $table->unsignedTinyInteger('estimated_days_max')->default(2);
                $table->boolean('is_active')->default(true);
                $table->string('notes', 255)->nullable();
                $table->timestamps();
            });
        }

        if (DB::table('delivery_zones')->count() === 0) {
            $now = now();
            DB::table('delivery_zones')->insert([
                [
                    'name' => 'Arusha CBD & Clock Tower (Same-Day / Pickup)',
                    'region' => 'Arusha',
                    'cities' => 'arusha, arusha cbd, clock tower, sakina, sokoine, kaloleni, majengo',
                    'fee' => 0,
                    'estimated_days_min' => 1,
                    'estimated_days_max' => 1,
                    'is_active' => true,
                    'notes' => 'Free local delivery within Arusha CBD or store pickup.',
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
                [
                    'name' => 'Arusha Greater (Njiro / Tengeru / Usa River / Kisongo)',
                    'region' => 'Arusha',
                    'cities' => 'njiro, tengeru, usa river, kisongo, moshono, olorieni, kikatiti',
                    'fee' => 10000,
                    'estimated_days_min' => 1,
                    'estimated_days_max' => 2,
                    'is_active' => true,
                    'notes' => 'Standard dispatch across greater Arusha suburbs.',
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
                [
                    'name' => 'Kilimanjaro & Manyara (Moshi / Hai / Babati)',
                    'region' => 'Kilimanjaro',
                    'cities' => 'moshi, kilimanjaro, hai, bomangombe, rombo, babati, manyara, karatu',
                    'fee' => 20000,
                    'estimated_days_min' => 2,
                    'estimated_days_max' => 3,
                    'is_active' => true,
                    'notes' => 'Northern circuit express courier dispatch.',
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
                [
                    'name' => 'Dar es Salaam & Coast (Kinondoni / Ilala / Temeke / Pwani)',
                    'region' => 'Dar es Salaam',
                    'cities' => 'dar es salaam, dar, kinondoni, ilala, temeke, kigamboni, ubungo, pwani, bagamoyo, kibaha',
                    'fee' => 25000,
                    'estimated_days_min' => 2,
                    'estimated_days_max' => 4,
                    'is_active' => true,
                    'notes' => 'Air/express parcel courier to Dar es Salaam & Pwani.',
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
                [
                    'name' => 'Dodoma & Central Corridor (Dodoma / Morogoro / Singida)',
                    'region' => 'Dodoma',
                    'cities' => 'dodoma, morogoro, singida, tabora, iringa',
                    'fee' => 25000,
                    'estimated_days_min' => 2,
                    'estimated_days_max' => 4,
                    'is_active' => true,
                    'notes' => 'Regional courier delivery across Central Tanzania.',
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
                [
                    'name' => 'Mwanza, Mbeya, Tanga & Other Tanzanian Regions',
                    'region' => 'Other Regions',
                    'cities' => 'mwanza, mbeya, tanga, zanzibar, kigoma, mtwara, songea, bukoba, shinyanga, mara, musoma, lindi',
                    'fee' => 35000,
                    'estimated_days_min' => 3,
                    'estimated_days_max' => 6,
                    'is_active' => true,
                    'notes' => 'Upcountry insured parcel dispatch across Tanzania.',
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
            ]);
        }

        Schema::table('orders', function (Blueprint $table) {
            if (!Schema::hasColumn('orders', 'delivery_zone_id')) {
                $table->foreignId('delivery_zone_id')->nullable()->after('payment_status')->constrained('delivery_zones')->nullOnDelete();
            }
            if (!Schema::hasColumn('orders', 'delivery_fee')) {
                $table->decimal('delivery_fee', 12, 2)->default(0)->after('discount_amount');
            }
            if (!Schema::hasColumn('orders', 'estimated_delivery_date')) {
                $table->date('estimated_delivery_date')->nullable()->after('order_date');
            }
            if (!Schema::hasColumn('orders', 'delivered_at')) {
                $table->timestamp('delivered_at')->nullable()->after('estimated_delivery_date');
            }
            if (!Schema::hasColumn('orders', 'delivery_confirmed_at')) {
                $table->timestamp('delivery_confirmed_at')->nullable()->after('delivered_at');
            }
            if (!Schema::hasColumn('orders', 'delivery_confirmed_by')) {
                $table->string('delivery_confirmed_by', 100)->nullable()->after('delivery_confirmed_at');
            }
            if (!Schema::hasColumn('orders', 'recipient_name')) {
                $table->string('recipient_name', 120)->nullable()->after('delivery_confirmed_by');
            }
            if (!Schema::hasColumn('orders', 'proof_of_delivery_note')) {
                $table->text('proof_of_delivery_note')->nullable()->after('recipient_name');
            }
            if (!Schema::hasColumn('orders', 'proof_of_delivery_photo')) {
                $table->string('proof_of_delivery_photo', 255)->nullable()->after('proof_of_delivery_note');
            }
            if (!Schema::hasColumn('orders', 'cancelled_at')) {
                $table->timestamp('cancelled_at')->nullable()->after('proof_of_delivery_photo');
            }
            if (!Schema::hasColumn('orders', 'cancellation_reason')) {
                $table->text('cancellation_reason')->nullable()->after('cancelled_at');
            }
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            if (Schema::hasColumn('orders', 'delivery_zone_id')) {
                $table->dropConstrainedForeignId('delivery_zone_id');
            }
            foreach ([
                'delivery_fee',
                'estimated_delivery_date',
                'delivered_at',
                'delivery_confirmed_at',
                'delivery_confirmed_by',
                'recipient_name',
                'proof_of_delivery_note',
                'proof_of_delivery_photo',
                'cancelled_at',
                'cancellation_reason',
            ] as $col) {
                if (Schema::hasColumn('orders', $col)) {
                    $table->dropColumn($col);
                }
            }
        });

        Schema::dropIfExists('delivery_zones');
    }
};
