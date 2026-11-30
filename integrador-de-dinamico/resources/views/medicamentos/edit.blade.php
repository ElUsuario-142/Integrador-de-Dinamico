
@extends('layouts.app')

@section('title', 'Editar medicamento')

@section('content')

    <h1 class="mb-4">Editar medicamento</h1>

    <div class="card shadow-sm">
        <div class="card-body">

            <form action="{{ route('medicamentos.update', $medicamento) }}"
                method="POST">

                @csrf
                @method('PUT')

                @include('medicamentos.form')

                <button type="submit" class="btn btn-primary">
                    Actualizar medicamento
                </button>

                <a href="{{ route('medicamentos.index') }}" class="btn btn-secondary">
                    Cancelar
                </a>

            </form>

        </div>
    </div>

@endsection
