@extends('administrador.layouts.app')

@section('title','Panel')

@section('content')
<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
    <div>
        <h1 class="h3 mb-1 text-uppercase" style="font-weight:900;">Panel / Resumen</h1>
        <div class="text-muted">Ventas, pedidos, clientes y métricas generales.</div>
    </div>

    <div class="d-flex gap-2">
        <select class="form-select rounded-pill">
            <option>Hoy</option>
            <option>Semana</option>
            <option>Mes</option>
            <option>Año</option>
        </select>
        <button class="btn rounded-pill text-white" style="background:#c51f2a;border-color:#c51f2a;">
            <i class="bi bi-download me-1"></i> Exportar
        </button>
    </div>
</div>

{{-- KPIs --}}
<div class="row g-3 mb-3">
    <div class="col-12 col-md-6 col-xl-3">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body">
                <div class="text-muted small">Ventas (hoy)</div>
                <div class="h4 mb-0" style="font-weight:900;">
                    $ {{ number_format($ventas,2) }}
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-md-6 col-xl-3">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body">
                <div class="text-muted small">Pedidos (hoy)</div>
                <div class="h4 mb-0" style="font-weight:900;">
                    {{ $pedidos }}
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-md-6 col-xl-3">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body">
                <div class="text-muted small">Clientes recurrentes</div>
                <div class="h4 mb-0" style="font-weight:900;">
                    {{ $porcentajeRecurrentes }}%
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-md-6 col-xl-3">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body">
                <div class="text-muted small">Pago más usado</div>
                <div class="h4 mb-0" style="font-weight:900;">
                    {{ $metodoPago->metodo_pago ?? '—' }}
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">

    {{-- Gráfica ventas --}}
    <div class="col-12 col-xl-8">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body">
                <div class="text-uppercase mb-2" style="font-weight:900;">Ventas por periodo</div>
                <div style="height:320px;">
                    <canvas id="ventasChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    {{-- Donut Top Productos --}}
    <div class="col-12 col-xl-4">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body">
                <div class="text-uppercase mb-2" style="font-weight:900;">Top productos</div>
                <div style="height:320px;">
                    <canvas id="topChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    {{-- Tabla Clientes --}}
    <div class="col-12">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body">
                <div class="text-uppercase mb-3" style="font-weight:900;">Estado de clientes</div>

                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Cliente</th>
                                <th>Estado</th>
                                <th>Última compra</th>
                                <th class="text-end">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($clientes as $c)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="rounded-circle d-flex align-items-center justify-content-center bg-white"
                                            style="width:44px;height:44px;border:3px solid var(--bs-{{ $c['estado'] }});">
                                            <i class="bi bi-person-fill text-muted"></i>
                                        </div>
                                        <div>
                                            <div class="fw-semibold">{{ $c['user']->name }}</div>
                                            <div class="text-muted small">{{ $c['user']->email }}</div>
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    <span class="badge rounded-pill text-bg-{{ $c['estado'] }}">
                                        {{ ucfirst($c['nivel']) }}
                                    </span>
                                </td>

                                <td class="text-muted">
                                    {{ $c['ultimaCompra']?->diffForHumans() ?? 'Sin compras' }}
                                </td>

                                <td class="text-end">
                                    <button class="btn btn-outline-dark btn-sm rounded-pill">
                                        <i class="bi bi-eye"></i> Ver
                                    </button>
                                </td>
                            </tr>
                            @endforeach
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
    const ventasCtx = document.getElementById('ventasChart');
    const topCtx = document.getElementById('topChart');

    const ventasLabels = @json($ventasLabels);
    const ventasData = @json($ventasData);

    new Chart(ventasCtx, {
        type: 'line',
        data: {
            labels: ventasLabels,
            datasets: [{
                label: 'Ventas',
                data: ventasData,
                tension: .35,
                fill: true
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false
        }
    });

    const topLabels = @json($topLabels);
    const topData = @json($topData);

    new Chart(topCtx, {
        type: 'doughnut',
        data: {
            labels: topLabels,
            datasets: [{
                data: topData
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });
</script>
@endpush