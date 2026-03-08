@extends('cliente.layouts.cliente')

@section('title','Mis pedidos')

@section('content')
<div class="container-fluid p-3 p-lg-4">

    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
        <div>
            <h1 class="h3 mb-0" style="font-weight:900;">Mis pedidos</h1>
            <div class="text-muted">Historial de compras y reorden rápido.</div>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('cliente.pedidos.index') }}"
                class="btn btn-outline-dark rounded-pill {{ empty($estado) ? 'active' : '' }}">
                Todos
            </a>
            <a href="{{ route('cliente.pedidos.index', ['estado' => 'completado']) }}"
                class="btn btn-outline-dark rounded-pill {{ $estado==='completado' ? 'active' : '' }}">
                Completados
            </a>
            <a href="{{ route('cliente.pedidos.index', ['estado' => 'pendiente']) }}"
                class="btn btn-outline-dark rounded-pill {{ $estado==='pendiente' ? 'active' : '' }}">
                Pendientes
            </a>
        </div>
    </div>

    @if($pedidos->count() === 0)
    <div class="alert alert-secondary rounded-4">
        Aún no tienes pedidos. Ve al <a href="{{ route('public.menu') }}" class="fw-semibold">menú</a> para ordenar.
    </div>
    @endif

    <div class="row g-3">
        @foreach($pedidos as $p)
        @php
        $badge = 'secondary';
        if ($p->estado === 'completado') $badge = 'success';
        elseif (in_array($p->estado, ['pendiente','preparando','en_camino'])) $badge = 'warning';
        elseif (in_array($p->estado, ['cancelado','rechazado'])) $badge = 'danger';
        @endphp

        <div class="col-12 col-lg-6">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">

                    <div class="d-flex justify-content-between align-items-start gap-2">
                        <div>
                            <div class="text-muted small">Pedido</div>
                            <div class="h5 mb-0" style="font-weight:900;">#{{ $p->id }}</div>
                            <div class="text-muted small">
                                {{ optional($p->created_at)->format('d/m/Y • h:i a') }}
                                @if(!empty($p->sucursal))
                                • {{ $p->sucursal }}
                                @endif
                            </div>
                        </div>

                        <div class="text-end">
                            <span class="badge text-bg-{{ $badge }} rounded-pill text-uppercase">
                                {{ $p->estado }}
                            </span>
                            <div class="mt-2 fw-bold" style="font-size:1.2rem;">
                                ${{ number_format((float)$p->total, 2) }}
                            </div>
                            <div class="text-muted small">
                                {{ (int)($p->items_count ?? 0) }} artículo(s)
                            </div>
                        </div>
                    </div>

                    <hr class="my-3">

                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('cliente.pedidos.show', $p) }}"
                            class="btn btn-outline-dark rounded-pill">
                            <i class="bi bi-receipt me-1"></i> Ver detalle
                        </a>

                        <form method="POST" action="{{ route('cliente.pedidos.reordenar', $p) }}">
                            @csrf
                            <button class="btn rounded-pill text-white"
                                style="background:#c51f2a;border-color:#c51f2a;">
                                <i class="bi bi-arrow-repeat me-1"></i> Volver a comprar
                            </button>
                        </form>

                        <a href="{{ route('public.menu') }}" class="btn btn-outline-secondary rounded-pill ms-auto">
                            <i class="bi bi-grid-3x3-gap me-1"></i> Ir al menú
                        </a>
                    </div>

                    @if(!empty($p->metodo_pago))
                    <div class="text-muted small mt-3">
                        <i class="bi bi-credit-card me-1"></i> Método: {{ $p->metodo_pago }}
                    </div>
                    @endif

                </div>
            </div>
        </div>
        @endforeach
    </div>

    <div class="mt-3">
        {{ $pedidos->links() }}
    </div>
</div>
@endsection