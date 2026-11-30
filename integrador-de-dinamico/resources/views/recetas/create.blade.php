
@extends('layouts.app')
@section('title', 'Nueva receta')
@section('content')
    <h1 class="mb-4">Nueva receta</h1>
    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('recetas.store') }}" method="POST">
                @csrf
                @include('recetas.form')
                <button type="submit" class="btn btn-success"
                    @disabled($medicamentos->isEmpty())>
                    Guardar receta
                </button>
                <a href="{{ route('recetas.index') }}" class="btn btn-secondary">
                    Cancelar
                </a>

            </form>

        </div>
    </div>
@endsection
