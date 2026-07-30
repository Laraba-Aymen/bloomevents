<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('footer_configs', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->json('design')->default('{}');
            $table->json('columns')->default('[]');
            $table->json('bottom')->default('{}');
            $table->boolean('isActive')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('footer_configs');
    }
};
