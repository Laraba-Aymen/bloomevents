<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('component_definitions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->string('name');
            $table->string('nameAr')->nullable();
            $table->string('icon')->default('🧩');
            $table->string('category');
            $table->json('schema');
            $table->text('preview')->nullable();
            $table->boolean('isSystem')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('component_definitions');
    }
};
