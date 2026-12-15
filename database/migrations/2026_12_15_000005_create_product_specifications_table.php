<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('product_specifications')) {
            Schema::create('product_specifications', function (Blueprint $table) {
                $table->id();
                $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
                $table->string('spec_key', 100);
                $table->string('spec_label', 120);
                $table->string('spec_value', 255);
                $table->integer('sort_order')->default(0);
                $table->timestamps();

                $table->index(['product_id', 'sort_order']);
                $table->index(['spec_key', 'spec_value']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('product_specifications');
    }
};
