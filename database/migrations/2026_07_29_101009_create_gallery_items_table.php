<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gallery_items', function (Blueprint $table) {
            $table->id();
            $table->string('title')->nullable();
            $table->text('description')->nullable();
            $table->string('imageUrl');
            $table->string('category')->default('wedding');
            $table->boolean('isVideo')->default(false);
            $table->string('videoUrl')->nullable();
            $table->boolean('isBeforeAfter')->default(false);
            $table->string('beforeImage')->nullable();
            $table->string('afterImage')->nullable();
            $table->boolean('isPopular')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gallery_items');
    }
};
