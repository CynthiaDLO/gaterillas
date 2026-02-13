@extends('administrador.layouts.app')

@section('title','Reportes / Métricas')

@section('content')
<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
    <div>
        <h1 class="h3 mb-1 text-uppercase" style="font-weight:900;">Métricas y Análisis</h1>
        <div class="text-muted">
            Datos reales de tu base (Pedidos + Items + Sucursales) •
            {{ \Carbon\Carbon::parse($from)->format('d/m/Y') }} — {{ \Carbon\Carbon::parse($to)->format('d/m/Y') }}
        </div>
    </div>

    <form class="d-flex gap-2" method="GET" action="{{ url()->current() }}">
        <select name="periodo" class="form-select rounded-pill" onchange="this.form.submit()">
            <option value="hoy" @selected($periodo==='hoy' )>Hoy</option>
            <option value="semana" @selected($periodo==='semana' )>Semana</option>
            <option value="mes" @selected($periodo==='mes' )>Mes</option>
            <option value="anio" @selected($periodo==='anio' )>Año</option>
            <option value="14d" @selected($periodo==='14d' )>Últimos 14 días</option>
        </select>
        <a href="{{ url()->current() }}" class="btn btn-outline-dark rounded-pill">
            <i class="bi bi-x-circle"></i> Limpiar
        </a>
    </form>
</div>

{{-- KPI Cards --}}
<div class="row g-3 mb-3">
    <div class="col-12 col-md-6 col-xl-3">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body">
                <div class="text-muted small">Ingresos (periodo)</div>
                <div class="h3 mb-0" style="font-weight:900;">$ {{ number_format($ingresos,2) }}</div>

                <div class="small text-muted mt-2">
                    @if(!is_null($variacionIngresos))
                    <i class="bi bi-graph-up"></i>
                    {{ $variacionIngresos >= 0 ? '+' : '' }}{{ $variacionIngresos }}% vs periodo anterior
                    @else
                    <i class="bi bi-info-circle"></i> Sin periodo anterior para comparar
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-md-6 col-xl-3">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body">
                <div class="text-muted small">Pedidos (periodo)</div>
                <div class="h3 mb-0" style="font-weight:900;">{{ number_format($pedidos) }}</div>
                <div class="small text-muted mt-2"><i class="bi bi-receipt"></i> Pedidos completados</div>
            </div>
        </div>
    </div>

    <div class="col-12 col-md-6 col-xl-3">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body">
                <div class="text-muted small">Ticket promedio</div>
                <div class="h3 mb-0" style="font-weight:900;">$ {{ number_format($ticketProm,2) }}</div>
                <div class="small text-muted mt-2"><i class="bi bi-cash-stack"></i> Ingreso / pedidos</div>
            </div>
        </div>
    </div>

    <div class="col-12 col-md-6 col-xl-3">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body">
                <div class="text-muted small">Recompra</div>
                <div class="h3 mb-0" style="font-weight:900;">{{ $recompra }}%</div>
                <div class="small text-muted mt-2"><i class="bi bi-arrow-repeat"></i> Clientes con 2+ compras</div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">

    {{-- Línea: Pedidos por día --}}
    <div class="col-12">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
                    <div>
                        <div class="text-uppercase" style="font-weight:900;">Pedidos por día (últimos 14 días)</div>
                        <div class="text-muted small">Tendencia para planeación</div>
                    </div>
                    <span class="badge rounded-pill text-white" style="background:#c51f2a;">Real</span>
                </div>
                <div style="height:320px;">
                    <canvas id="chartPedidosDia"></canvas>
                </div>
            </div>
        </div>
    </div>

    {{-- Izq: Ventas por sucursal --}}
    <div class="col-12 col-xl-6">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body">
                <div class="text-uppercase mb-2" style="font-weight:900;">Ventas por sucursal</div>
                <div class="text-muted small mb-3">Participación por ubicación</div>
                <div style="height:320px;">
                    <canvas id="chartSucursal"></canvas>
                </div>
            </div>
        </div>
    </div>

    {{-- Der: Métodos de pago --}}
    <div class="col-12 col-xl-6">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body">
                <div class="text-uppercase mb-2" style="font-weight:900;">Tipos de pago</div>
                <div class="text-muted small mb-3">Distribución por método</div>
                <div style="height:320px;">
                    <canvas id="chartPago"></canvas>
                </div>
            </div>
        </div>
    </div>

    {{-- Navegadores + Top productos --}}
    <div class="col-12 col-xl-5">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body">
                <div class="text-uppercase mb-2" style="font-weight:900;">Navegadores de ingreso</div>
                <div class="text-muted small mb-3">Basado en pedidos registrados</div>
                <div style="height:320px;">
                    <canvas id="chartNavegadores"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-xl-7">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
                    <div>
                        <div class="text-uppercase" style="font-weight:900;">Top productos vendidos</div>
                        <div class="text-muted small">Por cantidad (pedido_items)</div>
                    </div>

                    @if(collect($charts['topPorTipo']['labels'] ?? [])->count() > 0)
                    <span class="badge rounded-pill text-white" style="background:#111;">Con tipo</span>
                    @else
                    <span class="badge rounded-pill text-bg-light">Sin tipo</span>
                    @endif
                </div>

                <div style="height:320px;">
                    <canvas id="chartTopProductos"></canvas>
                </div>

                {{-- Si existe topPorTipo, mostramos un resumen pequeño --}}
                @if(collect($charts['topPorTipo']['labels'] ?? [])->count() > 0)
                <hr>
                <div class="small text-muted">
                    <span class="fw-semibold">Por tipo:</span>
                    @foreach($charts['topPorTipo']['labels'] as $i => $t)
                    <span class="me-2">
                        {{ $t }}:
                        <span class="fw-semibold">{{ $charts['topPorTipo']['data'][$i] }}</span>
                    </span>
                    @endforeach
                </div>
                @endif
            </div>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
    // ===== Datos desde PHP (evita el problema del "->" y del editor) =====
    const charts = @json($charts);

    // ===== Helpers =====
    function makeChart(ctxId, config) {
        const el = document.getElementById(ctxId);
        if (!el) return;
        return new Chart(el, config);
    }

    // ===== 1) Line: pedidos por día =====
    makeChart('chartPedidosDia', {
        type: 'line',
        data: {
            labels: charts.pedidosPorDia.labels,
            datasets: [{
                label: 'Pedidos',
                data: charts.pedidosPorDia.data,
                tension: .35,
                fill: true
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: true
                }
            }
        }
    });

    // ===== 2) Pie: ventas por sucursal =====
    makeChart('chartSucursal', {
        type: 'pie',
        data: {
            labels: charts.ventasSucursal.labels,
            datasets: [{
                data: charts.ventasSucursal.data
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

    // ===== 3) Doughnut: métodos de pago =====
    makeChart('chartPago', {
        type: 'doughnut',
        data: {
            labels: charts.metodosPago.labels,
            datasets: [{
                data: charts.metodosPago.data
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

    // ===== 4) Doughnut: navegadores =====
    makeChart('chartNavegadores', {
        type: 'doughnut',
        data: {
            labels: charts.navegadores.labels,
            datasets: [{
                data: charts.navegadores.data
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

    // ===== 5) Bar: top productos =====
    makeChart('chartTopProductos', {
        type: 'bar',
        data: {
            labels: charts.topVariantes.labels,
            datasets: [{
                label: 'Cantidad',
                data: charts.topVariantes.data
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: true
                }
            }
        }
    });
</script>
@endpush