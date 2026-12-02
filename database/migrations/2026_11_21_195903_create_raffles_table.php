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
        Schema::create('raffles', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->date('draw_date');
            $table->string('prize');
            $table->decimal('ticket_price', 8, 2);
            $table->unsignedInteger('ticket_count');
            $table->boolean('is_active')->default(false);
            $table->timestamps();

            $table->index(['is_active', 'draw_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('raffles');
    }
};
