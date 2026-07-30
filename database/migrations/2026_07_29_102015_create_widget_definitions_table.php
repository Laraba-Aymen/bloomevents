<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('widget_definitions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->string('name');
            $table->string('nameAr')->nullable();
            $table->string('icon')->default('📊');
            $table->string('category');
            $table->json('schema');
            $table->boolean('builtIn')->default(false);
            $table->json('roles')->default('["admin"]');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('widget_definitions');
    }
};
