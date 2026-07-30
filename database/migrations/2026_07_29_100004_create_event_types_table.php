<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('event_types', function (Blueprint $table) {
            $table->id();
            $table->string('nameAr');
            $table->string('nameFr')->nullable();
            $table->string('nameEn')->nullable();
            $table->string('slug')->unique();
            $table->string('icon')->default('🎉');
            $table->text('description')->nullable();
            $table->decimal('basePrice', 10, 2)->default(0);
            $table->boolean('isActive')->default(true);
            $table->integer('sortOrder')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('event_types');
    }
};
