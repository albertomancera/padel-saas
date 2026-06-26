<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pista extends Model
{
    use HasFactory;    
    
    protected $fillable = ['club_id', 'nombre', 'precio_hora', 'estado'];

    // Relación: Una pista pertenece a un club
    public function club()
    {
        return $this->belongsTo(Club::class);
    }

    // Relación: Una pista tiene muchas reservas
    public function reservas()
    {
        return $this->hasMany(Reserva::class);
    }
}