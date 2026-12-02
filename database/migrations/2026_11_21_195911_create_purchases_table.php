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
        Schema::create('purchases', function (Blueprint $table) {
            $table->id();
            $table->foreignId('raffle_id')->constrained();
            $table->foreignId('customer_id')->constrained();
            $table->string('payment_method', 32);
            $table->decimal('amount', 8, 2);
            $table->timestamp('paid_at');
            $table->timestamps();

            $table->index(['raffle_id', 'payment_method']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('purchases');
    }
};
