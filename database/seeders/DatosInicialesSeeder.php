<?php

namespace Database\Seeders;

use App\Models\Proyecto;
use App\Models\Usuario;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Seeder de datos iniciales - Caso Tech Solutions (Unidad 2).
 *
 * Carga los datos estaticos definidos en el modelo Proyecto y un usuario de
 * demostracion cuya clave se almacena cifrada con bcrypt.
 *
 * Ejecucion:
 *   php artisan db:seed --class=DatosInicialesSeeder
 */
class DatosInicialesSeeder extends Seeder
{
    public function run(): void
    {
        $usuario = Usuario::firstOrCreate(
            ['correo' => 'demo@techsolutions.cl'],
            [
                'nombre' => 'Usuario Demostracion',
                'clave'  => Hash::make('demo1234'),
            ]
        );

        Proyecto::reiniciar($usuario->id);

        $this->command->info('Usuario demo: demo@techsolutions.cl / demo1234');
        $this->command->info('Proyectos iniciales cargados: ' . Proyecto::count());
    }
}
