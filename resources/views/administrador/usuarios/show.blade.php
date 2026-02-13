@extends('administrador.layouts.app')

@section('title','Detalle de usuario')

@section('content')
<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
    <div>
        <h1 class="h3 mb-1 text-uppercase" style="font-weight:900;">Usuario</h1>
        <div class="text-muted">{{ $user->name }} • {{ $user->email }}</div>
    </div>

    <a href="{{ route('admin.usuarios.index') }}" class="btn btn-outline-dark rounded-pill">
        <i class="bi bi-arrow-left"></i> Volver
    </a>
</div>

<div class="row g-3 mb-3">
    <div class="col-12 col-xl-4">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body">
                <div class="text-uppercase mb-2" style="font-weight:900;">Resumen</div>

                <div class="row g-2 small">
                    <div class="col-6 text-muted">Rol</div>
                    <div class="col-6 text-end fw-semibold">
                        {{ $user->roles->pluck('name')->implode(', ') ?: '—' }}
                    </div>

                    <div class="col-6 text-muted">Pedidos</div>
                    <div class="col-6 text-end fw-semibold">{{ (int) ($kpis->total_pedidos ?? 0) }}</div>

                    <div class="col-6 text-muted">Gastado</div>
                    <div class="col-6 text-end fw-semibold">$ {{ number_format($kpis->total_gastado ?? 0, 2) }}</div>

                    <div class="col-6 text-muted">Última compra</div>
                    <div class="col-6 text-end text-muted">
                        {{ $kpis->ultima_compra ? \Carbon\Carbon::parse($kpis->ultima_compra)->diffForHumans() : 'Sin compras' }}
                    </div>

                    <div class="col-6 text-muted">Pago más usado</div>
                    <div class="col-6 text-end fw-semibold">{{ $metodoPago->metodo_pago ?? '—' }}</div>

                    @if(isset($user->last_login))
                    <div class="col-6 text-muted">Último login</div>
                    <div class="col-6 text-end text-muted">
                        {{ $user->last_login ? \Carbon\Carbon::parse($user->last_login)->diffForHumans() : '—' }}
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-xl-8">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <div class="text-uppercase" style="font-weight:900;">Gasto por mes</div>
                    <span class="badge rounded-pill text-bg-dark">MXN</span>
                </div>
                <div style="height:280px;">
                    <canvas id="gastoMesChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-12 col-xl-6">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body">
                <div class="text-uppercase mb-2" style="font-weight:900;">Top compras</div>
                <div class="text-muted small mb-2">Productos más comprados por este usuario.</div>

                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Producto</th>
                                <th class="text-end">Cantidad</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($topCompras as $t)
                            <tr>
                                <td class="fw-semibold">{{ $t->nombre_producto }}</td>
                                <td class="text-end">{{ (int) $t->total }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="2" class="text-muted">Sin datos todavía.</td>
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
                <div class="text-uppercase mb-2" style="font-weight:900;">Últimos pedidos</div>
                <div class="text-muted small mb-2">Historial reciente (máx 10).</div>

                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Estado</th>
                                <th class="text-end">Total</th>
                                <th class="text-end">Fecha</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($ultimosPedidos as $p)
                            <tr>
                                <td class="fw-semibold">#{{ $p->id }}</td>
                                <td>
                                    <span class="badge rounded-pill
                    @if($p->estado==='entregado' || $p->estado==='completado') text-bg-success
                    @elseif($p->estado==='cancelado') text-bg-danger
                    @else text-bg-warning @endif">
                                        {{ ucfirst($p->estado) }}
                                    </span>
                                </td>
                                <td class="text-end fw-semibold">$ {{ number_format($p->total,2) }}</td>
                                <td class="text-end text-muted">{{ $p->created_at?->diffForHumans() }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-muted">Sin pedidos aún.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const ctx = document.getElementById('gastoMesChart');

    const labels = @json($ventasPorMes - > keys() - > values());
    const data = @json($ventasPorMes - > values() - > values());

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: 'Gasto',
                data: data,
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false
        }
    });
</script>
@endpush