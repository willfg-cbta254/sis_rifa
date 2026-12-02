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
        Schema::table('tickets', function (Blueprint $table): void {
            $table->string('reservation_token', 64)->nullable()->after('purchase_id');
            $table->timestamp('reserved_until')->nullable()->after('reservation_token');
            $table->index(['raffle_id', 'reservation_token']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tickets', function (Blueprint $table): void {
            $table->dropIndex(['raffle_id', 'reservation_token']);
            $table->dropColumn(['reservation_token', 'reserved_until']);
        });
    }
};
