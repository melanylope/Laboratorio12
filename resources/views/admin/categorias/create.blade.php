<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nueva Categoría</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f9fafb; }
        .card-custom { border: none; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); }
        .form-control:focus { border-color: #111827; box-shadow: 0 0 0 4px rgba(17,24,39,0.08); }
    </style>
</head>
<body class="py-5">

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            
            <div class="mb-4">
                <a href="{{ route('admin.categorias.index') }}" class="text-decoration-none text-muted small fw-semibold">
                    <i class="fa-solid fa-arrow-left me-1"></i> Volver al listado
                </a>
            </div>

            <div class="card card-custom">
                <div class="card-body p-4 p-md-5">
                    <h3 class="fw-bold text-dark mb-1">Crear Categoría</h3>
                    <p class="text-muted small mb-4">Define un nuevo grupo para clasificar tus platillos.</p>

                    <form action="{{ route('admin.categorias.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="nombre" class="form-label small fw-bold text-secondary">Nombre de la Categoría</label>
                            <input type="text" name="nombre" id="nombre" class="form-control @error('nombre') is-invalid @enderror" value="{{ old('nombre') }}" placeholder="Ej. Carnes, Ensaladas, Pastas...">
                            @error('nombre')
                                <div class="invalid-feedback small mt-1 fw-medium">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="descripcion" class="form-label small fw-bold text-secondary">Descripción (Opcional)</label>
                            <textarea name="descripcion" id="descripcion" rows="4" class="form-control @error('descripcion') is-invalid @enderror" placeholder="Describe brevemente qué tipo de platos incluye esta sección...">{{ old('descripcion') }}</textarea>
                            @error('descripcion')
                                <div class="invalid-feedback small mt-1 fw-medium">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex gap-2 justify-content-end">
                            <a href="{{ route('admin.categorias.index') }}" class="btn btn-light border px-4 fw-medium">Cancelar</a>
                            <button type="submit" class="btn btn-dark px-4 fw-medium" style="background-color: #111827;">Guardar Categoría</button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>

</body>
</html>
