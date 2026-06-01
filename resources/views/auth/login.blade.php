<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - Sistema de Gestión Gastronómica</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="family">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f3f4f6;
            height: 100vh;
            margin: 0;
            overflow: hidden;
        }
        .split-container {
            height: 100vh;
            display: flex;
        }
        /* Lado de la Imagen */
        .image-side {
            background: linear-gradient(135deg, rgba(0, 0, 0, 0.75), rgba(26, 26, 26, 0.45)), 
                        url('https://images.unsplash.com/photo-1555396273-367ea4eb4db5?q=80&w=1200&auto=format&fit=crop');
            background-size: cover;
            background-position: center;
            width: 55%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 4rem;
            color: #ffffff;
        }
        /* Lado del Formulario */
        .form-side {
            width: 45%;
            background-color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 3rem;
            box-shadow: -10px 0 30px rgba(0,0,0,0.03);
            z-index: 2;
        }
        .login-box {
            width: 100%;
            max-width: 420px;
        }
        .form-control {
            padding: 0.75rem 1rem 0.75rem 2.75rem;
            border-radius: 10px;
            border: 1px solid #e5e7eb;
            background-color: #f9fafb;
            transition: all 0.2s ease;
        }
        .form-control:focus {
            background-color: #ffffff;
            border-color: #111827;
            box-shadow: 0 0 0 4px rgba(17, 24, 39, 0.08);
            color: #111827;
        }
        .input-group-custom {
            position: relative;
        }
        .input-group-custom i {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: #9ca3af;
            z-index: 4;
            transition: color 0.2s;
        }
        .form-control:focus + i {
            color: #111827;
        }
        .btn-submit {
            background-color: #111827;
            color: #ffffff;
            border: none;
            padding: 0.8rem;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.2s ease;
        }
        .btn-submit:hover {
            background-color: #1f2937;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(17, 24, 39, 0.15);
        }
        .badge-demo {
            background-color: #f3f4f6;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 0.75rem;
        }

        /* Responsive para laptops chicas o tablets */
        @media (max-width: 992px) {
            .image-side { display: none; }
            .form-side { width: 100%; padding: 2rem; }
        }
    </style>
</head>
<body>

<div class="split-container">
    
    <div class="image-side">
        <div>
            <span class="badge bg-white text-dark px-3 py-2 rounded-pill fw-bold shadow-sm">v2.1 Premium</span>
        </div>
        <div class="mb-5">
            <h1 class="display-4 fw-bold mb-3" style="letter-spacing: -1px;">Sabor & Gestión</h1>
            <p class="fs-5 text-white-50 max-w-md">Control integral de pedidos, menús dinámicos y experiencias gastronómicas excepcionales en tiempo real.</p>
        </div>
        <div class="small text-white-50">
            &copy; 2026 Sistema de Gestión de Restaurantes. Todos los derechos reservados.
        </div>
    </div>

    <div class="form-side">
        <div class="login-box">
            
            <div class="text-center text-lg-start mb-4">
                <div class="d-inline-flex align-items-center justify-content-center bg-dark text-white rounded-3 mb-3" style="width: 48px; height: 48px;">
                    <i class="fa-solid fa-utensils fs-4"></i>
                </div>
                <h2 class="fw-bold text-dark mb-1">¡Bienvenido de vuelta!</h2>
                <p class="text-muted">Por favor ingresa tus datos para acceder al sistema.</p>
            </div>

            @if(session('success'))
                <div class="alert alert-success border-0 rounded-3 d-flex align-items-center p-3 small mb-4 shadow-sm">
                    <i class="fa-solid fa-circle-check me-2 fs-5"></i>
                    <div>{{ session('success') }}</div>
                </div>
            @endif

            @if($errors->has('failed'))
                <div class="alert alert-danger border-0 rounded-3 d-flex align-items-center p-3 small mb-4 shadow-sm">
                    <i class="fa-solid fa-triangle-exclamation me-2 fs-5"></i>
                    <div>{{ $errors->first('failed') }}</div>
                </div>
            @endif

            <form action="{{ route('login.proceder') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="email" class="form-label small fw-bold text-secondary">Correo Corporativo</label>
                    <div class="input-group-custom">
                        <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" placeholder="nombre@restaurante.com" autocomplete="email" required>
                        <i class="fa-solid fa-envelope"></i>
                        @error('email')
                            <div class="invalid-feedback small mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-4">
                    <label for="password" class="form-label small fw-bold text-secondary">Contraseña de Acceso</label>
                    <div class="input-group-custom">
                        <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror" placeholder="••••••••" required>
                        <i class="fa-solid fa-lock"></i>
                        @error('password')
                            <div class="invalid-feedback small mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="d-grid gap-2 mb-4">
                    <button type="submit" class="btn btn-submit py-2.5">
                        Iniciar Sesión <i class="fa-solid fa-arrow-right-to-bracket ms-2 small"></i>
                    </button>
                </div>
            </form>

            <div class="badge-demo">
                <div class="fw-bold text-dark small mb-1"><i class="fa-solid fa-key me-1 text-muted"></i> Cuentas de evaluación:</div>
                <div class="row g-0 text-muted" style="font-size: 0.8rem;">
                    <div class="col-6"><strong>Admin:</strong> admin@restaurante.com</div>
                    <div class="col-6 text-end"><code>admin123</code></div>
                    <div class="col-6"><strong>Cliente:</strong> juan@correo.com</div>
                    <div class="col-6 text-end"><code>user123</code></div>
                </div>
            </div>

        </div>
    </div>

</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/js/bootstrap.bundle.min.js"></script>
</body>
</html>
