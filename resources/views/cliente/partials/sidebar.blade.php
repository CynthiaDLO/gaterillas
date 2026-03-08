@php
$isActive = fn($name) => request()->routeIs($name) ? 'active' : '';
@endphp

<div class="p-3 p-lg-4">
    <div class="d-flex align-items-center gap-3 mb-3">
        <img src="{{ asset('img/logo.png') }}" onerror="this.style.display='none'"
            class="rounded-circle" style="width:48px;height:48px;object-fit:cover;">
        <div>
            <div class="text-uppercase" style="font-weight:900;">Cliente</div>
            <div class="text-muted small">Mi cuenta</div>
        </div>
    </div>

    <div class="list-group list-group-flush">

        {{-- Historial de compras (nuevo) --}}
        <a href="{{ route('cliente.historial') }}"
            class="list-group-item list-group-item-action d-flex align-items-center justify-content-between rounded-4 mb-2 {{ $isActive('cliente.historial') }}"
            style="border:1px solid #eee;">
            <span class="fw-semibold"><i class="bi bi-clock-history me-2"></i>Historial de compras</span>
            <i class="bi bi-chevron-right text-muted"></i>
        </a>

        {{-- Estadísticas (nuevo) --}}
        <a href="{{ route('cliente.estadisticas') }}"
            class="list-group-item list-group-item-action d-flex align-items-center justify-content-between rounded-4 mb-2 {{ $isActive('cliente.estadisticas') }}"
            style="border:1px solid #eee;">
            <span class="fw-semibold"><i class="bi bi-bar-chart-line me-2"></i>Estadísticas</span>
            <i class="bi bi-chevron-right text-muted"></i>
        </a>

        {{-- Mis pedidos (mantener) --}}
        <a href="{{ route('cliente.pedidos.index') }}"
            class="list-group-item list-group-item-action d-flex align-items-center justify-content-between rounded-4 mb-2 {{ $isActive('cliente.pedidos.*') }}"
            style="border:1px solid #eee;">
            <span class="fw-semibold"><i class="bi bi-receipt me-2"></i>Mis pedidos</span>
            <i class="bi bi-chevron-right text-muted"></i>
        </a>

        {{-- Métodos de pago (mantener) --}}
        <a href="{{ route('cliente.pagos.index') }}"
            class="list-group-item list-group-item-action d-flex align-items-center justify-content-between rounded-4 mb-2 {{ $isActive('cliente.pagos.*') }}"
            style="border:1px solid #eee;">
            <span class="fw-semibold"><i class="bi bi-credit-card me-2"></i>Métodos de pago</span>
            <i class="bi bi-chevron-right text-muted"></i>
        </a>

        <div class="mt-2 mb-2 text-uppercase small text-muted" style="letter-spacing:.12em;">
            Cuenta
        </div>

        <a href="{{ route('cliente.cuenta') }}"
            class="list-group-item list-group-item-action d-flex align-items-center justify-content-between rounded-4 mb-2 {{ $isActive('cliente.cuenta') }}"
            style="border:1px solid #eee;">
            <span class="fw-semibold"><i class="bi bi-gear me-2"></i>Ajustes / Datos</span>
            <i class="bi bi-chevron-right text-muted"></i>
        </a>

        <form method="POST" action="{{ route('logout') }}" class="mt-2">
            @csrf
            <button class="btn w-100 rounded-pill text-white"
                style="background:#c51f2a;border-color:#c51f2a;">
                <i class="bi bi-box-arrow-right me-1"></i> Cerrar sesión
            </button>
        </form>

    </div>
</div>