<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contracts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained('bookings')->cascadeOnDelete();
            $table->string('contractNumber')->unique();
            $table->text('content');
            $table->string('customerName');
            $table->string('customerPhone');
            $table->decimal('totalAmount', 10, 2);
            $table->decimal('advanceAmount', 10, 2)->nullable();
            $table->text('cancellationPolicy')->nullable();
            $table->string('signatureImage')->nullable();
            $table->dateTime('signedAt')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contracts');
    }
};
