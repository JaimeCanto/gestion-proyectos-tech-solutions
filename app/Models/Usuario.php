<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Modelo Usuario - Caso Tech Solutions (Unidad 2).
 *
 * Extiende Authenticatable, la clase base de Laravel para modelos que
 * participan del sistema de autenticacion. Eso permite usar Auth::attempt(),
 * Auth::user() y el middleware "auth" sobre este modelo.
 *
 * El enunciado define los campos en espanol (Nombre, Correo, Clave), por lo
 * que se sobrescribe getAuthPassword() para indicarle al guard de Laravel que
 * la contrasena cifrada vive en la columna "clave" y no en la columna
 * "password" que usa por convencion.
 */
class Usuario extends Authenticatable
{
    /** Tabla asociada al modelo. */
    protected $table = 'usuarios';

    /** Campos asignables masivamente. */
    protected $fillable = [
        'nombre',
        'correo',
        'clave',
    ];

    /** Campos ocultos al serializar el modelo (nunca se exponen). */
    protected $hidden = [
        'clave',
        'remember_token',
    ];

    /**
     * Indica al guard de autenticacion cual es la columna que almacena la
     * contrasena cifrada. Sin esto, Laravel buscaria una columna "password".
     */
    public function getAuthPassword(): string
    {
        return $this->clave;
    }

    /**
     * Relacion uno a muchos: un usuario puede haber creado muchos proyectos.
     * La llave foranea es created_by en la tabla proyectos.
     */
    public function proyectos(): HasMany
    {
        return $this->hasMany(Proyecto::class, 'created_by');
    }
}
