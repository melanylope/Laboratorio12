@extends('layouts.admin')

@section('content')
<div class="row justify-content-center py-4">
    <div class="col-md-8">
        <div class="card border-0 shadow-sm rounded-4 bg-white">
            <div class="card-body p-5">
                <div class="d-flex align-items-center mb-4">
                    <div class="bg-dark text-white rounded-3 p-3 me-3" style="background-color: #0f172a !important;">
                        <i class="fa-solid fa-bowl-food fs-4"></i>
                    </div>
                    <div>
                        <h3 class="fw-bold text-dark m-0">Subir Nuevo Plato</h3>
                        <p class="text-muted small m-0">Ingresa los datos y sube la imagen que verá el cliente en su carta digital.</p>
                    </div>
                </div>

                <hr class="text-muted opacity-25 mb-4">

                <form action="{{ route('admin.platos.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label small fw-bold text-secondary">Nombre del Platillo</label>
                        <input type="text" name="nombre" class="form-control rounded-3" placeholder="Ej. Lomo Saltado Criollo" required>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-secondary">Precio Regular (S/)</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0 text-muted small">S/</span>
                                <input type="number" step="0.01" min="0" name="precio" class="form-control rounded-end-3" placeholder="0.00" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-secondary">Categoría correspondiente</label>
                            <select name="categoria_id" class="form-select rounded-3" required>
                                <option value="" selected disabled>-- Seleccione --</option>
                                @foreach($categorias as $categoria)
                                    <option value="{{ $categoria->id }}">{{ $categoria->nombre }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold text-secondary">Descripción / Ingredientes del Plato</label>
                        <textarea name="descripcion" rows="3" class="form-control rounded-3" placeholder="Carne de res, cebolla, tomate, papas fritas..." required></textarea>
                    </div>

                    <div class="mb-4">
                        <label class="form-label small fw-bold text-secondary">Imagen Comercial (.jpg / .png)</label>
                        <input type="file" name="foto" class="form-control rounded-3" accept="image/*" required>
                        <small class="text-muted opacity-75 d-block mt-1">El archivo no debe superar los 2MB de peso.</small>
                    </div>

                    <div class="form-check form-switch mb-4">
                        <input class="form-check-input" type="checkbox" name="disponible" id="disponible" value="1" checked>
                        <label class="form-check-label small fw-bold text-dark" for="disponible">Publicar inmediatamente en el menú</label>
                    </div>

                    <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                        <a href="{{ route('admin.platos.index') }}" class="btn btn-light rounded-3 px-4 text-secondary border">Cancelar</a>
                        <button type="submit" class="btn btn-dark rounded-3 px-4 fw-bold" style="background-color: #0f172a;">
                            <i class="fa-solid fa-floppy-disk me-1"></i> Guardar Plato e Imagen
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection