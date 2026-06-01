@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold m-0 text-dark">Platos Registrados</h2>
        <p class="text-muted m-0">Administra las fotos, precios y disponibilidad de la carta digital.</p>
    </div>
    <a href="{{ route('admin.platos.create') }}" class="btn btn-dark fw-bold rounded-3 px-4" style="background-color: #0f172a;">
        <i class="fa-solid fa-plus me-1"></i> Nuevo Plato
    </a>
</div>

<div class="card border-0 shadow-sm rounded-4 p-3 bg-white mb-4">
    <form action="{{ route('admin.platos.index') }}" method="GET" class="row g-2 align-items-center">
        <div class="col-md-5">
            <div class="input-group">
                <span class="input-group-text bg-light border-end-0"><i class="fa-solid fa-magnifying-glass text-muted"></i></span>
                <input type="text" name="buscar" class="form-control bg-light border-start-0" placeholder="Buscar por nombre del plato..." value="{{ request('buscar') }}">
            </div>
        </div>
        <div class="col-md-4">
            <select name="categoria_id" class="form-select bg-light">
                <option value="">-- Filtrar por Categoría --</option>
                @foreach($categorias as $cat)
                    <option value="{{ $cat->id }}" {{ request('categoria_id') == $cat->id ? 'selected' : '' }}>{{ $cat->nombre }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-dark w-100 rounded-3 fw-bold" style="background-color: #0f172a;">Filtrar</button>
            <a href="{{ route('admin.platos.index') }}" class="btn btn-light w-100 rounded-3 text-secondary border">Limpiar</a>
        </div>
    </form>
</div>

<div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr class="text-muted small text-uppercase">
                    <th>Foto</th>
                    <th>Nombre</th>
                    <th>Categoría</th>
                    <th>Precio</th>
                    <th>Estado</th>
                    <th class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($platos as $plato)
                <tr>
                    <td>
                        @if($plato->foto)
                            <img src="{{ asset('storage/platos/' . $plato->foto) }}" class="rounded-3" style="width: 60px; height: 50px; object-fit: cover;">
                        @else
                            <div class="bg-light rounded-3 d-flex align-items-center justify-content-center" style="width: 60px; height: 50px;"><i class="fa-solid fa-image text-muted"></i></div>
                        @endif
                    </td>
                    <td><span class="fw-bold text-dark">{{ $plato->nombre }}</span></td>
                    <td><span class="badge bg-secondary px-2 py-1 rounded-pill">{{ $plato->categoria->nombre ?? 'Sin categoría' }}</span></td>
                    <td class="fw-bold text-dark">S/ {{ number_format($plato->precio, 2) }}</td>
                    <td>
                        @if($plato->disponible)
                            <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1 rounded-pill">Disponible</span>
                        @else
                            <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1 rounded-pill">Agotado</span>
                        @endif
                    </td>
                    <td class="text-end">
                        <div class="d-flex justify-content-end align-items-center gap-3">
                            <a href="{{ route('admin.platos.edit', $plato->id) }}" class="text-secondary p-0" title="Editar Platillo">
                                <i class="fa-solid fa-pen-to-square fs-5"></i>
                            </a>
                            
                            <form action="{{ route('admin.platos.destroy', $plato->id) }}" method="POST" onsubmit="return confirm('¿Seguro que deseas eliminar este plato?')" class="m-0">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-link text-danger p-0 align-top"><i class="fa-solid fa-trash-can fs-5"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-5 text-muted">No se encontraron platos con los filtros seleccionados. Pulsa en "Nuevo Plato" para registrar uno.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
