<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// Modelo Proyecto para interactuar con la tabla 'proyectos'
class Proyecto extends Model
{
    // Nombre de la tabla asociada
    protected $table = 'proyectos';

    // Campos que pueden ser asignados masivamente
    protected $fillable = [
        'name',
        'descripcion',
        'fecha_inicio',
        'estado',
        'responsable',
        'monto',
    ];
}
