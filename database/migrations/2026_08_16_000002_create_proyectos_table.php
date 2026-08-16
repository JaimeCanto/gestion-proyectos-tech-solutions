<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migracion de la tabla "proyectos".
 *
 * Los campos replican el modelo trabajado con datos estaticos en la Unidad 1
 * y se agrega created_by, llave foranea hacia usuarios.id, que registra que
 * usuario autenticado creo cada proyecto.
 *
 * Se usa nullOnDelete() para que la eliminacion de un usuario no arrastre los
 * proyectos que registro: el historico del proyecto se conserva.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('proyectos', function (Blueprint $tabla) {
            $tabla->id();
            $tabla->string('nombre', 80);
            $tabla->date('fecha_inicio');
            $tabla->string('estado', 30);
            $tabla->string('responsable', 60);
            $tabla->decimal('monto', 15, 2)->default(0);

            $tabla->foreignId('created_by')
                ->nullable()
                ->constrained('usuarios')
                ->nullOnDelete();

            $tabla->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('proyectos');
    }
};
