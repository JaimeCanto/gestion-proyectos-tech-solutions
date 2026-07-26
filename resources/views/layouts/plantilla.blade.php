<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('titulo', 'Gestion de Proyectos') | Tech Solutions</title>
    <link rel="stylesheet" href="{{ asset('css/estilos.css') }}">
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
        <a href="{{ route('proyectos.index') }}">Listado de proyectos</a>
        <a href="{{ route('proyectos.create') }}">Agregar proyecto</a>
        <a href="{{ route('proyectos.reiniciar') }}" class="secundario">Restaurar datos iniciales</a>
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
        Desarrollo de Software Web I (IF204IINF) &mdash; Unidad 1: Introduccion a los frameworks modernos
    </footer>
</body>
</html>
