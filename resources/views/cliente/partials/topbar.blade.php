<nav class="navbar navbar-dark navbar-expand-lg sticky-top" style="background:#2f2f2f;">
    <div class="container-fluid px-3 px-lg-4">
        <div class="d-flex align-items-center gap-2">

            <button class="btn btn-outline-light d-lg-none rounded-pill"
                type="button"
                data-bs-toggle="offcanvas"
                data-bs-target="#panelSidebar"
                aria-controls="panelSidebar">
                <i class="bi bi-list"></i>
            </button>

            <a class="navbar-brand d-flex align-items-center gap-2 m-0" href="{{ route('cliente.inicio') }}">
                <img src="{{ asset('img/logo.png') }}" onerror="this.style.display='none'"
                    style="width:34px;height:34px;border-radius:999px;object-fit:cover;">
                <span style="font-weight:900; letter-spacing:.5px;">CLIENTE</span>
            </a>
        </div>

        <div class="d-flex align-items-center gap-2">
            <span class="badge rounded-pill text-bg-light d-none d-md-inline">
                {{ auth()->user()->name ?? 'Cliente' }}
            </span>

            <a href="{{ route('cliente.cuenta') }}" class="btn btn-outline-light rounded-pill d-none d-lg-inline">
                <i class="bi bi-gear me-1"></i> Ajustes
            </a>
        </div>
    </div>
</nav>