@extends('vendedor.layouts.app')

@section('title','Cliente')

@section('content')
@php
$badge = $riesgo === 'alto' ? 'danger' : ($riesgo === 'medio' ? 'warning' : 'success');
@endphp

@forelse($clientes as $cliente)
<div>{{ $cliente->name }}</div>
@empty
<div class="text-muted">Sin clientes</div>
@endforelse


<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
    <div>
        <h1 class="h3 mb-1 text-uppercase" style="font-weight:900;">Cliente / {{ $cliente->name }}</h1>
        <div class="text-muted">{{ $cliente->email }} @if($cliente->telefono) · {{ $cliente->telefono }} @endif</div>
    </div>

    <a href="{{ route('vendedor.clientes.index') }}" class="btn btn-outline-dark rounded-pill">
        <i class="bi bi-arrow-left"></i> Volver
    </a>
</div>

<div class="row g-3 mb-3">
    <div class="col-12 col-md-3">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body">
                <div class="text-muted small">Pedidos</div>
                <div class="h4 mb-0" style="font-weight:900;">{{ (int)($kpis->pedidos ?? 0) }}</div>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-3">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body">
                <div class="text-muted small">Total gastado</div>
                <div class="h4 mb-0" style="font-weight:900;">${{ number_format($kpis->gastado ?? 0, 2) }}</div>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-3">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body">
                <div class="text-muted small">Ticket promedio</div>
                <div class="h4 mb-0" style="font-weight:900;">${{ number_format($kpis->ticket ?? 0, 2) }}</div>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-3">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body">
                <div class="text-muted small">Riesgo</div>
                <span class="badge rounded-pill text-bg-{{ $badge }}">{{ strtoupper($riesgo) }}</span>
                <div class="small text-muted mt-1">{{ $dias }} días sin compra</div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">

    <div class="col-12 col-xl-7">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body">
                <div class="text-uppercase mb-2" style="font-weight:900;">Top productos</div>

                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Producto</th>
                                <th class="text-end">Cantidad</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($topProductos as $p)
                            <tr>
                                <td>{{ $p->nombre }}</td>
                                <td class="text-end">{{ (int)$p->cantidad }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="2" class="text-muted">Sin datos</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <hr>

                <div class="text-uppercase mb-2" style="font-weight:900;">Historial (últimos pedidos)</div>
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Fecha</th>
                                <th class="text-end">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($historial as $h)
                            <tr>
                                <td class="text-muted">{{ \Carbon\Carbon::parse($h->created_at)->format('d/m/Y H:i') }}</td>
                                <td class="text-end">${{ number_format($h->total, 2) }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="2" class="text-muted">Sin compras</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>

    <div class="col-12 col-xl-5">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body">
                <div class="text-uppercase mb-2" style="font-weight:900;">Enviar promoción</div>

                <label class="small text-muted mb-1">Elige una sugerencia y edítala si quieres:</label>
                <select id="preset" class="form-select rounded-4 mb-2">
                    @foreach($sugerencias as $s)
                    <option value="{{ $s }}">{{ strip_tags($s) }}</option>
                    @endforeach
                </select>

                <textarea id="mensaje" class="form-control rounded-4" rows="5"></textarea>

                <div class="d-flex gap-2 mt-3">
                    <button class="btn rounded-pill text-white flex-fill"
                        style="background:#25D366;border-color:#25D366;"
                        onclick="openPromo('whatsapp')">
                        <i class="bi bi-whatsapp me-1"></i> WhatsApp
                    </button>

                    <button class="btn rounded-pill text-white flex-fill"
                        style="background:#c51f2a;border-color:#c51f2a;"
                        onclick="openPromo('email')">
                        <i class="bi bi-envelope me-1"></i> Email
                    </button>
                </div>

                <hr>

                <div class="text-uppercase mb-2" style="font-weight:900;">Últimos contactos</div>
                <ul class="list-group list-group-flush">
                    @forelse($logs as $l)
                    <li class="list-group-item px-0">
                        <div class="d-flex justify-content-between">
                            <span class="badge rounded-pill text-bg-secondary">{{ $l->canal }}</span>
                            <small class="text-muted">{{ $l->created_at->diffForHumans() }}</small>
                        </div>
                        <div class="text-muted small">{{ \Illuminate\Support\Str::limit($l->mensaje, 90) }}</div>
                    </li>
                    @empty
                    <li class="list-group-item px-0 text-muted">Sin contactos registrados</li>
                    @endforelse
                </ul>

            </div>
        </div>
    </div>

</div>

<script>
    const preset = document.getElementById('preset');
    const mensaje = document.getElementById('mensaje');

    // inicial
    mensaje.value = preset.value;

    preset.addEventListener('change', () => {
        mensaje.value = preset.value;
    });

    async function openPromo(canal) {
        const text = mensaje.value.trim();
        if (!text) return alert('Escribe un mensaje');

        // 1) registrar en BD
        await fetch("{{ route('vendedor.promo.log') }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": "{{ csrf_token() }}"
            },
            body: JSON.stringify({
                cliente_id: {
                    {
                        $cliente - > id
                    }
                },
                canal: canal,
                asunto: canal === 'email' ? 'Promoción especial para ti' : null,
                mensaje: text
            })
        });

        // 2) abrir WhatsApp o Email
        if (canal === 'whatsapp') {
            const phone = "{{ preg_replace('/\D+/', '', $cliente->telefono ?? '') }}";
            if (!phone) return alert('El cliente no tiene teléfono');
            window.open(`https://wa.me/52${phone}?text=${encodeURIComponent(text)}`, '_blank');
        } else {
            const email = "{{ $cliente->email }}";
            const subject = "Promoción especial para ti";
            window.location.href = `mailto:${email}?subject=${encodeURIComponent(subject)}&body=${encodeURIComponent(text)}`;
        }
    }
</script>
@endsection