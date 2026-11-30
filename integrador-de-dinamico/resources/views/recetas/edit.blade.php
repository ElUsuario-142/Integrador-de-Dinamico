
@extends('layouts.app')
@section('title', 'Editar receta')
@section('content')
    <h1 class="mb-4">Editar receta</h1>
    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('recetas.update', $receta) }}"
                method="POST">
                @csrf
                @method('PUT')
                @include('recetas.form')
                <button type="submit" class="btn btn-primary">
                    Actualizar receta
                </button>
                <a href="{{ route('recetas.index') }}" class="btn btn-secondary">
                    Cancelar
                </a>
            </form>
        </div>
    </div>
@endsection
