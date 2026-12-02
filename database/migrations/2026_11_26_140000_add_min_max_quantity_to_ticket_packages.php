<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Facades\Facade;
use Illuminate\Support\Facades\Schema;

class AddMinMaxQuantityToTicketPackages extends Migration
{
    public function up(): void
    {
        Schema::table('ticket_packages', function (Blueprint $table) {
            $table->unsignedInteger('min_quantity')->nullable()->after('quantity');
            $table->unsignedInteger('max_quantity')->nullable()->after('min_quantity');
        });
    }

    public function down(): void
    {
        Schema::table('ticket_packages', function (Blueprint $table) {
            $table->dropColumn('min_quantity');
            $table->dropColumn('max_quantity');
        });
    }
}