<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('page_sections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('page_id')->constrained('pages')->cascadeOnDelete();
            $table->string('component_id')->nullable();
            $table->string('uuid')->unique();
            $table->foreignId('parent_id')->nullable()->constrained('page_sections')->nullOnDelete();
            $table->integer('sortOrder')->default(0);
            $table->json('props')->default('{}');
            $table->json('styles')->default('{}');
            $table->json('animation')->default('{}');
            $table->string('visibility')->default('visible');
            $table->text('customCss')->nullable();
            $table->text('customJs')->nullable();
            $table->boolean('isReusable')->default(false);
            $table->string('reusable_id')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('page_sections');
    }
};
