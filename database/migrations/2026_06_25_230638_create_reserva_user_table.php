<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('reserva_user', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reserva_id')->constrained('reservas')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');

            // Lo que le toca pagar matemáticamente a este usuario en este momento
            $table->decimal('cuota_individual', 8, 2)->default(0.00); 
            $table->boolean('ha_pagado')->default(false);

            $table->timestamps();

            // Evita que el mismo usuario se apunte dos veces a la misma pista
            $table->unique(['reserva_id', 'user_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reserva_user');
    }
};