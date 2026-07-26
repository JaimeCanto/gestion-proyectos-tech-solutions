{{-- Vista para obtener un proyecto por id --}}
@extends('layouts.plantilla')

@section('titulo', 'Detalle del proyecto')

@section('contenido')
    <h2>Proyecto N&deg; {{ $proyecto['id'] }}</h2>
    <p class="descripcion">Registro obtenido por el metodo <code>show($id)</code> del controlador.</p>

    <dl class="detalle">
        <dt>Nombre</dt>
        <dd>{{ $proyecto['nombre'] }}</dd>

        <dt>Fecha de inicio</dt>
        <dd>{{ \Carbon\Carbon::parse($proyecto['fecha_inicio'])->format('d-m-Y') }}</dd>

        <dt>Estado</dt>
        <dd><span class="etiqueta">{{ $proyecto['estado'] }}</span></dd>

        <dt>Responsable</dt>
        <dd>{{ $proyecto['responsable'] }}</dd>

        <dt>Monto</dt>
        <dd>${{ number_format($proyecto['monto'], 0, ',', '.') }}</dd>

        <dt>Equivalente en UF</dt>
        <dd>{{ number_format($proyecto['monto'] / $uf['valor'], 2, ',', '.') }} UF</dd>
    </dl>

    <div class="acciones-formulario">
        <a href="{{ route('proyectos.edit', $proyecto['id']) }}" class="boton">Editar</a>
        <a href="{{ route('proyectos.confirmar', $proyecto['id']) }}" class="boton peligro">Eliminar</a>
        <a href="{{ route('proyectos.index') }}" class="boton secundario">Volver al listado</a>
    </div>
@endsection
