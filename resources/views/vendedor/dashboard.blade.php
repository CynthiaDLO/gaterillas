@extends('vendedor.layouts.app')

@section('title','Inicio')

@section('content')
<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
    <div>
        <h1 class="h3 mb-1 text-uppercase" style="font-weight:900;">Inicio</h1>
        <div class="text-muted">Panel del vendedor (estructura lista, sin funcionalidad por ahora).</div>
    </div>

    <div class="d-flex gap-2">
        <button class="btn btn-outline-dark rounded-pill" disabled>
            <i class="bi bi-funnel"></i> Filtros
        </button>
        <button class="btn rounded-pill text-white" style="background:#c51f2a;border-color:#c51f2a;" disabled>
            <i class="bi bi-send me-1"></i> Enviar promo
        </button>
    </div>
</div>

<div class="row g-3">
    <div class="col-12 col-md-6 col-xl-3">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body">
                <div class="text-muted small">Clientes activos</div>
                <div class="h4 mb-0" style="font-weight:900;">—</div>
                <div class="small text-muted mt-1">Placeholder</div>
            </div>
        </div>
    </div>

    <div class="col-12 col-md-6 col-xl-3">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body">
                <div class="text-muted small">Clientes en riesgo</div>
                <div class="h4 mb-0" style="font-weight:900;">—</div>
                <div class="small text-muted mt-1">Placeholder</div>
            </div>
        </div>
    </div>

    <div class="col-12 col-md-6 col-xl-3">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body">
                <div class="text-muted small">Promos enviadas</div>
                <div class="h4 mb-0" style="font-weight:900;">—</div>
                <div class="small text-muted mt-1">Placeholder</div>
            </div>
        </div>
    </div>

    <div class="col-12 col-md-6 col-xl-3">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body">
                <div class="text-muted small">Pedidos hoy</div>
                <div class="h4 mb-0" style="font-weight:900;">—</div>
                <div class="small text-muted mt-1">Placeholder</div>
            </div>
        </div>
    </div>

    <div class="col-12">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body">
                <div class="text-uppercase mb-2" style="font-weight:900;">Accesos rápidos</div>
                <div class="text-muted small mb-3">Estos botones aún no hacen nada (los conectamos después).</div>

                <div class="d-flex flex-wrap gap-2">
                    <a class="btn btn-outline-dark rounded-pill disabled" href="#">
                        <i class="bi bi-people me-1"></i> Ver clientes
                    </a>
                    <a class="btn btn-outline-dark rounded-pill disabled" href="#">
                        <i class="bi bi-chat-dots me-1"></i> Crear promoción
                    </a>
                    <a class="btn btn-outline-dark rounded-pill disabled" href="#">
                        <i class="bi bi-receipt me-1"></i> Ver pedidos
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection