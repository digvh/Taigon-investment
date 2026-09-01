<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inventory_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained();
            $table->integer('previous_quantity');
            $table->integer('new_quantity');
            $table->enum('change_type', ['add', 'subtract', 'order', 'restock', 'adjustment']);
            $table->integer('quantity_changed');
            $table->string('reason')->nullable();
            $table->string('changed_by')->nullable();
            $table->timestamps();

            $table->index('product_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inventory_logs');
    }
};
