<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('theme_configs', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('nameAr')->nullable();
            $table->json('tokens');
            $table->boolean('isActive')->default(false);
            $table->boolean('isSystem')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('theme_configs');
    }
};
