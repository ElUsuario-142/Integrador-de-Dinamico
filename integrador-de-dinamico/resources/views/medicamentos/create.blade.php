
@extends('layouts.app')

@section('title', 'Nuevo medicamento')

@section('content')

    <h1 class="mb-4">Nuevo medicamento</h1>

    <div class="card shadow-sm">
        <div class="card-body">

            <form action="{{ route('medicamentos.store') }}" method="POST">

                @csrf

                @include('medicamentos.form')

                <button type="submit" class="btn btn-success">
                    Guardar medicamento
                </button>

                <a href="{{ route('medicamentos.index') }}" class="btn btn-secondary">
                    Cancelar
                </a>

            </form>

        </div>
    </div>

@endsection
