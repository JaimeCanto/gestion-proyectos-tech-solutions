<?php

/*
|--------------------------------------------------------------------------
| Configuracion de autenticacion - Caso Tech Solutions (Unidad 2)
|--------------------------------------------------------------------------
| MODIFICADO: el proveedor de usuarios apunta al modelo App\Models\Usuario
| (tabla "usuarios") en lugar del modelo App\Models\User que trae Laravel por
| defecto. Es el unico cambio respecto del archivo original del framework.
*/

return [

    'defaults' => [
        'guard' => env('AUTH_GUARD', 'web'),
        'passwords' => env('AUTH_PASSWORD_BROKER', 'users'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Guards de autenticacion
    |--------------------------------------------------------------------------
    | El guard "web" mantiene el estado de la sesion mediante cookies y es el
    | que utilizan el middleware "auth" y la fachada Auth.
    */

    'guards' => [
        'web' => [
            'driver'   => 'session',
            'provider' => 'users',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Proveedores de usuarios
    |--------------------------------------------------------------------------
    | El driver "eloquent" indica que las credenciales se recuperan mediante el
    | ORM. Al validar, Laravel compara la clave enviada contra el valor que
    | retorna Usuario::getAuthPassword() usando Hash::check().
    */

    'providers' => [
        'users' => [
            'driver' => 'eloquent',
            'model'  => App\Models\Usuario::class,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Restablecimiento de contrasenas
    |--------------------------------------------------------------------------
    | No se utiliza en esta unidad, se conserva la configuracion por defecto.
    */

    'passwords' => [
        'users' => [
            'provider' => 'users',
            'table'    => 'password_reset_tokens',
            'expire'   => 60,
            'throttle' => 60,
        ],
    ],

    'password_timeout' => env('AUTH_PASSWORD_TIMEOUT', 10800),

];
