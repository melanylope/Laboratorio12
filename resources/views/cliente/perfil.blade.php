<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Perfil - Sabor & Gestión</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-light py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="mb-4">
                    <a href="{{ route('cliente.catalogo') }}" class="text-decoration-none text-muted fw-bold"><i class="fa-solid fa-arrow-left me-1"></i> Volver al Catálogo</a>
                </div>

                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-5">
                        <h3 class="fw-bold mb-1"><i class="fa-regular fa-user-circle me-2 text-muted"></i>Mis Datos Personales</h3>
                        <p class="text-muted small mb-4">Mantén tu información y contraseñas actualizadas.</p>

                        @if(session('success'))
                            <div class="alert alert-success border-0 rounded-3 mb-4">{{ session('success') }}</div>
                        @endif

                        <form action="{{ route('perfil.actualizar') }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="mb-3">
                                <label class="form-label small fw-bold">Nombre Completo</label>
                                <input type="text" name="name" class="form-control" value="{{ Auth::user()->name }}">
                            </div>

                            <div class="mb-3">
                                <label class="form-label small fw-bold">Correo Electrónico</label>
                                <input type="email" class="form-control bg-light" value="{{ Auth::user()->email }}" readonly>
                            </div>

                            <hr class="my-4 text-muted">
                            <h5 class="fw-bold text-dark mb-3">Cambiar Contraseña (Opcional)</h5>

                            <div class="mb-3">
                                <label class="form-label small fw-bold">Contraseña Actual</label>
                                <input type="password" name="password_actual" class="form-control @error('password_actual') is-invalid @enderror">
                                @error('password_actual')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label small fw-bold">Nueva Contraseña</label>
                                <input type="password" name="password" class="form-control @error('password') is-invalid @enderror">
                                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="mb-4">
                                <label class="form-label small fw-bold">Confirmar Nueva Contraseña</label>
                                <input type="password" name="password_confirmation" class="form-control">
                            </div>

                            <button type="submit" class="btn btn-dark w-100 py-2 rounded-3 fw-bold">Guardar Cambios</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>