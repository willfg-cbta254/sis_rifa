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
        Schema::table('raffles', function (Blueprint $table): void {
            $table->char('winning_number', 5)->nullable()->after('is_active');
            $table->timestamp('winner_published_at')->nullable()->after('winning_number');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('raffles', function (Blueprint $table): void {
            $table->dropColumn(['winning_number', 'winner_published_at']);
        });
    }
};
