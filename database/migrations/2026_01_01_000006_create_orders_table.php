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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();
            $table->string('order_code')->unique();
            $table->string('recipient_name');
            $table->string('phone', 30);
            $table->text('shipping_address');
            $table->decimal('total_price', 12, 2);
            $table->string('payment_method', 50)->default('Payment at Delivery');
            $table->enum('payment_status', ['Pending', 'Paid'])->default('Pending');
            $table->enum('order_status', ['Pending', 'Processing', 'Shipped', 'Completed', 'Cancelled'])
                ->default('Pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
