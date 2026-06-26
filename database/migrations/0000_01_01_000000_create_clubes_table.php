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
        Schema::create('clubes', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('logo_url')->nullable();
            $table->string('color_principal')->default('#111827');
            $table->enum('estado_suscripcion', ['activa', 'inactiva', 'prueba'])->default('prueba');
            $table->timestamps();
            $table->softDeletes(); //Para no borrar datos historicos si un club deja de pagar
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('clubes');
    }
};