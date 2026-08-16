<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProyectoController;
use App\Http\Middleware\SoloInvitados;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Rutas de la aplicacion web - Caso Tech Solutions
|--------------------------------------------------------------------------
| Unidad 1: rutas del CRUD de proyectos.
| Unidad 2: se agregan las rutas de Registro e Inicio de Sesion y se protege
|           el CRUD con el middleware "auth".
*/

Route::redirect('/', '/proyectos');

/*
|--------------------------------------------------------------------------
| Rutas de autenticacion (solo accesibles sin sesion activa)
|--------------------------------------------------------------------------
*/
Route::middleware(SoloInvitados::class)->group(function () {

    // 1. Registro de Usuario
    Route::get('/registro', [AuthController::class, 'mostrarRegistro'])
        ->name('registro');
    Route::post('/registro', [AuthController::class, 'registrar'])
        ->name('registro.guardar');

    // 2. Inicio de Sesion de Usuario
    Route::get('/login', [AuthController::class, 'mostrarLogin'])
        ->name('login');
    Route::post('/login', [AuthController::class, 'iniciarSesion'])
        ->name('login.validar');
});

// Cierre de sesion (requiere sesion activa)
Route::post('/logout', [AuthController::class, 'cerrarSesion'])
    ->middleware('auth')
    ->name('logout');

/*
|--------------------------------------------------------------------------
| Rutas de proyectos - protegidas por el middleware "auth"
|--------------------------------------------------------------------------
| Un visitante sin sesion es redirigido automaticamente a la ruta "login".
*/
Route::middleware('auth')->group(function () {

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
});
