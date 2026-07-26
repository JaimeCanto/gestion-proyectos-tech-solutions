{{-- Vista para actualizar un proyecto por id --}}
@extends('layouts.plantilla')

@section('titulo', 'Editar proyecto')

@section('contenido')
    <h2>Editar proyecto N&deg; {{ $proyecto['id'] }}</h2>
    <p class="descripcion">El formulario envia los datos por PUT a la ruta <code>proyectos.update</code>.</p>

    <form class="formulario" method="POST" action="{{ route('proyectos.update', $proyecto['id']) }}">
        @csrf
        @method('PUT')

        <label for="nombre">Nombre del proyecto</label>
        <input type="text" id="nombre" name="nombre" value="{{ old('nombre', $proyecto['nombre']) }}" required>

        <label for="fecha_inicio">Fecha de inicio</label>
        <input type="date" id="fecha_inicio" name="fecha_inicio" value="{{ old('fecha_inicio', $proyecto['fecha_inicio']) }}" required>

        <label for="estado">Estado</label>
        <select id="estado" name="estado" required>
            @foreach ($estados as $estado)
                <option value="{{ $estado }}" @selected(old('estado', $proyecto['estado']) === $estado)>{{ $estado }}</option>
            @endforeach
        </select>

        <label for="responsable">Responsable</label>
        <input type="text" id="responsable" name="responsable" value="{{ old('responsable', $proyecto['responsable']) }}" required>

        <label for="monto">Monto (CLP)</label>
        <input type="number" id="monto" name="monto" min="0" step="1" value="{{ old('monto', $proyecto['monto']) }}" required>

        <div class="acciones-formulario">
            <button type="submit" class="boton">Actualizar proyecto</button>
            <a href="{{ route('proyectos.show', $proyecto['id']) }}" class="boton secundario">Cancelar</a>
        </div>
    </form>
@endsection
