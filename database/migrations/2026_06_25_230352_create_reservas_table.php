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
        Schema::create('reservas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pista_id')->constrained('pistas')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users');
            $table->date('fecha');
            $table->time('hora_inicio');
            $table->time('hora_fin');

            $table->decimal('precio_total', 8, 2); // Lo que cuesta la pista en ese tramo
            $table->enum('estado_pago', ['pendiente', 'parcial', 'pagado'])->default('pendiente');
            
            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reservas');
    }
};