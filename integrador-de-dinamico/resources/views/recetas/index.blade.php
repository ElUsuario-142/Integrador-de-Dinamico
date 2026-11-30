
@extends('layouts.app')
@section('title', 'Recetas')
@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Recetas</h1>

        <a href="{{ route('recetas.create') }}" class="btn btn-success">
            Nueva receta
        </a>
    </div>
    
<form action="{{ route('recetas.index') }}"
    method="GET" class="card shadow-sm mb-4">

    <div class="card-body">
        <div class="row g-3 align-items-end">

            <div class="col-md-4">
                <label for="buscar" class="form-label">Buscar</label>

                <input type="text" name="buscar" id="buscar"
                    class="form-control"
                    placeholder="Paciente, médico o medicamento"
                    value="{{ request('buscar') }}">
            </div>

            <div class="col-md-3">
                <label for="orden" class="form-label">Ordenar por</label>

                <select name="orden" id="orden" class="form-select">

                    <option value="fecha_emision" @selected(request('orden', 'fecha_emision') == 'fecha_emision')>
                        Fecha de emisión
                    </option>

                    <option value="id" @selected(request('orden') == 'id')>
                        ID
                    </option>

                    <option value="paciente" @selected(request('orden') == 'paciente')>
                        Paciente
                    </option>

                    <option value="medico" @selected(request('orden') == 'medico')>
                        Médico
                    </option>

                </select>
            </div>

            <div class="col-md-3">
                <label for="direccion" class="form-label">Dirección</label>

                <select name="direccion" id="direccion" class="form-select">

                    <option value="asc" @selected(request('direccion', 'desc') == 'asc')>
                        Ascendente
                    </option>

                    <option value="desc" @selected(request('direccion', 'desc') == 'desc')>
                        Descendente
                    </option>

                </select>
            </div>

            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    Filtrar
                </button>

                <a href="{{ route('recetas.index') }}"
                    class="btn btn-secondary">
                    Limpiar
                </a>
            </div>

        </div>
    </div>

</form>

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
