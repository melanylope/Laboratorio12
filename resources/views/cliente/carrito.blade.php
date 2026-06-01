<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Carrito - Sabor & Gestión</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-light pb-5">
    <div class="container py-5">
        <div class="mb-4">
            <a href="{{ route('cliente.catalogo') }}" class="text-decoration-none text-muted fw-bold"><i class="fa-solid fa-arrow-left me-1"></i> Volver a la Carta</a>
        </div>

        <h2 class="fw-bold text-dark mb-4"><i class="fa-solid fa-cart-shopping me-2 text-muted"></i>Tu Pedido Actual</h2>

        @if(session('success'))
            <div class="alert alert-success border-0 shadow-sm mb-4">{{ session('success') }}</div>
        @endif

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm rounded-4 p-4">
                    @if(session('carrito') && count(session('carrito')) > 0)
                        <div class="table-responsive">
                            <table class="table align-middle">
                                <thead>
                                    <tr class="text-muted small uppercase">
                                        <th>Plato</th>
                                        <th class="text-center" style="width: 150px;">Cantidad</th>
                                        <th>Precio</th>
                                        <th class="text-end">Subtotal</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php $total = 0; @endphp
                                    @foreach(session('carrito') as $id => $item)
                                        @php $subtotal = $item['precio'] * $item['cantidad']; $total += $subtotal; @endphp
                                        <tr>
                                            <td>
                                                <span class="fw-bold d-block text-dark">{{ $item['nombre'] }}</span>
                                                <span class="text-muted small text-truncate d-block" style="max-width: 250px;">{{ $item['descripcion'] }}</span>
                                            </td>
                                            <td>
                                                <form action="{{ route('carrito.actualizar', $id) }}" method="POST" class="d-flex align-items-center">@csrf
                                                    <input type="number" name="cantidad" value="{{ $item['cantidad'] }}" class="form-control form-control-sm text-center fw-bold rounded-2 me-2" onchange="this.form.submit()" min="1">
                                                </form>
                                            </td>
                                            <td class="fw-semibold">S/ {{ number_format($item['precio'], 2) }}</td>
                                            <td class="text-end fw-bold text-dark">S/ {{ number_format($subtotal, 2) }}</td>
                                            <td class="text-end">
                                                <form action="{{ route('carrito.eliminar', $id) }}" method="POST">@csrf
                                                    <button type="submit" class="btn btn-sm btn-link text-danger p-0"><i class="fa-solid fa-trash-can"></i></button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-5 text-muted">
                            <i class="fa-solid fa-basket-shopping display-3 opacity-25 mb-3"></i>
                            <p class="m-0">Tu carrito de compras se encuentra vacío.</p>
                        </div>
                    @endif
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card border-0 bg-dark text-white shadow-sm rounded-4 p-4">
                    <h4 class="fw-bold mb-4 text-warning">Resumen de Cuenta</h4>
                    <div class="d-flex justify-content-between fs-5 border-bottom border-secondary pb-3 mb-4">
                        <span>Total a Pagar:</span>
                        <span class="fw-bold text-warning">S/ {{ number_format($total ?? 0, 2) }}</span>
                    </div>
                    <button class="btn btn-warning w-100 py-3 rounded-3 fw-bold" {{ !session('carrito') || count(session('carrito')) == 0 ? 'disabled' : '' }} onclick="alert('Pedido enviado a cocina correctamente.')">
                        <i class="fa-solid fa-fire-burner me-2"></i>Enviar Pedido a Cocina
                    </button>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
