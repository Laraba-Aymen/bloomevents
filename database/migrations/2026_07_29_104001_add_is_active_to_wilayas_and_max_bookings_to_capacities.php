<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('wilayas', function (Blueprint $table) {
            $table->boolean('is_active')->default(true)->after('code');
        });

        Schema::table('booking_capacities', function (Blueprint $table) {
            $table->integer('max_bookings')->default(2)->after('date');
        });
    }

    public function down(): void
    {
        Schema::table('wilayas', function (Blueprint $table) {
            $table->dropColumn('is_active');
        });

        Schema::table('booking_capacities', function (Blueprint $table) {
            $table->dropColumn('max_bookings');
        });
    }
};
