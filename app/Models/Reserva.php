<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reserva extends Model
{
    use HasFactory;

    protected $fillable = [
        'pista_id', 'user_id', 'fecha', 'hora_inicio', 'hora_fin', 'precio_total', 'estado_pago'
    ];

    // Relación: La reserva se juega en una pista
    public function pista()
    {
        return $this->belongsTo(Pista::class);
    }

    // Relación: El usuario que hizo la reserva (el capitán)
    public function creador()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Relación: Los 4 jugadores que asisten (conectado por la tabla pivote)
    public function asistentes()
    {
        return $this->belongsToMany(User::class, 'reserva_user')
                    ->withPivot('cuota_individual', 'ha_pagado')
                    ->withTimestamps();
    }
}