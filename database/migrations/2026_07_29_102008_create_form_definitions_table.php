<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('form_definitions', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('nameAr')->nullable();
            $table->string('slug')->unique();
            $table->json('fields')->default('[]');
            $table->json('design')->default('{}');
            $table->json('emailNotify')->default('{}');
            $table->string('redirectUrl')->nullable();
            $table->boolean('isActive')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('form_definitions');
    }
};
