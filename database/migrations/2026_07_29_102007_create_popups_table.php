<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('popups', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('nameAr')->nullable();
            $table->string('type')->default('announcement');
            $table->json('content')->default('{}');
            $table->json('design')->default('{}');
            $table->json('conditions')->default('{}');
            $table->boolean('isActive')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('popups');
    }
};
