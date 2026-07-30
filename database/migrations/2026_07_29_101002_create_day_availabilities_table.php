<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('day_availabilities', function (Blueprint $table) {
            $table->id();
            $table->integer('dayOfWeek')->unique()->comment('0=Sat..6=Fri');
            $table->integer('maxBookings')->default(3);
            $table->boolean('isActive')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('day_availabilities');
    }
};
