<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->string('fullName');
            $table->string('phone')->unique();
            $table->string('email')->nullable();
            $table->string('role');
            $table->decimal('salary', 10, 2);
            $table->string('avatar')->nullable();
            $table->string('assignedEvent')->nullable();
            $table->text('schedule')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
