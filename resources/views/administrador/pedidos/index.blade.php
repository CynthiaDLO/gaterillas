@extends('administrador.layouts.app')

@section('title','Pedidos')

@section('content')
<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
    <div>
        <h1 class="h3 mb-1 text-uppercase" style="font-weight:900;">Pedidos</h1>
        <div class="text-muted">Gestión de pedidos, filtros y estados.</div>
    </div>

    <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-dark rounded-pill">
        <i class="bi bi-arrow-left"></i> Panel
    </a>
</div>

<div class="card border-0 shadow-sm rounded-4 mb-3">
    <div class="card-body">
        <form class="row g-2 align-items-end" method="GET" action="{{ route('admin.pedidos.index') }}">
            <div class="col-12 col-md-3">
                <label class="form-label small text-muted">Buscar (id, cliente, email, teléfono)</label>
                <input type="text" name="buscar" value="{{ request('buscar') }}" class="form-control rounded-pill" placeholder="Ej. 12, Juan, correo...">
            </div>

            <div class="col-6 col-md-2">
                <label class="form-label small text-muted">Estado</label>
                <select name="estado" class="form-select rounded-pill">
                    <option value="">Todos</option>
                    @foreach(['recibido'=>'Recibido','en_preparacion'=>'En preparación','listo_para_recoger'=>'Listo','entregado'=>'Entregado','cancelado'=>'Cancelado','completado'=>'Completado'] as $k=>$v)
                    <option value="{{ $k }}" @selected(request('estado')===$k)>{{ $v }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-6 col-md-2">
                <label class="form-label small text-muted">Prioridad</label>
                <select name="prioridad" class="form-select rounded-pill">
                    <option value="">Todas</option>
                    <option value="normal" @selected(request('prioridad')==='normal' )>Normal</option>
                    <option value="alta" @selected(request('prioridad')==='alta' )>Alta</option>
                </select>
            </div>

            <div class="col-6 col-md-2">
                <label class="form-label small text-muted">Sucursal</label>
                <select name="sucursal_id" class="form-select rounded-pill">
                    <option value="">Todas</option>
                    @foreach($sucursales as $s)
                    <option value="{{ $s->id }}" @selected((string)request('sucursal_id')===(string)$s->id)>{{ $s->nombre }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-6 col-md-2">
                <label class="form-label small text-muted">Pago</label>
                <select name="metodo_pago" class="form-select rounded-pill">
                    <option value="">Todos</option>
                    @foreach(['Efectivo','PayPal','Tarjeta'] as $m)
                    <option value="{{ $m }}" @selected(request('metodo_pago')===$m)>{{ $m }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-6 col-md-1">
                <label class="form-label small text-muted">Desde</label>
                <input type="date" name="desde" value="{{ request('desde') }}" class="form-control rounded-pill">
            </div>

            <div class="col-6 col-md-1">
                <label class="form-label small text-muted">Hasta</label>
                <input type="date" name="hasta" value="{{ request('hasta') }}" class="form-control rounded-pill">
            </div>

            <div class="col-12 d-flex gap-2 justify-content-end mt-2">
                <a href="{{ route('admin.pedidos.index') }}" class="btn btn-outline-dark rounded-pill">Limpiar</a>
                <button class="btn rounded-pill text-white" style="background:#c51f2a;border-color:#c51f2a;">
                    <i class="bi bi-search"></i> Filtrar
                </button>
            </div>
        </form>
    </div>
</div>

<div class="row g-3">
    @forelse($pedidos as $p)
    @php
    $estadoColor = match($p->estado) {
    'recibido' => 'secondary',
    'en_preparacion' => 'warning',
    'listo_para_recoger' => 'info',
    'entregado' => 'primary',
    'completado' => 'success',
    'cancelado' => 'danger',
    default => 'dark',
    };
    $prioridadColor = $p->prioridad === 'alta' ? 'danger' : 'dark';
    @endphp

    <div class="col-12 col-lg-6">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start gap-2">
                    <div>
                        <div class="text-muted small">Pedido #{{ $p->id }}</div>
                        <div class="fw-bold">{{ $p->user->name ?? 'Cliente' }}</div>
                        <div class="text-muted small">{{ $p->user->email ?? '' }}</div>
                    </div>

                    <div class="text-end">
                        <span class="badge rounded-pill text-bg-{{ $estadoColor }}">{{ str_replace('_',' ', $p->estado) }}</span>
                        <span class="badge rounded-pill text-bg-{{ $prioridadColor }}">{{ strtoupper($p->prioridad ?? 'normal') }}</span>
                        <div class="mt-2 fw-bold" style="font-size:1.1rem;">
                            ${{ number_format(($p->total ?? 0) + ($p->propina ?? 0), 2) }}
                        </div>
                        <div class="text-muted small">Total + propina</div>
                    </div>
                </div>

                <hr>

                <div class="row g-2 small">
                    <div class="col-12 col-md-6">
                        <div class="text-muted">Sucursal</div>
                        <div class="fw-semibold">{{ $p->sucursal->nombre ?? '—' }}</div>
                    </div>
                    <div class="col-12 col-md-6">
                        <div class="text-muted">Pago</div>
                        <div class="fw-semibold">{{ $p->metodo_pago ?? '—' }}</div>
                    </div>
                    <div class="col-12 col-md-6">
                        <div class="text-muted">Teléfono</div>
                        <div class="fw-semibold">{{ $p->telefono ?? '—' }}</div>
                    </div>
                    <div class="col-12 col-md-6">
                        <div class="text-muted">Fecha</div>
                        <div class="fw-semibold">{{ $p->created_at?->format('d/m/Y H:i') }}</div>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-3">
                    <a class="btn btn-outline-dark rounded-pill btn-sm" href="{{ route('admin.pedidos.edit', $p) }}">
                        <i class="bi bi-pencil-square"></i> Editar
                    </a>
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12">
        <div class="alert alert-light border rounded-4 shadow-sm">
            No hay pedidos todavía.
        </div>
    </div>
    @endforelse
</div>

<div class="mt-3">
    {{ $pedidos->links() }}
</div>
@endsection