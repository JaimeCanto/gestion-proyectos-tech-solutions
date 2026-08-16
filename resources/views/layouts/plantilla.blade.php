<!DOCTYPE html>
{{-- MODIFICADO EN LA UNIDAD 2: navegacion condicionada al estado de sesion --}}
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('titulo', 'Gestion de Proyectos') | Tech Solutions</title>
    <link rel="stylesheet" href="{{ asset('css/estilos.css') }}">
    <link rel="stylesheet" href="{{ asset('css/estilos-auth.css') }}">
</head>
<body>
    <header class="encabezado">
        <div class="marca">
            <span class="logo">TS</span>
            <div>
                <h1>Tech Solutions</h1>
                <p>Sistema de Gestion de Proyectos</p>
            </div>
        </div>
        <x-valor-uf :datos="$uf ?? null" />
    </header>

    <nav class="navegacion">
        @auth
            <a href="{{ route('proyectos.index') }}">Listado de proyectos</a>
            <a href="{{ route('proyectos.create') }}">Agregar proyecto</a>
            <a href="{{ route('proyectos.reiniciar') }}" class="secundario">Restaurar datos iniciales</a>

            <div class="sesion">
                <span class="sesion__usuario">
                    Sesion: <strong>{{ auth()->user()->nombre }}</strong>
                    ({{ auth()->user()->correo }})
                </span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="enlace-boton">Cerrar sesion</button>
                </form>
            </div>
        @else
            <a href="{{ route('login') }}">Inicio de sesion</a>
            <a href="{{ route('registro') }}">Registro</a>
        @endauth
    </nav>

    <main class="contenedor">
        @if (session('mensaje'))
            <div class="alerta exito">{{ session('mensaje') }}</div>
        @endif

        @if ($errors->any())
            <div class="alerta error">
                <strong>Revise los siguientes campos:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('contenido')
    </main>

    <footer class="pie">
        Desarrollo de Software Web I (IF204IINF) &mdash; Unidad 2: Base de datos y seguridad de la informacion
    </footer>
</body>
</html>
