<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pages', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('title');
            $table->string('titleAr')->nullable();
            $table->string('status')->default('draft');
            $table->integer('version')->default(1);
            $table->text('customCss')->nullable();
            $table->text('customJs')->nullable();
            $table->json('seo')->default('{}');
            $table->foreignId('author_id')->nullable()->constrained('admins')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pages');
    }
};
