<nav class="navbar navbar-dark navbar-expand-lg sticky-top" style="background:#2f2f2f;">
    <div class="container-fluid px-3 px-lg-4">
        <div class="d-flex align-items-center gap-2">
            <button class="btn btn-outline-light d-lg-none rounded-pill"
                type="button"
                data-bs-toggle="offcanvas"
                data-bs-target="#adminSidebar"
                aria-controls="adminSidebar">
                <i class="bi bi-list"></i>
            </button>

            <a class="navbar-brand d-flex align-items-center gap-2 m-0" href="{{ route('admin.dashboard') }}">
                <img src="{{ asset('img/logo.png') }}" onerror="this.style.display='none'"
                    style="width:34px;height:34px;border-radius:999px;object-fit:cover;">
                <span style="font-weight:900; letter-spacing:.5px;">ADMIN</span>
            </a>
        </div>

        <div class="d-flex align-items-center gap-2">
            <span class="badge rounded-pill text-bg-light d-none d-md-inline">
                {{ auth()->user()->name ?? 'Administrador' }}
            </span>

            <a class="btn btn-outline-light rounded-pill" href="{{ route('admin.solicitudes.index') }}">
                <i class="bi bi-person-check me-1"></i> Solicitudes
            </a>

            <form method="POST" action="{{ route('logout') }}" class="d-none d-lg-inline">
                @csrf
                <button class="btn rounded-pill text-white" style="background:#c51f2a;border-color:#c51f2a;">
                    <i class="bi bi-box-arrow-right me-1"></i> Salir
                </button>
            </form>
        </div>
    </div>
</nav>