<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('page_nodes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('page_id')->constrained('pages')->cascadeOnDelete();
            $table->foreignId('parent_id')->nullable()->constrained('page_nodes')->nullOnDelete();
            $table->string('type');
            $table->string('uuid')->unique();
            $table->json('content')->default('{}');
            $table->json('styles')->default('{}');
            $table->string('width')->nullable();
            $table->integer('sortOrder')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('page_nodes');
    }
};
