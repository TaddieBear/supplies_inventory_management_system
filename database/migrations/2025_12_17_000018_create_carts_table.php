<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('carts', function (Blueprint $table) {
            $table->id();

            // User who owns this cart item
            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            // Linked supply item (nullable for custom items)
            $table->foreignId('supply_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            // Custom item fields
            $table->string('custom_item_name')->nullable();
            $table->text('custom_item_description')->nullable();

            // Quantity
            $table->unsignedInteger('quantity')->default(1);

            // Timestamps
            $table->timestamps();

            Schema::create('carts', function (Blueprint $table) {
    $table->id();

    $table->foreignId('user_id')
        ->constrained()
        ->cascadeOnDelete();

    $table->foreignId('supply_id')
        ->nullable()
        ->constrained()
        ->nullOnDelete();

    $table->string('custom_item_name')->nullable();
    $table->text('custom_item_description')->nullable();
    $table->unsignedInteger('quantity')->default(1);

    $table->timestamps();
});

        });

    
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('carts');
    }
};
