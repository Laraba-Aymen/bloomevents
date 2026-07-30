<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('coupons', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('discountType');
            $table->decimal('discountValue', 8, 2);
            $table->decimal('minAmount', 10, 2)->nullable();
            $table->integer('maxUses')->nullable();
            $table->integer('usedCount')->default(0);
            $table->boolean('isActive')->default(true);
            $table->date('expiresAt')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('coupons');
    }
};
