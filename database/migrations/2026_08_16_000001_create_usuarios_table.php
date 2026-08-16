<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migracion de la tabla "usuarios".
 *
 * Los campos corresponden exactamente al modelo Usuario solicitado en el
 * enunciado: Id, Nombre, Correo (identificador unico) y Clave.
 *
 * La columna "clave" se dimensiona en 255 caracteres porque no almacena la
 * contrasena en texto plano, sino el hash bcrypt generado por Hash::make(),
 * que ocupa 60 caracteres y puede crecer si se cambia el algoritmo.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('usuarios', function (Blueprint $tabla) {
            $tabla->id();
            $tabla->string('nombre', 80);
            $tabla->string('correo', 120)->unique();   // Identificador unico
            $tabla->string('clave');                   // Hash bcrypt
            $tabla->rememberToken();
            $tabla->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('usuarios');
    }
};
