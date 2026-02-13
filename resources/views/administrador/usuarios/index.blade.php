@extends('administrador.layouts.app')

@section('title','Usuarios')

@section('content')
<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
    <div>
        <h1 class="h3 mb-1 text-uppercase" style="font-weight:900;">Usuarios</h1>
        <div class="text-muted">Actividad, compras, pagos y desempeño general.</div>
    </div>

    <form class="d-flex gap-2" method="GET">
        <input name="q" value="{{ $q }}" class="form-control rounded-pill" placeholder="Buscar (nombre, correo, teléfono)">
        <select name="rol" class="form-select rounded-pill" style="max-width:180px;">
            <option value="">Todos</option>
            <option value="cliente" @selected($rol==='cliente' )>Clientes</option>
            <option value="vendedor" @selected($rol==='vendedor' )>Vendedores</option>
            <option value="administrador" @selected($rol==='administrador' )>Admins</option>
        </select>
        <select name="orden" class="form-select rounded-pill" style="max-width:200px;">
            <option value="gastado" @selected($orden==='gastado' )>Ordenar: $ gastado</option>
            <option value="pedidos" @selected($orden==='pedidos' )>Ordenar: pedidos</option>
            <option value="reciente" @selected($orden==='reciente' )>Ordenar: reciente</option>
            <option value="nombre" @selected($orden==='nombre' )>Ordenar: nombre</option>
        </select>
        <button class="btn rounded-pill text-white" style="background:#c51f2a;border-color:#c51f2a;">
            <i class="bi bi-search me-1"></i> Buscar
        </button>
    </form>
</div>

<div class="row g-3 mb-3">
    <div class="col-12 col-xl-6">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <div class="text-uppercase" style="font-weight:900;">Usuarios destacados</div>
                    <span class="badge rounded-pill text-bg-dark">Top 5</span>
                </div>

                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Usuario</th>
                                <th class="text-end">Gastado</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($top as $u)
                            <tr>
                                <td class="fw-semibold">{{ $u->name }}
                                    <div class="text-muted small">{{ $u->email }}</div>
                                </td>
                                <td class="text-end fw-semibold">$ {{ number_format($u->total_gastado ?? 0, 2) }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="2" class="text-muted">Sin datos aún.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>

    <div class="col-12 col-xl-6">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <div class="text-uppercase" style="font-weight:900;">Usuarios en riesgo</div>
                    <span class="badge rounded-pill text-bg-danger">Sin compras / inactivos</span>
                </div>

                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Usuario</th>
                                <th class="text-end">Última compra</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($riesgo as $u)
                            <tr>
                                <td class="fw-semibold">{{ $u->name }}
                                    <div class="text-muted small">{{ $u->email }}</div>
                                </td>
                                <td class="text-end text-muted">
                                    {{ $u->ultima_compra ? \Carbon\Carbon::parse($u->ultima_compra)->diffForHumans() : 'Sin compras' }}
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="2" class="text-muted">Sin datos aún.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
            <div>
                <div class="text-uppercase" style="font-weight:900;">Lista de usuarios</div>
                <div class="text-muted small">Anillo de color = actividad (verde/amarillo/rojo).</div>
            </div>

            <div class="d-flex gap-2">
                <a href="{{ route('admin.usuarios.index', array_merge(request()->query(), ['estado'=>'success'])) }}" class="btn btn-outline-success rounded-pill btn-sm">Activos</a>
                <a href="{{ route('admin.usuarios.index', array_merge(request()->query(), ['estado'=>'warning'])) }}" class="btn btn-outline-warning rounded-pill btn-sm">Regulares</a>
                <a href="{{ route('admin.usuarios.index', array_merge(request()->query(), ['estado'=>'danger'])) }}" class="btn btn-outline-danger rounded-pill btn-sm">Riesgo</a>
                <a href="{{ route('admin.usuarios.index') }}" class="btn btn-outline-dark rounded-pill btn-sm">Quitar filtros</a>
            </div>
        </div>

        <div class="row g-3">
            @forelse($users as $u)
            <div class="col-12 col-md-6 col-xl-4">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-body d-flex gap-3">
                        <div class="rounded-circle d-flex align-items-center justify-content-center bg-white"
                            style="width:54px;height:54px;border:4px solid var(--bs-{{ $u->estado_badge }});">
                            <i class="bi bi-person-fill text-muted"></i>
                        </div>

                        <div class="w-100">
                            <div class="d-flex align-items-start justify-content-between gap-2">
                                <div>
                                    <div class="fw-semibold">{{ $u->name }}</div>
                                    <div class="text-muted small">{{ $u->email }}</div>
                                    @if($u->telefono)
                                    <div class="text-muted small"><i class="bi bi-telephone"></i> {{ $u->telefono }}</div>
                                    @endif
                                </div>
                                <span class="badge rounded-pill text-bg-{{ $u->estado_badge }}">{{ $u->estado_texto }}</span>
                            </div>

                            <hr class="my-2">

                            <div class="row g-2 small">
                                <div class="col-6 text-muted">Pedidos</div>
                                <div class="col-6 text-end fw-semibold">{{ (int) $u->total_pedidos }}</div>

                                <div class="col-6 text-muted">Gastado</div>
                                <div class="col-6 text-end fw-semibold">$ {{ number_format($u->total_gastado, 2) }}</div>

                                <div class="col-6 text-muted">Ticket prom.</div>
                                <div class="col-6 text-end">$ {{ number_format($u->ticket_promedio, 2) }}</div>

                                <div class="col-6 text-muted">Última compra</div>
                                <div class="col-6 text-end text-muted">
                                    {{ $u->ultima_compra ? \Carbon\Carbon::parse($u->ultima_compra)->diffForHumans() : 'Sin compras' }}
                                </div>
                            </div>

                            <div class="d-flex justify-content-end mt-3">
                                <a class="btn btn-outline-dark btn-sm rounded-pill"
                                    href="{{ route('admin.usuarios.show', $u->id) }}">
                                    <i class="bi bi-eye"></i> Ver detalle
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12">
                <div class="text-muted">No hay usuarios con esos filtros.</div>
            </div>
            @endforelse
        </div>

        <div class="mt-3">
            {{ $users->links() }}
        </div>
    </div>
</div>
@endsection