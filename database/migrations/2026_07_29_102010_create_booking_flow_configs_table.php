<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('booking_flow_configs', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->json('steps')->default('[]');
            $table->json('fields')->default('[]');
            $table->json('design')->default('{}');
            $table->boolean('isActive')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('booking_flow_configs');
    }
};
