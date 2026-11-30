
@extends('layouts.app')
@section('title', 'Recetas')
@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Recetas</h1>

        <a href="{{ route('recetas.create') }}" class="btn btn-success">
            Nueva receta
        </a>
    </div>
    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Paciente</th>
                            <th>Médico</th>
                            <th>Medicamento</th>
                            <th>Fecha de emisión</th>
                            <th>Dosis</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recetas as $receta)
                            <tr>
                                <td>{{ $receta->id }}</td>
                                <td>{{ $receta->paciente }}</td>
                                <td>{{ $receta->medico }}</td>
                                <td>{{ $receta->medicamento->nombre }}</td>
                                <td>{{ $receta->fecha_emision }}</td>
                                <td>{{ $receta->dosis }}</td>
                                <td>
                                    <div class="d-flex gap-2">

                                        <a href="{{ route('recetas.show', $receta) }}"
                                            class="btn btn-info btn-sm">
                                            Ver
                                        </a>

                                        <a href="{{ route('recetas.edit', $receta) }}"
                                            class="btn btn-warning btn-sm">
                                            Editar
                                        </a>

                                        <form action="{{ route('recetas.destroy', $receta) }}"
                                            method="POST"
                                            onsubmit="return confirm('¿Seguro que desea eliminar esta receta?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn btn-danger btn-sm">
                                                Eliminar
                                            </button>

                                        </form>

                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center">
                                    No hay recetas registradas.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>
            {{ $recetas->links('pagination::bootstrap-5') }}
        </div>
    </div>
@endsection
