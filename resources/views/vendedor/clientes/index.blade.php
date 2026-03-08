@extends('vendedor.layouts.app') {{-- temporal: reutiliza el layout del admin para que se vea presentable --}}

@section('title','Clientes')

@section('content')
<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
    <div>
        <h1 class="h3 mb-1 text-uppercase" style="font-weight:900;">Clientes</h1>
        <div class="text-muted">Seguimiento de riesgo y preferencias.</div>
    </div>
    <a href="{{ route('vendedor.mensajes.index') }}" class="btn btn-outline-dark rounded-pill">
        <i class="bi bi-chat-dots"></i> Bitácora de mensajes
    </a>
</div>

<div class="card border-0 shadow-sm rounded-4 mb-3">
    <div class="card-body">
        <form class="row g-2 align-items-end" method="GET" action="{{ route('vendedor.clientes.index') }}">
            <div class="col-12 col-md-5">
                <label class="form-label small text-muted">Buscar</label>
                <input name="q" class="form-control rounded-pill" value="{{ $q }}" placeholder="Nombre, email o teléfono">
            </div>
            <div class="col-6 col-md-3">
                <label class="form-label small text-muted">Estado</label>
                <select name="estado" class="form-select rounded-pill">
                    <option value="">Todos</option>
                    <option value="success" @selected($estado==='success' )>Recurrente</option>
                    <option value="warning" @selected($estado==='warning' )>Regular</option>
                    <option value="danger" @selected($estado==='danger' )>Riesgo</option>
                </select>
            </div>
            <div class="col-6 col-md-3">
                <label class="form-label small text-muted">Orden</label>
                <select name="orden" class="form-select rounded-pill">
                    <option value="gastado" @selected($orden==='gastado' )>Más gastado</option>
                    <option value="pedidos" @selected($orden==='pedidos' )>Más pedidos</option>
                    <option value="reciente" @selected($orden==='reciente' )>Compra reciente</option>
                    <option value="nombre" @selected($orden==='nombre' )>Nombre</option>
                </select>
            </div>
            <div class="col-12 col-md-1 d-grid">
                <button class="btn rounded-pill text-white" style="background:#c51f2a;border-color:#c51f2a;">
                    Filtrar
                </button>
            </div>
        </form>
    </div>
</div>

<div class="row g-3">
    @foreach($users as $u)
    <div class="col-12 col-lg-6">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="fw-bold">{{ $u->name }}</div>
                        <div class="text-muted small">{{ $u->email }}</div>
                        <div class="text-muted small">{{ $u->telefono ?? '—' }}</div>
                    </div>
                    <div class="text-end">
                        <span class="badge rounded-pill text-bg-{{ $u->estado_badge }}">{{ $u->estado_texto }}</span>
                        <div class="small text-muted mt-2">Pedidos: <b>{{ $u->total_pedidos ?? 0 }}</b></div>
                        <div class="small text-muted">Gastado: <b>${{ number_format($u->total_gastado ?? 0,2) }}</b></div>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-3">
                    <a class="btn btn-outline-dark btn-sm rounded-pill" href="{{ route('vendedor.clientes.show',$u) }}">
                        <i class="bi bi-eye"></i> Ver cliente
                    </a>
                    <a class="btn btn-dark btn-sm rounded-pill" href="{{ route('vendedor.mensajes.create',$u) }}">
                        <i class="bi bi-send"></i> Mensajear
                    </a>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>

<div class="mt-3">{{ $users->links() }}</div>
@endsection