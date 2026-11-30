
@extends('layouts.app')

@section('title', 'Detalle del medicamento')

@section('content')

    <h1 class="mb-4">Detalle del medicamento</h1>

    <div class="card shadow-sm">

        <div class="card-header bg-primary text-white">
            {{ $medicamento->nombre }}
        </div>

        <div class="card-body">

            <p><strong>ID:</strong> {{ $medicamento->id }}</p>

            <p><strong>Nombre:</strong> {{ $medicamento->nombre }}</p>

            <p>
                <strong>Descripción:</strong>
                {{ $medicamento->descripcion ?? 'Sin descripción' }}
            </p>

            <p><strong>Laboratorio:</strong> {{ $medicamento->laboratorio }}</p>

            <p>
                <strong>Precio:</strong>
                ${{ number_format($medicamento->precio, 2, ',', '.') }}
            </p>

            <p><strong>Stock:</strong> {{ $medicamento->stock }}</p>

            <p><strong>Vencimiento:</strong> {{ $medicamento->vencimiento }}</p>

            <hr>

            <a href="{{ route('medicamentos.edit', $medicamento) }}"
                class="btn btn-warning">
                Editar
            </a>

            <a href="{{ route('medicamentos.index') }}"
                class="btn btn-secondary">
                Volver
            </a>

        </div>
    </div>

@endsection
