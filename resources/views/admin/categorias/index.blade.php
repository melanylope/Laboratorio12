@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold text-dark m-0">Categorías de Menú</h2>
        <p class="text-muted small m-0">Organiza los grupos de comida que ofreces a tus clientes.</p>
    </div>
    <a href="{{ route('admin.categorias.create') }}" class="btn btn-dark fw-bold rounded-3 px-4" style="background-color: #0f172a;">
        <i class="fa-solid fa-plus me-2"></i>Nueva Categoría
    </a>
</div>

<div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr class="text-muted small text-uppercase">
                    <th class="ps-4 py-3" style="width: 10%">ID</th>
                    <th style="width: 30%">Nombre</th>
                    <th style="width: 40%">Descripción</th>
                    <th class="text-end pe-4" style="width: 20%">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($categorias as $categoria)
                    <tr>
                        <td class="ps-4 fw-bold text-secondary">#{{ $categoria->id }}</td>
                        <td><span class="fw-semibold text-dark">{{ $categoria->nombre }}</span></td>
                        <td class="text-muted small">{{ $categoria->descripcion ?? 'Sin descripción disponible.' }}</td>
                        <td class="text-end pe-4">
                            <div class="d-inline-flex gap-3">
                                <a href="{{ route('admin.categorias.edit', $categoria->id) }}" class="text-secondary p-0" title="Editar Categoría">
                                    <i class="fa-solid fa-pen-to-square fs-5"></i>
                                </a>
                                <form action="{{ route('admin.categorias.destroy', $categoria->id) }}" method="POST" onsubmit="return confirm('¿Estás seguro de eliminar esta categoría?');" class="m-0">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-link text-danger p-0 align-top">
                                        <i class="fa-solid fa-trash-can fs-5"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center py-5 text-muted">
                            <i class="fa-regular fa-folder-open display-6 mb-3 d-block text-black-50"></i>
                            No hay categorías registradas.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
