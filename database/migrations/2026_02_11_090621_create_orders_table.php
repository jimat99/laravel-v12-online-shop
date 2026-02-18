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
                ->constrained()
                ->restrictOnDelete();

            $table->string('order_number')->unique();

            $table->decimal('total_price', 12, 2);

            $table->string('status')->default('pending');

            $table->string('shipping_name');
            $table->string('shipping_phone');
            $table->text('shipping_address');

            $table->timestamp('paid_at')->nullable();
            $table->timestamps();

            // Put index on defined columns.
            $table->index('order_number');
            $table->index('user_id');
            $table->index('status');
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
