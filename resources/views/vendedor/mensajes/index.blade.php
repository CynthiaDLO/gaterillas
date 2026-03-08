@extends('vendedor.layouts.app')

@section('title','Bitácora')

@section('content')
<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
    <div>
        <h1 class="h3 mb-1 text-uppercase" style="font-weight:900;">Bitácora de mensajes</h1>
        <div class="text-muted">Mensajes registrados por ti.</div>
    </div>
    <a href="{{ route('vendedor.clientes.index') }}" class="btn btn-outline-dark rounded-pill">
        <i class="bi bi-people"></i> Clientes
    </a>
</div>

<div class="card border-0 shadow-sm rounded-4 mb-3">
    <div class="card-body">
        <form class="d-flex gap-2" method="GET" action="{{ route('vendedor.mensajes.index') }}">
            <input name="q" value="{{ $q }}" class="form-control rounded-pill" placeholder="Buscar cliente por nombre/email/teléfono">
            <button class="btn rounded-pill text-white" style="background:#c51f2a;border-color:#c51f2a;">Buscar</button>
            <a class="btn btn-outline-dark rounded-pill" href="{{ route('vendedor.mensajes.index') }}">Limpiar</a>
        </form>
    </div>
</div>

<div class="row g-3">
    @foreach($logs as $l)
    <div class="col-12 col-lg-6">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <div class="fw-bold">{{ $l->cliente->name ?? 'Cliente' }}</div>
                        <div class="text-muted small">{{ $l->destino ?? '—' }}</div>
                    </div>
                    <div class="text-end">
                        <span class="badge rounded-pill text-bg-dark">{{ strtoupper($l->canal) }}</span>
                        <span class="badge rounded-pill text-bg-secondary">{{ $l->status }}</span>
                        <div class="text-muted small mt-1">{{ $l->created_at?->format('d/m/Y H:i') }}</div>
                    </div>
                </div>

                @if($l->asunto)
                <div class="mt-2 small"><span class="text-muted">Asunto:</span> <b>{{ $l->asunto }}</b></div>
                @endif

                <div class="mt-2 small text-muted">Mensaje:</div>
                <div class="border rounded-4 p-2 small" style="white-space:pre-wrap;">{{ $l->mensaje }}</div>
            </div>
        </div>
    </div>
    @endforeach
</div>

<div class="mt-3">{{ $logs->links() }}</div>
@endsection