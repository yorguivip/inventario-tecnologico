<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Usuario extends Authenticatable
{
    use Notifiable;

    /**
     * Nombre de la tabla en la base de datos.
     */
    protected $table = 'usuarios';

    /**
     * Llave primaria.
     */
    protected $primaryKey = 'id_usuario';

    /**
     * La llave primaria es autoincremental.
     */
    public $incrementing = true;

    /**
     * Tipo de dato de la llave primaria.
     */
    protected $keyType = 'int';

    /**
     * Campos que pueden ser asignados masivamente.
     */
    protected $fillable = [
        'nombre',
        'correo',
        'password',
        'rol',
        'estado',
    ];

    /**
     * Campos que no deben mostrarse.
     */
    protected $hidden = [
        'password',
    ];

    /**
     * Conversión de tipos.
     */
    protected function casts(): array
    {
        return [
            'estado' => 'boolean',
        ];
    }
}
