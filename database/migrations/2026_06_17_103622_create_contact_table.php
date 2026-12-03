<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contacts', function (Blueprint $table) {
            $table->id();

            // Required fields
            $table->string('name');
            $table->string('phone', 30);
            $table->string('email');

            // Optional fields
            $table->string('course')->nullable();
            $table->text('message')->nullable();
            $table->text('note')->nullable();

            // Online, Offline, One-to-One, etc.
            $table->string('schedule')->nullable();

            // Website contact, course inquiry, consultation, etc.
            $table->string('form_type')->nullable();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contacts');
    }
};