<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('section_templates', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('nameAr')->nullable();
            $table->string('component_id')->nullable();
            $table->json('props')->default('{}');
            $table->json('styles')->default('{}');
            $table->string('thumbnail')->nullable();
            $table->string('category')->default('custom');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('section_templates');
    }
};
