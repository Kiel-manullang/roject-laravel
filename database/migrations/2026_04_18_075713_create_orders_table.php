<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number')->unique();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('table_id')->nullable()->constrained()->onDelete('set null');
            
            // Order Type & Details
            $table->enum('order_type', ['dine_in', 'delivery', 'takeaway'])->default('dine_in');
            $table->text('delivery_address')->nullable();
            $table->string('customer_name');
            $table->string('customer_phone', 20);
            $table->text('notes')->nullable();
            
            // Pricing
            $table->decimal('subtotal', 10, 2);
            $table->decimal('tax', 10, 2)->default(0); // 11%
            $table->decimal('delivery_fee', 10, 2)->default(0);
            $table->decimal('total', 10, 2);
            
            // Status
            $table->enum('status', [
                'pending',
                'confirmed',
                'preparing',
                'ready',
                'on_delivery',
                'completed',
                'cancelled'
            ])->default('pending');
            
            $table->enum('payment_status', ['unpaid', 'paid', 'refunded'])->default('unpaid');
            
            $table->timestamp('confirmed_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};