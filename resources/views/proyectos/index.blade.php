{{-- Vista para obtener los proyectos --}}
{{-- MODIFICADO EN LA UNIDAD 2: se agrega la columna "Creado por" (created_by) --}}
@extends('layouts.plantilla')

@section('titulo', 'Listado de proyectos')

@section('contenido')
    <h2>Listado de proyectos</h2>
    <p class="descripcion">Informacion retornada por el metodo <code>index()</code> del controlador.</p>

    <table class="tabla">
        <thead>
            <tr>
                <th>Id</th>
                <th>Nombre</th>
                <th>Fecha de inicio</th>
                <th>Estado</th>
                <th>Responsable</th>
                <th class="derecha">Monto</th>
                <th>Creado por</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($proyectos as $proyecto)
                <tr>
                    <td>{{ $proyecto['id'] }}</td>
                    <td>{{ $proyecto['nombre'] }}</td>
                    <td>{{ \Carbon\Carbon::parse($proyecto['fecha_inicio'])->format('d-m-Y') }}</td>
                    <td><span class="etiqueta">{{ $proyecto['estado'] }}</span></td>
                    <td>{{ $proyecto['responsable'] }}</td>
                    <td class="derecha">${{ number_format($proyecto['monto'], 0, ',', '.') }}</td>
                    <td>{{ $proyecto->creador?->nombre ?? 'Sin registrar' }}</td>
                    <td class="acciones">
                        <a href="{{ route('proyectos.show', $proyecto['id']) }}">Ver</a>
                        <a href="{{ route('proyectos.edit', $proyecto['id']) }}">Editar</a>
                        <a href="{{ route('proyectos.confirmar', $proyecto['id']) }}" class="peligro">Eliminar</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="vacio">No hay proyectos registrados.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <p class="total">Total de proyectos: <strong>{{ count($proyectos) }}</strong></p>

    <a class="boton" href="{{ route('proyectos.create') }}">Agregar proyecto</a>
@endsection
