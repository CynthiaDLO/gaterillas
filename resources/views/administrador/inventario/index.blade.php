@extends('administrador.layouts.app')

@section('title','Inventario Materia Prima')

@section('content')
<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
    <div>
        <h1 class="h3 mb-1 text-uppercase" style="font-weight:900;">Inventario • Materia Prima</h1>
        <div class="text-muted">Control de stock para tapiocas y banderillas.</div>
    </div>
    <a href="{{ route('admin.proveedores.index') }}" class="btn btn-outline-dark rounded-pill">
        <i class="bi bi-truck"></i> Proveedores
    </a>
</div>

@if(session('ok'))
<div class="alert alert-success rounded-4">{{ session('ok') }}</div>
@endif

<div class="card border-0 shadow-sm rounded-4 mb-3">
    <div class="card-body">
        <form class="row g-2 align-items-end" method="GET" action="{{ route('admin.inventario.index') }}">
            <div class="col-12 col-md-6">
                <label class="form-label small text-muted">Buscar</label>
                <input name="q" value="{{ $q }}" class="form-control rounded-pill" placeholder="Nombre o SKU">
            </div>
            <div class="col-6 col-md-3">
                <label class="form-label small text-muted">Categoría</label>
                <select name="cat" class="form-select rounded-pill">
                    <option value="">Todas</option>
                    <option value="tapioca" @selected($cat==='tapioca' )>Tapioca</option>
                    <option value="banderilla" @selected($cat==='banderilla' )>Banderilla</option>
                    <option value="ambos" @selected($cat==='ambos' )>Ambos</option>
                </select>
            </div>
            <div class="col-6 col-md-3 d-grid">
                <button class="btn rounded-pill text-white" style="background:#c51f2a;border-color:#c51f2a;">
                    <i class="bi bi-search"></i> Filtrar
                </button>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Insumo</th>
                        <th>Categoría</th>
                        <th>Proveedor</th>
                        <th class="text-center">Stock</th>
                        <th class="text-center">Mínimo</th>
                        <th class="text-center">Máximo</th>
                        <th class="text-end">Acción</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($materias as $m)
                    @php
                    $enMinimo = $m->cantidad_actual <= $m->minimo;
                        $badge = $enMinimo ? 'danger' : 'success';
                        @endphp
                        <tr id="row-{{ $m->id }}">
                            <td>
                                <div class="fw-semibold">{{ $m->nombre }}</div>
                                <div class="text-muted small">
                                    SKU: {{ $m->sku ?? '—' }} • Unidad: {{ $m->unidad }}
                                    @if($m->caducidad) • Cad: {{ \Carbon\Carbon::parse($m->caducidad)->format('d/m/Y') }} @endif
                                </div>
                            </td>
                            <td><span class="badge rounded-pill text-bg-dark">{{ $m->categoria ?? '—' }}</span></td>
                            <td>
                                <div class="fw-semibold">{{ $m->proveedor->nombre ?? 'Sin proveedor' }}</div>
                                <div class="text-muted small">{{ $m->proveedor->telefono ?? '' }}</div>
                            </td>
                            <td class="text-center">
                                <span class="badge rounded-pill text-bg-{{ $badge }}" id="stock-badge-{{ $m->id }}">
                                    <span id="stock-{{ $m->id }}">{{ $m->cantidad_actual }}</span>
                                </span>
                            </td>
                            <td class="text-center">{{ $m->minimo }}</td>
                            <td class="text-center">{{ $m->maximo }}</td>
                            <td class="text-end">
                                <button
                                    class="btn btn-sm rounded-pill {{ $enMinimo ? 'btn-danger' : 'btn-outline-dark' }}"
                                    data-id="{{ $m->id }}"
                                    data-hasprov="{{ $m->proveedor_id ? 1 : 0 }}"
                                    onclick="pedirProveedor(this)"
                                    @disabled(!$m->proveedor_id)
                                    >
                                    <i class="bi bi-send"></i>
                                    Pedir al proveedor
                                </button>
                                <div class="small text-muted mt-1" id="msg-{{ $m->id }}"></div>
                            </td>
                        </tr>
                        @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

@csrf

@endsection

@push('scripts')
<script>
    async function pedirProveedor(btn) {
        const id = btn.dataset.id;
        const msg = document.getElementById(`msg-${id}`);
        const token = document.querySelector('input[name="_token"]').value;

        btn.disabled = true;
        msg.innerHTML = '<span class="badge rounded-pill text-bg-secondary">Enviando...</span>';

        try {
            const res = await fetch(`/admin/inventario/${id}/pedir`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': token
                },
                body: JSON.stringify({})
            });
            const data = await res.json();
            if (!data.ok) throw new Error(data.message || 'Error');

            msg.innerHTML = '<span class="badge rounded-pill text-bg-success">Solicitud enviada</span> <span class="text-muted">(demo: restock en 3s)</span>';

            // ⏳ En 60s, aplicar restock
            setTimeout(() => aplicarRestock(id, token), 60000);

        } catch (e) {
            msg.innerHTML = `<span class="badge rounded-pill text-bg-danger">Error</span> <span class="text-muted">${e.message}</span>`;
            btn.disabled = false;
        }
    }

    async function aplicarRestock(id, token) {
        const msg = document.getElementById(`msg-${id}`);

        try {
            const res = await fetch(`/admin/inventario/${id}/restock`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': token
                },
                body: JSON.stringify({})
            });

            const data = await res.json();

            if (!data.ok) {
                // Si aún no se cumple el minuto (por diferencia de tiempo), reintenta en 5s
                if (res.status === 409) {
                    setTimeout(() => aplicarRestock(id, token), 5000);
                    return;
                }
                throw new Error(data.message || 'Error al actualizar');
            }

            // Actualiza UI
            document.getElementById(`stock-${id}`).innerText = data.cantidad_actual;
            const badge = document.getElementById(`stock-badge-${id}`);
            badge.className = 'badge rounded-pill text-bg-success';

            msg.innerHTML = '<span class="badge rounded-pill text-bg-primary">Pedido recibido</span> <span class="text-muted">Stock al máximo</span>';

        } catch (e) {
            msg.innerHTML = `<span class="badge rounded-pill text-bg-danger">No se pudo actualizar</span> <span class="text-muted">${e.message}</span>`;
        }
    }
</script>
@endpush