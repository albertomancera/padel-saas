<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Club extends Model
{
    use HasFactory, SoftDeletes; //Activa el borrado logico que pusimos en la migración

    protected $table = 'clubes'; // Le indicamos el nombre exacto de la tabla

    //Protegemos la tabla indicando que campos se pueden rellenar masivamente
    protected $fillable = [
        'nombre',
        'logo_url',
        'color_principal',
        'estado_suscripcion',
    ];

    //Relacion : Un club tiene muchos usuarios
    public function usuarios(){
        return $this->hasMany(User::class);
    }


    // Relación: Un club tiene muchas pistas
    public function pistas()
    {
        return $this->hasMany(Pista::class);
    }

}