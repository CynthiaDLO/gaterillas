@php
$isActive = fn($name) => request()->routeIs($name) ? 'active' : '';
@endphp

<div class="p-3 p-lg-4">
    <div class="d-flex align-items-center gap-3 mb-3">
        <img src="{{ asset('img/logo.png') }}" onerror="this.style.display='none'"
            class="rounded-circle" style="width:48px;height:48px;object-fit:cover;">
        <div>
            <div class="text-uppercase" style="font-weight:900;">Vendedor</div>
            <div class="text-muted small">Panel de ventas y clientes</div>
        </div>
    </div>

    <div class="list-group list-group-flush">

        {{-- Dashboard (único funcional) --}}
        <a href="{{ route('vendedor.clientes.index') }}"
            class="list-group-item list-group-item-action d-flex align-items-center justify-content-between rounded-4 mb-2 {{ $isActive('vendedor.dashboard') }}"
            style="border:1px solid #eee;">
            <span class="fw-semibold"><i class="bi bi-speedometer2 me-2"></i>Inicio</span>
            <i class="bi bi-chevron-right text-muted"></i>
        </a>

        {{-- NO funcional (placeholders) --}}
        <a href="#"
            class="list-group-item list-group-item-action d-flex align-items-center justify-content-between rounded-4 mb-2"
            style="border:1px solid #eee;">
            <span class="fw-semibold"><i class="bi bi-people me-2"></i>Clientes</span>
            <i class="bi bi-chevron-right text-muted"></i>
        </a>

        <a href="#"
            class="list-group-item list-group-item-action d-flex align-items-center justify-content-between rounded-4 mb-2"
            style="border:1px solid #eee;">
            <span class="fw-semibold"><i class="bi bi-chat-dots me-2"></i>Promociones</span>
            <i class="bi bi-chevron-right text-muted"></i>
        </a>

        <a href="#"
            class="list-group-item list-group-item-action d-flex align-items-center justify-content-between rounded-4 mb-2"
            style="border:1px solid #eee;">
            <span class="fw-semibold"><i class="bi bi-receipt me-2"></i>Pedidos</span>
            <i class="bi bi-chevron-right text-muted"></i>
        </a>

        <a href="#"
            class="list-group-item list-group-item-action d-flex align-items-center justify-content-between rounded-4 mb-2"
            style="border:1px solid #eee;">
            <span class="fw-semibold"><i class="bi bi-bag-check me-2"></i>Productos (solo lectura)</span>
            <i class="bi bi-chevron-right text-muted"></i>
        </a>

        <div class="mt-2 mb-2 text-uppercase small text-muted" style="letter-spacing:.12em;">
            Mi cuenta
        </div>

        <a href="#"
            class="list-group-item list-group-item-action d-flex align-items-center justify-content-between rounded-4 mb-2"
            style="border:1px solid #eee;">
            <span class="fw-semibold"><i class="bi bi-gear me-2"></i>Ajustes</span>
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