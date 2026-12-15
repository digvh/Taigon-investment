<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('service_requests', function (Blueprint $table) {
            if (!Schema::hasColumn('service_requests', 'reference_number')) {
                $table->string('reference_number', 40)->nullable()->unique()->after('id');
            }
            if (!Schema::hasColumn('service_requests', 'access_token')) {
                $table->string('access_token', 64)->nullable()->after('reference_number');
            }
            if (!Schema::hasColumn('service_requests', 'service_category')) {
                $table->string('service_category', 60)->default('laptop_desktop_repair')->after('service_type')->index();
            }
            if (!Schema::hasColumn('service_requests', 'location')) {
                $table->string('location', 255)->nullable()->after('phone');
            }
            if (!Schema::hasColumn('service_requests', 'technician_name')) {
                $table->string('technician_name', 120)->nullable()->after('assigned_technician_id');
            }
            if (!Schema::hasColumn('service_requests', 'technician_notes')) {
                $table->text('technician_notes')->nullable()->after('notes');
            }
            if (!Schema::hasColumn('service_requests', 'completed_at')) {
                $table->timestamp('completed_at')->nullable()->after('updated_at');
            }
        });

        if (!Schema::hasTable('service_request_updates')) {
            Schema::create('service_request_updates', function (Blueprint $table) {
                $table->id();
                $table->foreignId('service_request_id')->constrained('service_requests')->cascadeOnDelete();
                $table->string('status', 40);
                $table->text('notes')->nullable();
                $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('service_request_updates');

        Schema::table('service_requests', function (Blueprint $table) {
            foreach ([
                'reference_number',
                'access_token',
                'service_category',
                'location',
                'technician_name',
                'technician_notes',
                'completed_at',
            ] as $col) {
                if (Schema::hasColumn('service_requests', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
