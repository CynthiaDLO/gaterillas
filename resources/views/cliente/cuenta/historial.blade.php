@extends('cliente.layouts.cliente')

@section('title','Historial de compras')

@section('content')
<div class="container-fluid">
    <h1 class="h4 mb-3" style="font-weight:900;">Historial de compras</h1>

    @if($pedidos->isEmpty())
    <div class="alert alert-secondary">No tienes compras registradas.</div>
    @else
    <div class="list-group">
        @foreach($pedidos as $p)
        <div class="list-group-item d-flex justify-content-between align-items-start">
            <div>
                <div class="fw-semibold">Pedido #{{ $p->id }}</div>
                <div class="text-muted small">{{ \Carbon\Carbon::parse($p->created_at)->format('d/m/Y H:i') }} — Estado: {{ $p->estado }}</div>
            </div>
            <div class="text-end">
                <div class="fw-semibold">MX${{ number_format($p->total,0) }}</div>
                <a href="{{ route('cliente.pedidos.show', $p->id) }}" class="btn btn-outline-dark btn-sm mt-2">Ver</a>
            </div>
        </div>
        @endforeach
    </div>
    @endif
</div>
@endsection