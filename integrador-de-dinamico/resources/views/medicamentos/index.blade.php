
@extends('layouts.app')

@section('title', 'Medicamentos')

@section('content')

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Medicamentos</h1>

        <a href="{{ route('medicamentos.create') }}" class="btn btn-success">
            Nuevo medicamento
        </a>
    </div>
    <form action="{{ route('medicamentos.index') }}"
        method="GET" class="card shadow-sm mb-4">

        <div class="card-body">
            <div class="row g-3 align-items-end">

                <div class="col-md-4">
                    <label for="buscar" class="form-label">Buscar</label>
                    <input type="text" name="buscar" id="buscar"
                        class="form-control"
                        placeholder="Nombre o laboratorio"
                        value="{{ request('buscar') }}">
                </div>

                <div class="col-md-3">
                    <label for="orden" class="form-label">Ordenar por</label>
                    <select name="orden" id="orden" class="form-select">
                        <option value="nombre" @selected(request('orden', 'nombre') == 'nombre')>
                            Nombre
                        </option>
                        <option value="id" @selected(request('orden') == 'id')>
                            ID
                        </option>
                        <option value="laboratorio" @selected(request('orden') == 'laboratorio')>
                            Laboratorio
                        </option>
                        <option value="precio" @selected(request('orden') == 'precio')>
                            Precio
                        </option>
                        <option value="stock" @selected(request('orden') == 'stock')>
                            Stock
                        </option>
                        <option value="vencimiento" @selected(request('orden') == 'vencimiento')>
                            Vencimiento
                        </option>
                    </select>
                </div>

                <div class="col-md-3">
                    <label for="direccion" class="form-label">Dirección</label>
                    <select name="direccion" id="direccion" class="form-select">
                        <option value="asc" @selected(request('direccion', 'asc') == 'asc')>
                            Ascendente
                        </option>
                        <option value="desc" @selected(request('direccion') == 'desc')>
                            Descendente
                        </option>
                    </select>
                </div>
                <div class="col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        Filtrar
                    </button>
                    <a href="{{ route('medicamentos.index') }}"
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
                            <th>Nombre</th>
                            <th>Laboratorio</th>
                            <th>Precio</th>
                            <th>Stock</th>
                            <th>Vencimiento</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($medicamentos as $medicamento)
                            <tr>
                                <td>{{ $medicamento->id }}</td>
                                <td>{{ $medicamento->nombre }}</td>
                                <td>{{ $medicamento->laboratorio }}</td>
                                <td>${{ number_format($medicamento->precio, 2, ',', '.') }}</td>
                                <td>{{ $medicamento->stock }}</td>
                                <td>{{ $medicamento->vencimiento }}</td>

                                <td>
                                    <div class="d-flex gap-2">

                                        <a href="{{ route('medicamentos.show', $medicamento) }}"
                                            class="btn btn-info btn-sm">
                                            Ver
                                        </a>

                                        <a href="{{ route('medicamentos.edit', $medicamento) }}"
                                            class="btn btn-warning btn-sm">
                                            Editar
                                        </a>

                                        <form action="{{ route('medicamentos.destroy', $medicamento) }}"
                                            method="POST"
                                            onsubmit="return confirm('¿Seguro que desea eliminar este medicamento?')">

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
                                    No hay medicamentos registrados.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $medicamentos->links('pagination::bootstrap-5') }}

        </div>
    </div>

@endsection
