<?php

// database/migrations/2024_01_01_000000_create_users_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('full_name');
            $table->string('email')->unique();
            $table->string('phone')->nullable();
            $table->text('address')->nullable();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->enum('role', ['customer', 'courier', 'admin'])->default('customer');
            $table->boolean('is_active')->default(true);
            $table->rememberToken();
            $table->string('reset_token')->nullable();
            $table->timestamp('reset_expiry')->nullable();
            $table->timestamps();
        });

        // Create admin user
        DB::table('users')->insert([
            'full_name' => 'System Administrator',
            'email' => 'admin@taigoninvestment.co.tz',
            'password' => bcrypt('admin123'),
            'role' => 'admin',
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down()
    {
        Schema::dropIfExists('users');
    }
};
