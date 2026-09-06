<?php

use App\Http\Controllers\Api\ProyectoApiController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Rutas de la API - Caso Tech Solutions (Unidad 3)
|--------------------------------------------------------------------------
| Estas rutas reciben automaticamente el prefijo "api", por lo que la URL
| final es /api/proyectos. Se declaran de forma explicita (en lugar de usar
| Route::apiResource) para poder aplicar whereNumber sobre el parametro y
| mantener a la vista la correspondencia entre cada metodo HTTP y su accion.
|
| Las rutas web de la Unidad 2 no se modifican: la aplicacion Blade y esta
| API conviven sobre el mismo modelo Proyecto.
*/

// 1. Crear un proyecto            -> 201 Created
Route::post('/proyectos', [ProyectoApiController::class, 'store']);

// 2. Listar todos los proyectos   -> 200 OK (arreglo vacio si no hay datos)
Route::get('/proyectos', [ProyectoApiController::class, 'index']);

// 3. Obtener un proyecto por id   -> 200 OK / 404 Not Found
Route::get('/proyectos/{id}', [ProyectoApiController::class, 'show'])
    ->whereNumber('id');

// 4. Actualizar un proyecto       -> 200 OK / 404 Not Found
Route::match(['put', 'patch'], '/proyectos/{id}', [ProyectoApiController::class, 'update'])
    ->whereNumber('id');

// 5. Eliminar un proyecto         -> 204 No Content / 404 Not Found
Route::delete('/proyectos/{id}', [ProyectoApiController::class, 'destroy'])
    ->whereNumber('id');
