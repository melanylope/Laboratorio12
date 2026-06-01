<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menú - Sabor & Gestión</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8fafc; }
        .card-plato img { height: 200px; object-fit: cover; width: 100%; }
    </style>
</head>
<body class="pb-5">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand fw-bold text-warning" href="{{ route('cliente.catalogo') }}"><i class="fa-solid fa-utensils me-2"></i>SABOR & GESTIÓN</a>
            <div class="d-flex align-items-center ms-auto">
                <a href="{{ route('perfil.ver') }}" class="text-white text-decoration-none me-3"><i class="fa-regular fa-user me-1"></i> Mi Perfil</a>
                <a href="{{ route('carrito.ver') }}" class="btn btn-warning position-relative me-3 rounded-pill px-3">
                    <i class="fa-solid fa-cart-shopping"></i> Pedido
                    @if(session('carrito') && count(session('carrito')) > 0)
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">{{ count(session('carrito')) }}</span>
                    @endif
                </a>
                <form action="{{ route('logout') }}" method="POST">@csrf
                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3">Salir</button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container">
        @if(session('success'))
            <div class="alert alert-success border-0 shadow-sm mb-4">{{ session('success') }}</div>
        @endif

        <div class="p-5 bg-dark text-white rounded-4 mb-5 text-center shadow-sm" style="background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('https://images.unsplash.com/photo-1555396273-367ea4eb4db5?q=80&w=1200') center/cover;">
            <h1 class="fw-bold display-5">Nuestra Carta del Día</h1>
            <p class="text-white-50">Explora las delicias de nuestra cocina preparadas en tiempo real.</p>
        </div>

        <ul class="nav nav-pills justify-content-center gap-2 mb-5" id="pills-tab" role="tablist">
            @foreach($categorias as $key => $categoria)
                <li class="nav-item">
                    <button class="nav-link fw-bold px-4 py-2 border rounded-3 {{ $key == 0 ? 'active btn-dark bg-dark text-white' : 'bg-white text-dark' }}" data-bs-toggle="pill" data-bs-target="#cat-{{ $categoria->id }}" type="button">{{ $categoria->nombre }}</button>
                </li>
            @endforeach
        </ul>

        <div class="tab-content" id="pills-tabContent">
            @foreach($categorias as $key => $categoria)
                <div class="tab-pane fade {{ $key == 0 ? 'show active' : '' }}" id="cat-{{ $categoria->id }}">
                    <div class="row g-4">
                        @forelse($categoria->platos as $plato)
                            <div class="col-md-4">
                                <div class="card h-100 card-plato border-0 shadow-sm rounded-4 overflow-hidden">
                                    @if($plato->foto)
                                        <img src="{{ asset('storage/platos/' . $plato->foto) }}" alt="{{ $plato->nombre }}">
                                    @else
                                        <div class="bg-secondary text-white d-flex align-items-center justify-content-center" style="height: 200px;">
                                            <i class="fa-solid fa-bowl-food display-4 opacity-50"></i>
                                        </div>
                                    @endif
                                    <div class="card-body p-4 d-flex flex-column">
                                        <h5 class="fw-bold text-dark mb-2">{{ $plato->nombre }}</h5>
                                        <p class="text-muted small flex-grow-1">{{ $plato->descripcion }}</p>
                                        <div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top">
                                            <span class="fs-4 fw-bold text-dark">S/ {{ number_format($plato->precio, 2) }}</span>
                                            <form action="{{ route('carrito.agregar', $plato->id) }}" method="POST">@csrf
                                                <button type="submit" class="btn btn-dark rounded-3 px-3 py-2 fw-medium"><i class="fa-solid fa-plus me-1"></i> Agregar</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-12 text-center py-5 text-muted">No hay platos disponibles en esta categoría.</div>
                        @endforelse
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/js/bootstrap.bundle.min.js"></script>
</body>
</html>