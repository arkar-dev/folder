<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('deliveries', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
            $table->enum('status', ['created', 'assigned', 'picked_up', 'en_route', 'delivered', 'failed'])
                ->default('created');
            $table->json('route_metadata')->nullable();
            $table->json('pod_metadata')->nullable();
            $table->string('pod_photo_path')->nullable();
            $table->string('pod_signature_path')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('deliveries');
    }
};

