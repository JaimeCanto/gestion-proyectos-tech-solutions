<?php

use App\Http\Controllers\ProyectoController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Rutas de la aplicacion web - Caso Tech Solutions
|--------------------------------------------------------------------------
| Unidad 1: Introduccion a los frameworks modernos.
| Cada ruta se enlaza con una accion especifica del controlador.
*/

Route::redirect('/', '/proyectos');

// 1. Listar todos los proyectos
Route::get('/proyectos', [ProyectoController::class, 'index'])
    ->name('proyectos.index');

// 2. Agregar proyecto
Route::post('/proyectos', [ProyectoController::class, 'store'])
    ->name('proyectos.store');

// 3. Eliminar proyecto por su id
Route::delete('/proyectos/{id}', [ProyectoController::class, 'destroy'])
    ->whereNumber('id')
    ->name('proyectos.destroy');

// 4. Actualizar proyecto por su id
Route::put('/proyectos/{id}', [ProyectoController::class, 'update'])
    ->whereNumber('id')
    ->name('proyectos.update');

// 5. Obtener un proyecto por su id
Route::get('/proyectos/{id}', [ProyectoController::class, 'show'])
    ->whereNumber('id')
    ->name('proyectos.show');

/*
| Rutas de apoyo: entregan los formularios que consumen las rutas anteriores.
| Las restricciones whereNumber evitan colisiones con /proyectos/{id}.
*/
Route::get('/proyectos/crear', [ProyectoController::class, 'create'])
    ->name('proyectos.create');

Route::get('/proyectos/{id}/editar', [ProyectoController::class, 'edit'])
    ->whereNumber('id')
    ->name('proyectos.edit');

Route::get('/proyectos/{id}/eliminar', [ProyectoController::class, 'confirmar'])
    ->whereNumber('id')
    ->name('proyectos.confirmar');

// Utilidad de demostracion: restaura los datos estaticos iniciales.
Route::get('/proyectos/reiniciar', [ProyectoController::class, 'reiniciar'])
    ->name('proyectos.reiniciar');
