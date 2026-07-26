{{-- Vista para eliminar un proyecto por id --}}
@extends('layouts.plantilla')

@section('titulo', 'Eliminar proyecto')

@section('contenido')
    <h2>Eliminar proyecto N&deg; {{ $proyecto['id'] }}</h2>

    <div class="alerta advertencia">
        Esta accion eliminara el proyecto de forma permanente. Confirme para continuar.
    </div>

    <dl class="detalle">
        <dt>Nombre</dt>
        <dd>{{ $proyecto['nombre'] }}</dd>

        <dt>Responsable</dt>
        <dd>{{ $proyecto['responsable'] }}</dd>

        <dt>Monto</dt>
        <dd>${{ number_format($proyecto['monto'], 0, ',', '.') }}</dd>
    </dl>

    <form method="POST" action="{{ route('proyectos.destroy', $proyecto['id']) }}">
        @csrf
        @method('DELETE')

        <div class="acciones-formulario">
            <button type="submit" class="boton peligro">Confirmar eliminacion</button>
            <a href="{{ route('proyectos.index') }}" class="boton secundario">Cancelar</a>
        </div>
    </form>
@endsection
