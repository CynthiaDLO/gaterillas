@extends('cliente.layouts.cliente')

@section('title','Detalle de pedido')

@section('content')
<div class="container-fluid p-3 p-lg-4">

    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
        <div>
            <div class="text-muted small">Detalle</div>
            <h1 class="h4 mb-0" style="font-weight:900;">Pedido #{{ $pedido->id }}</h1>
            <div class="text-muted small">
                {{ optional($pedido->created_at)->format('d/m/Y • h:i a') }}
                @if(!empty($pedido->sucursal))
                • {{ $pedido->sucursal }}
                @endif
            </div>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('cliente.pedidos.index') }}" class="btn btn-outline-dark rounded-pill">
                <i class="bi bi-arrow-left me-1"></i> Volver
            </a>

            <form method="POST" action="{{ route('cliente.pedidos.reordenar', $pedido) }}">
                @csrf
                <button class="btn rounded-pill text-white"
                    style="background:#c51f2a;border-color:#c51f2a;">
                    <i class="bi bi-arrow-repeat me-1"></i> Volver a comprar
                </button>
            </form>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-12 col-lg-8">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <div class="h5 mb-3" style="font-weight:900;">Productos</div>

                    @forelse($pedido->items as $it)
                    @php
                    $img = $it->variante?->producto?->imagen ? asset($it->variante->producto->imagen) : asset('img/placeholder-food.jpg');
                    @endphp

                    <div class="d-flex gap-3 align-items-start py-3 border-bottom">
                        <div class="rounded-3 overflow-hidden bg-light" style="width:72px;height:72px;flex:0 0 auto;">
                            <img src="{{ $img }}" class="w-100 h-100" style="object-fit:cover;"
                                onerror="this.src='{{ asset('img/placeholder-food.jpg') }}'">
                        </div>

                        <div class="flex-grow-1">
                            <div class="fw-semibold">{{ $it->nombre_producto }}</div>
                            <div class="text-muted small">
                                ${{ number_format((float)$it->precio_unitario, 2) }} c/u
                            </div>

                            <div class="d-flex align-items-center justify-content-between mt-2">
                                <div class="badge rounded-pill text-bg-light text-dark">
                                    Cantidad: {{ (int)$it->cantidad }}
                                </div>
                                <div class="fw-bold">
                                    ${{ number_format(((float)$it->precio_unitario) * (int)$it->cantidad, 2) }}
                                </div>
                            </div>

                            @if($it->variante && (!$it->variante->activo || !$it->variante->producto || !$it->variante->producto->activo))
                            <div class="text-danger small mt-2">
                                <i class="bi bi-exclamation-triangle me-1"></i>
                                Este producto ya no está disponible, se omitirá al reordenar.
                            </div>
                            @endif
                        </div>
                    </div>
                    @empty
                    <div class="text-muted">Este pedido no tiene items.</div>
                    @endforelse

                </div>
            </div>
        </div>

        <div class="col-12 col-lg-4">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <div class="h5 mb-3" style="font-weight:900;">Resumen</div>

                    <div class="d-flex justify-content-between">
                        <span class="text-muted">Total</span>
                        <span class="fw-bold">${{ number_format((float)$pedido->total, 2) }}</span>
                    </div>

                    @if(!is_null($pedido->propina))
                    <div class="d-flex justify-content-between mt-2">
                        <span class="text-muted">Propina</span>
                        <span class="fw-semibold">${{ number_format((float)$pedido->propina, 2) }}</span>
                    </div>
                    @endif

                    <hr>

                    <div class="text-muted small">
                        <div><i class="bi bi-info-circle me-1"></i> Estado: <span class="fw-semibold">{{ $pedido->estado }}</span></div>
                        @if(!empty($pedido->metodo_pago))
                        <div class="mt-1"><i class="bi bi-credit-card me-1"></i> Método: <span class="fw-semibold">{{ $pedido->metodo_pago }}</span></div>
                        @endif
                        @if(!empty($pedido->direccion))
                        <div class="mt-1"><i class="bi bi-geo-alt me-1"></i> Dirección: <span class="fw-semibold">{{ $pedido->direccion }}</span></div>
                        @endif
                        @if(!empty($pedido->telefono))
                        <div class="mt-1"><i class="bi bi-telephone me-1"></i> Tel: <span class="fw-semibold">{{ $pedido->telefono }}</span></div>
                        @endif
                    </div>

                </div>
            </div>
        </div>
    </div>

</div>
@endsection