<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

/**
 * Controlador de Autenticacion - Caso Tech Solutions (Unidad 2).
 *
 * Concentra las dos funciones exigidas por el enunciado:
 *
 *  1. Registro de Usuario, aplicando cifrado a la clave antes de almacenarla.
 *  2. Inicio de Sesion, validando que las credenciales sean correctas.
 *
 * Se agrega ademas el cierre de sesion, necesario para que el middleware de
 * proteccion de rutas pueda demostrarse durante la evaluacion.
 */
class AuthController extends Controller
{
    // -------------------------------------------------------------------
    // REGISTRO DE USUARIO
    // -------------------------------------------------------------------

    /** Entrega el formulario de registro. */
    public function mostrarRegistro()
    {
        return view('auth.registro');
    }

    /**
     * Registra un usuario nuevo.
     *
     * El cifrado se aplica con Hash::make(), que utiliza el algoritmo bcrypt
     * configurado por defecto en Laravel. bcrypt es una funcion de hash de un
     * solo sentido con salt automatico: la clave original nunca se almacena ni
     * puede recuperarse desde la base de datos, solo verificarse.
     */
    public function registrar(Request $request)
    {
        $datos = $request->validate([
            'nombre' => ['required', 'string', 'max:80'],
            'correo' => ['required', 'string', 'email', 'max:120', 'unique:usuarios,correo'],
            'clave'  => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'required'  => 'El campo :attribute es obligatorio.',
            'email'     => 'Debe ingresar un correo electronico valido.',
            'unique'    => 'El correo ingresado ya se encuentra registrado.',
            'min'       => 'La clave debe tener al menos 8 caracteres.',
            'confirmed' => 'La confirmacion de la clave no coincide.',
        ]);

        $usuario = Usuario::create([
            'nombre' => $datos['nombre'],
            'correo' => $datos['correo'],
            'clave'  => Hash::make($datos['clave']),   // <-- CIFRADO DE LA CLAVE
        ]);

        // Se inicia sesion automaticamente tras el registro.
        Auth::login($usuario);
        $request->session()->regenerate();

        return redirect()
            ->route('proyectos.index')
            ->with('mensaje', 'Cuenta creada correctamente. Bienvenido, ' . $usuario->nombre . '.');
    }

    // -------------------------------------------------------------------
    // INICIO DE SESION
    // -------------------------------------------------------------------

    /** Entrega el formulario de inicio de sesion. */
    public function mostrarLogin()
    {
        return view('auth.login');
    }

    /**
     * Valida las credenciales e inicia la sesion.
     *
     * Auth::attempt() busca al usuario por su correo y compara la clave
     * ingresada contra el hash almacenado usando Hash::check() internamente.
     * Nunca descifra el valor guardado: vuelve a calcular el hash y compara.
     */
    public function iniciarSesion(Request $request)
    {
        $credenciales = $request->validate([
            'correo' => ['required', 'string', 'email'],
            'clave'  => ['required', 'string'],
        ], [
            'required' => 'El campo :attribute es obligatorio.',
            'email'    => 'Debe ingresar un correo electronico valido.',
        ]);

        $intento = Auth::attempt(
            [
                'correo'   => $credenciales['correo'],
                'password' => $credenciales['clave'],   // clave en texto plano a verificar
            ],
            $request->boolean('recordarme')
        );

        if (! $intento) {
            throw ValidationException::withMessages([
                'correo' => 'Las credenciales ingresadas no son correctas.',
            ]);
        }

        // Se regenera el identificador de sesion para prevenir session fixation.
        $request->session()->regenerate();

        return redirect()
            ->intended(route('proyectos.index'))
            ->with('mensaje', 'Sesion iniciada como ' . Auth::user()->nombre . '.');
    }

    // -------------------------------------------------------------------
    // CIERRE DE SESION
    // -------------------------------------------------------------------

    /** Cierra la sesion y limpia los datos asociados. */
    public function cerrarSesion(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('mensaje', 'Sesion cerrada correctamente.');
    }
}
