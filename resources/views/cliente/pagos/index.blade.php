@extends('cliente.layouts.cliente')

@section('title','Métodos de pago')

@section('content')
<div class="container-fluid">

    {{-- Header --}}
    <div class="mb-4">
        <h1 class="display-6 mb-1" style="font-weight:900;">Formas de pago guardadas</h1>
        <div class="text-muted">Aquí verás los métodos que usas para pagar tus pedidos.</div>
    </div>

    {{-- Alerts (por si tu layout no los muestra aquí) --}}
    @if(session('ok'))
    <div class="alert alert-success rounded-4">
        <i class="bi bi-check-circle me-1"></i> {{ session('ok') }}
    </div>
    @endif
    @if(session('error'))
    <div class="alert alert-danger rounded-4">
        <i class="bi bi-exclamation-triangle me-1"></i> {{ session('error') }}
    </div>
    @endif
    @if($errors->any())
    <div class="alert alert-danger rounded-4">
        <div class="fw-semibold mb-1">Revisa lo siguiente:</div>
        <ul class="mb-0">
            @foreach($errors->all() as $e) <li>{{ $e }}</li> @endforeach
        </ul>
    </div>
    @endif

    @php
    /**
    * Esperado desde el controller:
    * $default = ['type' => 'cash'|'card', 'id' => null|int]
    * $cards = collect([ (object)[id, brand, last4, exp_month, exp_year, tipo] ... ])
    *
    * Si aún no tienes controller, esto evita errores:
    */
    $default = $default ?? ['type' => 'cash', 'id' => null];
    $cards = $cards ?? collect();
    $isCashDefault = ($default['type'] ?? 'cash') === 'cash';
    @endphp

    {{-- ====== EFECTIVO ====== --}}
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-3">
        <div class="card-body p-4">
            <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
                <div class="d-flex align-items-start gap-3">
                    <div class="rounded-3 d-flex align-items-center justify-content-center"
                        style="width:44px;height:44px;background:rgba(197,31,42,.08);">
                        <i class="bi bi-cash-coin" style="font-size:1.3rem;color:#c51f2a;"></i>
                    </div>

                    <div>
                        <div class="text-uppercase" style="font-weight:900; letter-spacing:.04em;">
                            Pago en efectivo al recibir
                        </div>
                        <div class="text-muted">
                            Pagas cuando llegue tu pedido. Aceptamos billetes y cambio en efectivo.
                        </div>

                        @if($isCashDefault)
                        <div class="mt-2">
                            <span class="badge rounded-pill text-bg-light border" style="border-color:#eee !important;">
                                Predeterminado
                            </span>
                        </div>
                        @endif
                    </div>
                </div>

                <div class="ms-auto d-flex gap-2">
                    @if(!$isCashDefault)
                    <form method="POST" action="{{ route('cliente.pagos.default') }}">
                        @csrf
                        <input type="hidden" name="type" value="cash">
                        <button class="btn btn-outline-danger rounded-pill fw-semibold">
                            Establecer como predet.
                        </button>
                    </form>
                    @endif
                </div>
            </div>

            <div class="mt-3">
                <button class="btn btn-lg w-100 rounded-pill text-white fw-semibold"
                    style="background:#c51f2a;border-color:#c51f2a;">
                    USAR
                </button>
            </div>
        </div>
    </div>

    {{-- ====== TARJETAS ====== --}}
    @forelse($cards as $card)
    @php
    $isDefaultCard = (($default['type'] ?? null) === 'card') && ((int)($default['id'] ?? 0) === (int)$card->id);
    $last4 = $card->last4 ?? '1234';
    $brand = strtoupper($card->brand ?? 'TARJETA');
    $mm = str_pad((string)($card->exp_month ?? 8), 2, '0', STR_PAD_LEFT);
    $yy = (string)($card->exp_year ?? 27);
    $tipo = $card->tipo ?? 'débito/crédito';
    @endphp

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-3">
        <div class="card-body p-4">
            <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">

                <div class="d-flex align-items-start gap-3">
                    <div class="rounded-3 d-flex align-items-center justify-content-center"
                        style="width:44px;height:44px;background:rgba(0,0,0,.04);">
                        <i class="bi bi-credit-card-2-front" style="font-size:1.3rem;color:#2f2f2f;"></i>
                    </div>

                    <div>
                        <div class="text-uppercase" style="font-weight:900; letter-spacing:.04em;">
                            {{ $brand }} terminada en •••• {{ $last4 }}
                        </div>
                        <div class="text-muted">Válida · vence {{ $mm }}/{{ $yy }}</div>
                        <div class="text-muted small">Tipo: {{ $tipo }}</div>

                        @if($isDefaultCard)
                        <div class="mt-2">
                            <span class="badge rounded-pill text-bg-light border" style="border-color:#eee !important;">
                                Predeterminado
                            </span>
                        </div>
                        @endif
                    </div>
                </div>

                <div class="ms-auto d-flex flex-column gap-2" style="min-width:220px;">
                    @if(!$isDefaultCard)
                    <form method="POST" action="{{ route('cliente.pagos.default') }}">
                        @csrf
                        <input type="hidden" name="type" value="card">
                        <input type="hidden" name="id" value="{{ $card->id }}">
                        <button class="btn btn-outline-danger rounded-pill fw-semibold w-100">
                            Establecer como predet.
                        </button>
                    </form>
                    @endif

                    <form method="POST" action="{{ route('cliente.pagos.destroy', $card->id) }}"
                        onsubmit="return confirm('¿Eliminar este método de pago?');">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-outline-dark rounded-pill fw-semibold w-100">
                            <i class="bi bi-trash me-1"></i> Eliminar
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </div>
    @empty
    <div class="alert alert-secondary rounded-4">
        Aún no tienes tarjetas guardadas.
    </div>
    @endforelse

    {{-- ====== AGREGAR NUEVO ====== --}}
    <div class="card border-0 rounded-4 overflow-hidden mt-3"
        style="border:2px dashed rgba(197,31,42,.55) !important; background:rgba(197,31,42,.03);">
        <div class="card-body p-4 text-center">
            <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-2"
                style="width:44px;height:44px;background:#fff;border:1px solid rgba(197,31,42,.25);">
                <i class="bi bi-plus-lg" style="color:#c51f2a;font-size:1.1rem;"></i>
            </div>

            <div class="text-uppercase" style="font-weight:900; letter-spacing:.05em; color:#c51f2a;">
                Agregar nuevo método de pago
            </div>
            <div class="text-muted mt-1">
                Puedes guardar una tarjeta para pagar más rápido tus banderillas, bebidas y antojitos la próxima vez.
            </div>

            <div class="mt-3">
                {{-- Si tienes vista/form real, cambia href --}}
                <a href="{{ route('cliente.pagos.create') }}"
                    class="btn btn-lg w-100 rounded-pill text-white fw-semibold"
                    style="background:#c51f2a;border-color:#c51f2a;">
                    AGREGAR MÉTODO
                </a>
            </div>
        </div>
    </div>

</div>
@endsection

@push('head')
<style>
    /* Mantiene el look suave de tus cards */
    .card {
        border-radius: 22px;
    }

    .btn {
        box-shadow: none !important;
    }
</style>
@endpush