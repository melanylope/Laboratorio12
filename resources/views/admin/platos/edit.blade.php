@extends('layouts.admin')

@section('content')
<div class="row justify-content-center py-4">
    <div class="col-md-8">
        <div class="card border-0 shadow-sm rounded-4 bg-white">
            <div class="card-body p-5">
                <div class="d-flex align-items-center mb-4">
                    <div class="bg-dark text-white rounded-3 p-3 me-3" style="background-color: #0f172a !important;">
                        <i class="fa-solid fa-pen-to-square fs-4"></i>
                    </div>
                    <div>
                        <h3 class="fw-bold text-dark m-0">Editar Platillo</h3>
                        <p class="text-muted small m-0">Modifica los detalles del plato seleccionado. Si no deseas cambiar la foto, déjala en blanco.</p>
                    </div>
                </div>

                <hr class="text-muted opacity-25 mb-4">

                <form action="{{ route('admin.platos.update', $plato->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label small fw-bold text-secondary">Nombre del Platillo</label>
                        <input type="text" name="nombre" class="form-control rounded-3" value="{{ old('nombre', $plato->nombre) }}" required>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-secondary">Precio de Venta (S/)</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0 text-muted small">S/</span>
                                <input type="number" step="0.01" min="0" name="precio" class="form-control rounded-end-3" value="{{ old('precio', $plato->precio) }}" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-secondary">Categoría del Menú</label>
                            <select name="categoria_id" class="form-select rounded-3" required>
                                @foreach($categorias as $categoria)
                                    <option value="{{ $categoria->id }}" {{ $plato->categoria_id == $categoria->id ? 'selected' : '' }}>
                                        {{ $categoria->nombre }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold text-secondary">Descripción / Ingredientes</label>
                        <textarea name="descripcion" rows="3" class="form-control rounded-3" required>{{ old('descripcion', $plato->descripcion) }}</textarea>
                    </div>

                    <div class="mb-4">
                        <label class="form-label small fw-bold text-secondary">Fotografía Actual</label>
                        <div class="mb-2">
                            @if($plato->foto)
                                <img src="{{ asset('storage/platos/' . $plato->foto) }}" class="rounded shadow-sm border p-1" style="width: 120px; height: 90px; object-fit: cover;">
                            @else
                                <span class="badge bg-light text-secondary border">Sin foto registrada</span>
                            @endif
                        </div>
                        <label class="form-label small fw-bold text-secondary">Reemplazar Imagen (Opcional)</label>
                        <input type="file" name="foto" class="form-control rounded-3" accept="image/*">
                        <small class="text-muted opacity-75 d-block mt-1">Deja este campo vacío si deseas conservar la imagen actual.</small>
                    </div>

                    <div class="form-check form-switch mb-4">
                        <input class="form-check-input" type="checkbox" name="disponible" id="disponible" value="1" {{ $plato->disponible ? 'checked' : '' }}>
                        <label class="form-check-label small fw-bold text-dark" for="disponible">Platillo disponible para la venta</label>
                    </div>

                    <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                        <a href="{{ route('admin.platos.index') }}" class="btn btn-light rounded-3 px-4 text-secondary border">Cancelar</a>
                        <button type="submit" class="btn btn-dark rounded-3 px-4 fw-bold" style="background-color: #0f172a;">
                            <i class="fa-solid fa-rotate me-1"></i> Actualizar Platillo
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
