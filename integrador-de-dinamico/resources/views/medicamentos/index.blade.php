
@extends('layouts.app')

@section('title', 'Medicamentos')

@section('content')

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Medicamentos</h1>

        <a href="{{ route('medicamentos.create') }}" class="btn btn-success">
            Nuevo medicamento
        </a>
    </div>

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
