@extends('layouts.app')

@section('content')
<!-- Contenedor principal para la lista de proyectos -->
<div class="container">
    <h1>Proyectos</h1>
    <!-- Botón para ir al formulario de creación de proyectos -->
    <a href="{{ route('proyectos.create') }}" class="btn btn-primary mb-3">Crear Proyecto</a>
    <!-- Mensaje de éxito al crear/actualizar/eliminar -->
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    <!-- Mostrar mensaje si no hay proyectos -->
    @if($proyectos->isEmpty())
        <p>No hay proyectos registrados.</p>
    @else
    <!-- Tabla con la información de los proyectos -->
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Estado</th>
                <th>Responsable</th>
                <th>Monto</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($proyectos as $proyecto)
            <tr>
                <td>{{ $proyecto->id }}</td>
                <td>{{ $proyecto->name }}</td>
                <td>{{ $proyecto->estado }}</td>
                <td>{{ $proyecto->responsable }}</td>
                <td>{{ $proyecto->monto }}</td>
                <td>
                    <!-- Botón para ver el proyecto -->
                    <a href="{{ route('proyectos.show', $proyecto->id) }}" class="btn btn-info btn-sm">Ver</a>
                    <!-- Botón para editar el proyecto -->
                    <a href="{{ route('proyectos.edit', $proyecto->id) }}" class="btn btn-warning btn-sm">Editar</a>
                    <!-- Formulario para eliminar el proyecto -->
                    <form action="{{ route('proyectos.destroy', $proyecto->id) }}" method="POST" style="display:inline-block;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">Eliminar</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @endif
</div>
@endsection
