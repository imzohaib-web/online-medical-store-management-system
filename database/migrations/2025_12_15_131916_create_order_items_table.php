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
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('order_id');
            $table->unsignedBigInteger('product_id');

            $table->foreign('order_id')->references('id')->on('orders')->onDelete('cascade');
            $table->foreign('product_id')->references('id')->on('products')->onDelete('cascade');
        
            
            
            $table->string('product_name'); // "Paracetamol 500mg"
            $table->string('formulation');// "Tablet"
            $table->decimal('price', 10, 2); // Individual price: Rs. 20.00
            $table->integer('quantity'); // Quantity: 3
            $table->decimal('subtotal', 10, 2); // Item total: 3 × Rs. 20.00 = Rs. 60.00
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};