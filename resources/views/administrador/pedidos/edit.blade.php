@extends('administrador.layouts.app')

@section('title','Editar pedido')

@section('content')
<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
    <div>
        <h1 class="h3 mb-1 text-uppercase" style="font-weight:900;">Editar pedido</h1>
        <div class="text-muted">Actualiza estado, tiempos, propina, sucursal y notas internas.</div>
    </div>

    <a href="{{ route('admin.pedidos.index') }}" class="btn btn-outline-dark rounded-pill">
        <i class="bi bi-arrow-left"></i> Volver
    </a>
</div>

@if(session('ok'))
<div class="alert alert-success rounded-4">{{ session('ok') }}</div>
@endif

@if($errors->any())
<div class="alert alert-danger rounded-4">
    <div class="fw-bold mb-1">Revisa lo siguiente:</div>
    <ul class="mb-0">
        @foreach($errors->all() as $e) <li>{{ $e }}</li> @endforeach
    </ul>
</div>
@endif

<div class="row g-3">
    <div class="col-12 col-xl-8">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start gap-3">
                    <div>
                        <div class="text-muted small">Pedido #{{ $pedido->id }}</div>
                        <div class="fw-bold">{{ $pedido->user->name ?? 'Cliente' }}</div>
                        <div class="text-muted small">{{ $pedido->user->email ?? '' }}</div>
                    </div>
                    <div class="text-end">
                        <div class="fw-bold" style="font-size:1.2rem;">
                            ${{ number_format(($pedido->total ?? 0) + ($pedido->propina ?? 0), 2) }}
                        </div>
                        <div class="text-muted small">Total + propina</div>
                    </div>
                </div>

                <hr>

                <form method="POST" action="{{ route('admin.pedidos.update', $pedido) }}">
                    @csrf
                    @method('PUT')

                    <div class="row g-3">
                        <div class="col-12 col-md-4">
                            <label class="form-label text-muted small">Estado</label>
                            <select name="estado" class="form-select rounded-pill">
                                @foreach(['recibido'=>'Recibido','en_preparacion'=>'En preparación','listo_para_recoger'=>'Listo para recoger','entregado'=>'Entregado','cancelado'=>'Cancelado','completado'=>'Completado'] as $k=>$v)
                                <option value="{{ $k }}" @selected(old('estado',$pedido->estado)===$k)>{{ $v }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-12 col-md-4">
                            <label class="form-label text-muted small">Prioridad</label>
                            <select name="prioridad" class="form-select rounded-pill">
                                <option value="normal" @selected(old('prioridad',$pedido->prioridad)==='normal')>Normal</option>
                                <option value="alta" @selected(old('prioridad',$pedido->prioridad)==='alta')>Alta</option>
                            </select>
                        </div>

                        <div class="col-12 col-md-4">
                            <label class="form-label text-muted small">Tiempo estimado (min)</label>
                            <input type="number" min="1" max="240" name="tiempo_estimado_min"
                                value="{{ old('tiempo_estimado_min', $pedido->tiempo_estimado_min) }}"
                                class="form-control rounded-pill" placeholder="Ej. 15">
                        </div>

                        <div class="col-12 col-md-6">
                            <label class="form-label text-muted small">Sucursal</label>
                            <select name="sucursal_id" class="form-select rounded-pill">
                                <option value="">— Selecciona —</option>
                                @foreach($sucursales as $s)
                                <option value="{{ $s->id }}" @selected((string)old('sucursal_id',$pedido->sucursal_id)===(string)$s->id)>
                                    {{ $s->nombre }}
                                </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-12 col-md-6">
                            <label class="form-label text-muted small">Método de pago</label>
                            <select name="metodo_pago" class="form-select rounded-pill">
                                <option value="">—</option>
                                @foreach(['Efectivo','PayPal','Tarjeta'] as $m)
                                <option value="{{ $m }}" @selected(old('metodo_pago',$pedido->metodo_pago)===$m)>{{ $m }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-12 col-md-6">
                            <label class="form-label text-muted small">Teléfono</label>
                            <input type="text" name="telefono" value="{{ old('telefono', $pedido->telefono) }}"
                                class="form-control rounded-pill" placeholder="Ej. 4491234567">
                        </div>

                        <div class="col-12 col-md-6">
                            <label class="form-label text-muted small">Propina ($)</label>
                            <input type="number" step="0.01" min="0" name="propina"
                                value="{{ old('propina', $pedido->propina) }}"
                                class="form-control rounded-pill" placeholder="0.00">
                        </div>

                        <div class="col-12">
                            <label class="form-label text-muted small">Dirección</label>
                            <input type="text" name="direccion" value="{{ old('direccion', $pedido->direccion) }}"
                                class="form-control rounded-pill" placeholder="Calle, número, colonia...">
                        </div>

                        <div class="col-12">
                            <label class="form-label text-muted small">Notas internas (solo admin)</label>
                            <textarea name="notas_internas" rows="4" class="form-control rounded-4"
                                placeholder="Ej. Sin catsup, alergias, indicaciones...">{{ old('notas_internas',$pedido->notas_internas) }}</textarea>
                        </div>

                        <div class="col-12 d-flex justify-content-end gap-2">
                            <a href="{{ route('admin.pedidos.index') }}" class="btn btn-outline-dark rounded-pill">
                                Cancelar
                            </a>
                            <button class="btn rounded-pill text-white" style="background:#c51f2a;border-color:#c51f2a;">
                                <i class="bi bi-save"></i> Guardar cambios
                            </button>
                        </div>
                    </div>
                </form>

            </div>
        </div>
    </div>

    <div class="col-12 col-xl-4">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body">
                <div class="text-uppercase" style="font-weight:900;">Detalle del pedido</div>
                <div class="text-muted small mb-3">Items guardados en pedido_items.</div>

                @if($pedido->items->count())
                <ul class="list-group list-group-flush">
                    @foreach($pedido->items as $it)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <div>
                            <div class="fw-semibold">{{ $it->nombre_producto ?? ($it->variante->nombre ?? 'Producto') }}</div>
                            <div class="text-muted small">
                                ${{ number_format($it->precio_unitario ?? 0, 2) }} · x{{ $it->cantidad }}
                            </div>
                        </div>
                        <div class="fw-bold">
                            ${{ number_format(($it->precio_unitario ?? 0) * ($it->cantidad ?? 0), 2) }}
                        </div>
                    </li>
                    @endforeach
                </ul>
                @else
                <div class="alert alert-light border rounded-4 mb-0">
                    Aún no hay items registrados.
                </div>
                @endif
            </div>
        </div>

        <div class="card border-0 shadow-sm rounded-4 mt-3">
            <div class="card-body">
                <div class="text-uppercase" style="font-weight:900;">Tiempos</div>
                <div class="small text-muted mt-2">
                    <div><span class="text-muted">Creado:</span> {{ $pedido->created_at?->format('d/m/Y H:i') }}</div>
                    <div><span class="text-muted">Actualizado:</span> {{ $pedido->updated_at?->format('d/m/Y H:i') }}</div>
                    <div><span class="text-muted">Completado:</span> {{ $pedido->completado_en?->format('d/m/Y H:i') ?? '—' }}</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection