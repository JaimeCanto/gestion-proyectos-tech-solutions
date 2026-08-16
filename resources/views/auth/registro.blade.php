{{-- Vista de Registro de Usuario - Unidad 2 --}}
@extends('layouts.plantilla')

@section('titulo', 'Registro de usuario')

@section('contenido')
    <div class="tarjeta-auth">
        <h2>Registro de usuario</h2>
        <p class="descripcion">
            Los datos se envian por POST a <code>AuthController@registrar</code>, que
            aplica <code>Hash::make()</code> a la clave antes de almacenarla.
        </p>

        <form class="formulario" method="POST" action="{{ route('registro.guardar') }}">
            @csrf

            <label for="nombre">Nombre completo</label>
            <input type="text" id="nombre" name="nombre" value="{{ old('nombre') }}"
                   maxlength="80" required autofocus>

            <label for="correo">Correo electronico</label>
            <input type="email" id="correo" name="correo" value="{{ old('correo') }}"
                   maxlength="120" autocomplete="username" required>
            <small class="ayuda">Sera su identificador unico dentro del sistema.</small>

            <label for="clave">Clave</label>
            <input type="password" id="clave" name="clave"
                   autocomplete="new-password" minlength="8" required>
            <small class="ayuda">Minimo 8 caracteres. Se almacena cifrada con bcrypt.</small>

            <label for="clave_confirmation">Repetir clave</label>
            <input type="password" id="clave_confirmation" name="clave_confirmation"
                   autocomplete="new-password" minlength="8" required>

            <div class="acciones-formulario">
                <button type="submit" class="boton">Crear cuenta</button>
            </div>
        </form>

        <p class="pie-auth">
            &iquest;Ya tiene cuenta?
            <a href="{{ route('login') }}">Inicie sesion</a>
        </p>
    </div>
@endsection
