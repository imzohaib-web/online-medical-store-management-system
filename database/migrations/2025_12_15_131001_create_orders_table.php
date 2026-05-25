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
            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            
            $table->string('order_number')->nullable()->unique();
            // Customer Details
            $table->string('full_name');
            $table->string('phone');
            $table->text('address');
            $table->string('city');
            
            // Amount Details
            $table->decimal('subtotal', 10, 2);
            $table->decimal('delivery_charges', 10, 2);
            $table->decimal('total_amount', 10, 2);
            
            // Order Status
            $table->enum('status', ['pending', 'confirmed', 'cancelled'])
                  ->default('pending');
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};