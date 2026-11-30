
<div class="mb-3">
    <label for="nombre" class="form-label">Nombre</label>

    <input type="text" name="nombre" id="nombre"
        class="form-control"
        value="{{ old('nombre', $medicamento->nombre ?? '') }}"
        maxlength="100" required>
</div>

<div class="mb-3">
    <label for="descripcion" class="form-label">Descripción</label>

    <textarea name="descripcion" id="descripcion"
        class="form-control" rows="3"
        maxlength="1000">{{ old('descripcion', $medicamento->descripcion ?? '') }}</textarea>
</div>

<div class="mb-3">
    <label for="laboratorio" class="form-label">Laboratorio</label>

    <input type="text" name="laboratorio" id="laboratorio"
        class="form-control"
        value="{{ old('laboratorio', $medicamento->laboratorio ?? '') }}"
        maxlength="100" required>
</div>

<div class="row">

    <div class="col-md-6 mb-3">
        <label for="precio" class="form-label">Precio</label>

        <input type="number" name="precio" id="precio"
            class="form-control"
            value="{{ old('precio', $medicamento->precio ?? '') }}"
            min="0" step="0.01" required>
    </div>

    <div class="col-md-6 mb-3">
        <label for="stock" class="form-label">Stock</label>

        <input type="number" name="stock" id="stock"
            class="form-control"
            value="{{ old('stock', $medicamento->stock ?? '') }}"
            min="0" step="1" required>
    </div>

</div>

<div class="mb-3">
    <label for="vencimiento" class="form-label">Fecha de vencimiento</label>

    <input type="date" name="vencimiento" id="vencimiento"
        class="form-control"
        value="{{ old('vencimiento', $medicamento->vencimiento ?? '') }}"
        required>
</div>
