<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('customer_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('merchant_id')->constrained('merchants')->cascadeOnDelete();
            $table->foreignId('driver_id')->nullable()->constrained('drivers')->nullOnDelete();
            $table->enum('type', ['food', 'parcel']);
            $table->enum('status', ['created', 'accepted', 'preparing', 'picked_up', 'en_route', 'delivered', 'cancelled'])
                ->default('created');
            $table->enum('payment_status', ['pending', 'authorized', 'captured', 'failed', 'refunded'])
                ->default('pending');
            $table->json('items')->nullable();
            $table->json('delivery_address');
            $table->json('pickup_address')->nullable();
            $table->decimal('subtotal', 10, 2)->default(0);
            $table->decimal('delivery_fee', 10, 2)->default(0);
            $table->decimal('total', 10, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};

