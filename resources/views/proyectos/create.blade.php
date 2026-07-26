{{-- Vista para crear un proyecto --}}
@extends('layouts.plantilla')

@section('titulo', 'Agregar proyecto')

@section('contenido')
    <h2>Agregar proyecto</h2>
    <p class="descripcion">El formulario envia los datos por POST a la ruta <code>proyectos.store</code>.</p>

    <form class="formulario" method="POST" action="{{ route('proyectos.store') }}">
        @csrf

        <label for="nombre">Nombre del proyecto</label>
        <input type="text" id="nombre" name="nombre" value="{{ old('nombre') }}" required>

        <label for="fecha_inicio">Fecha de inicio</label>
        <input type="date" id="fecha_inicio" name="fecha_inicio" value="{{ old('fecha_inicio') }}" required>

        <label for="estado">Estado</label>
        <select id="estado" name="estado" required>
            @foreach ($estados as $estado)
                <option value="{{ $estado }}" @selected(old('estado') === $estado)>{{ $estado }}</option>
            @endforeach
        </select>

        <label for="responsable">Responsable</label>
        <input type="text" id="responsable" name="responsable" value="{{ old('responsable') }}" required>

        <label for="monto">Monto (CLP)</label>
        <input type="number" id="monto" name="monto" min="0" step="1" value="{{ old('monto') }}" required>

        <div class="acciones-formulario">
            <button type="submit" class="boton">Guardar proyecto</button>
            <a href="{{ route('proyectos.index') }}" class="boton secundario">Cancelar</a>
        </div>
    </form>
@endsection
