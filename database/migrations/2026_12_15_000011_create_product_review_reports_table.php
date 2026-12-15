<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('product_review_reports')) {
            Schema::create('product_review_reports', function (Blueprint $table) {
                $table->id();
                $table->foreignId('review_id')->constrained('product_reviews')->cascadeOnDelete();
                $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->string('ip_address', 45)->nullable();
                $table->string('reason', 120);
                $table->text('details')->nullable();
                $table->timestamps();

                $table->index(['review_id', 'user_id']);
                $table->index(['review_id', 'ip_address']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('product_review_reports');
    }
};
