
<div class="mb-3">
    <label for="paciente" class="form-label">Paciente</label>

    <input type="text" name="paciente" id="paciente"
        class="form-control"
        value="{{ old('paciente', $receta->paciente ?? '') }}"
        maxlength="100" required>
</div>

<div class="mb-3">
    <label for="medico" class="form-label">Médico</label>

    <input type="text" name="medico" id="medico"
        class="form-control"
        value="{{ old('medico', $receta->medico ?? '') }}"
        maxlength="100" required>
</div>

<div class="mb-3">
    <label for="medicamento_id" class="form-label">Medicamento</label>

    <select name="medicamento_id" id="medicamento_id"
        class="form-select" required>

        <option value="">Seleccione un medicamento</option>

        @foreach($medicamentos as $medicamento)
            <option value="{{ $medicamento->id }}"
                @selected(old('medicamento_id', $receta->medicamento_id ?? '') == $medicamento->id)>

                {{ $medicamento->nombre }} - {{ $medicamento->laboratorio }}

            </option>
        @endforeach

    </select>

    @if($medicamentos->isEmpty())
        <div class="form-text text-danger">
            No hay medicamentos registrados.
            Primero debe crear un medicamento.
        </div>
    @endif
</div>

<div class="mb-3">
    <label for="fecha_emision" class="form-label">Fecha de emisión</label>

    <input type="date" name="fecha_emision" id="fecha_emision"
        class="form-control"
        value="{{ old('fecha_emision', $receta->fecha_emision ?? date('Y-m-d')) }}"
        max="{{ date('Y-m-d') }}" required>
</div>

<div class="mb-3">
    <label for="dosis" class="form-label">Dosis</label>

    <input type="text" name="dosis" id="dosis"
        class="form-control"
        value="{{ old('dosis', $receta->dosis ?? '') }}"
        maxlength="150" required>
</div>

<div class="mb-3">
    <label for="indicaciones" class="form-label">Indicaciones</label>

    <textarea name="indicaciones" id="indicaciones"
        class="form-control" rows="4"
        maxlength="1000">{{ old('indicaciones', $receta->indicaciones ?? '') }}</textarea>
</div>
