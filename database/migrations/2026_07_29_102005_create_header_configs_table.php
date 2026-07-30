<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('header_configs', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('layout')->default('logo-left');
            $table->json('design')->default('{}');
            $table->json('logo')->default('{}');
            $table->json('menuItems')->default('[]');
            $table->json('actions')->default('[]');
            $table->json('settings')->default('{}');
            $table->boolean('isActive')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('header_configs');
    }
};
