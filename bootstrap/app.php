<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

/*
|--------------------------------------------------------------------------
| Arranque de la aplicacion
|--------------------------------------------------------------------------
| MODIFICADO EN LA UNIDAD 3: se agrega la linea "api" dentro de withRouting.
|
| Laravel 11 y 12 no incluyen routes/api.php en una instalacion nueva, y sin
| este registro el archivo de rutas simplemente no se carga: cualquier
| llamada a /api/proyectos devolveria 404 aunque la ruta este bien escrita.
|
| ATENCION: si tu bootstrap/app.php ya tenia personalizaciones propias, no
| reemplaces el archivo completo. Agrega unicamente esta linea dentro de
| withRouting:
|
|     api: __DIR__.'/../routes/api.php',
*/

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        //
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
