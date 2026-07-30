<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('booking_capacities', function (Blueprint $table) {
            $table->id();
            $table->date('date')->unique();
            $table->foreignId('admin_id')->nullable()->constrained('admins')->nullOnDelete();
            $table->integer('morning')->default(3);
            $table->integer('afternoon')->default(3);
            $table->integer('evening')->default(3);
            $table->boolean('isClosed')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('booking_capacities');
    }
};
