<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->string('invoiceNumber')->unique();
            $table->foreignId('booking_id')->nullable()->constrained('bookings')->nullOnDelete();
            $table->foreignId('payment_id')->nullable()->constrained('payments')->nullOnDelete();
            $table->string('customerName');
            $table->string('customerPhone');
            $table->decimal('amount', 10, 2);
            $table->decimal('paidAmount', 10, 2)->default(0);
            $table->decimal('budget', 10, 2)->default(0);
            $table->string('eventType')->nullable();
            $table->date('eventDate')->nullable();
            $table->string('wilaya')->nullable();
            $table->string('commune')->nullable();
            $table->string('status')->default('pending');
            $table->string('qrCode')->nullable();
            $table->string('pdfUrl')->nullable();
            $table->date('dueDate')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};
