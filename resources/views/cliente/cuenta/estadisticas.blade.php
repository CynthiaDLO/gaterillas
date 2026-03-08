@extends('cliente.layouts.cliente')

@section('title','Estadísticas')

@section('content')
<div class="container-fluid">
    <h1 class="h4 mb-3" style="font-weight:900;">Estadísticas</h1>

    <div class="row g-3">
        <div class="col-12 col-md-4">
            <div class="card border-0 shadow-sm p-3">
                <div class="text-muted small">Pedidos totales</div>
                <div class="h3 fw-bold">{{ $totalPedidos }}</div>
            </div>
        </div>

        <div class="col-12 col-md-4">
            <div class="card border-0 shadow-sm p-3">
                <div class="text-muted small">Total gastado</div>
                <div class="h3 fw-bold">MX${{ number_format($totalGastado,0) }}</div>
            </div>
        </div>

        <div class="col-12 col-md-4">
            <div class="card border-0 shadow-sm p-3">
                <div class="text-muted small">Últimos meses</div>
                @if(!empty($ultimosMeses) && $ultimosMeses->count())
                @foreach($ultimosMeses as $mes => $valor)
                <div class="d-flex justify-content-between">
                    <div class="small text-muted">{{ $mes }}</div>
                    <div class="fw-semibold">MX${{ number_format($valor,0) }}</div>
                </div>
                @endforeach
                @else
                <div class="small text-muted">Sin datos</div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection