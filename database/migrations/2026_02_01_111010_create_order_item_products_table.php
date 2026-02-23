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
        Schema::create('order_item_products', function (Blueprint $table) {
            $table->id();
            $table->foreignid('item_product_id')->constrained();
            $table->foreignid( 'order_id')->constrained();
            $table->timestamp('created at:');
            $table->softDeletes('deleted at:');
        });  
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_item_products');
    }
};
