
@extends('layouts.app')
@section('title', 'Detalle de la receta')
@section('content')
    <h1 class="mb-4">Detalle de la receta</h1>
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            Receta N° {{ $receta->id }}
        </div>
        <div class="card-body">
            <p><strong>ID:</strong> {{ $receta->id }}</p>
            <p><strong>Paciente:</strong> {{ $receta->paciente }}</p>
            <p><strong>Médico:</strong> {{ $receta->medico }}</p>
            <p>
                <strong>Medicamento:</strong>
                <a href="{{ route('medicamentos.show', $receta->medicamento) }}">
                    {{ $receta->medicamento->nombre }}
                </a>
            </p>
            <p>
                <strong>Laboratorio:</strong>
                {{ $receta->medicamento->laboratorio }}
            </p>
            <p>
                <strong>Fecha de emisión:</strong>
                {{ $receta->fecha_emision }}
            </p>
            <p><strong>Dosis:</strong> {{ $receta->dosis }}</p>
            <p>
                <strong>Indicaciones:</strong>
                {{ $receta->indicaciones ?? 'Sin indicaciones' }}
            </p>
            <hr>
            <a href="{{ route('recetas.edit', $receta) }}"
                class="btn btn-warning">
                Editar
            </a>
            <a href="{{ route('recetas.index') }}"
                class="btn btn-secondary">
                Volver
            </a>
        </div>
    </div>
@endsection
