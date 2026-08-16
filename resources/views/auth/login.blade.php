{{-- Vista de Inicio de Sesion - Unidad 2 --}}
@extends('layouts.plantilla')

@section('titulo', 'Inicio de sesion')

@section('contenido')
    <div class="tarjeta-auth">
        <h2>Inicio de sesion</h2>
        <p class="descripcion">
            Ingrese sus credenciales. El controlador <code>AuthController@iniciarSesion</code>
            verifica la clave contra el hash almacenado en la base de datos.
        </p>

        <form class="formulario" method="POST" action="{{ route('login.validar') }}">
            @csrf

            <label for="correo">Correo electronico</label>
            <input type="email" id="correo" name="correo" value="{{ old('correo') }}"
                   autocomplete="username" required autofocus>

            <label for="clave">Clave</label>
            <input type="password" id="clave" name="clave"
                   autocomplete="current-password" required>

            <label class="casilla">
                <input type="checkbox" name="recordarme" value="1">
                Mantener la sesion iniciada
            </label>

            <div class="acciones-formulario">
                <button type="submit" class="boton">Ingresar</button>
            </div>
        </form>

        <p class="pie-auth">
            &iquest;No tiene cuenta?
            <a href="{{ route('registro') }}">Registrese aqui</a>
        </p>
    </div>
@endsection
