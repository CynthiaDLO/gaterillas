<nav class="navbar navbar-expand-lg navbar-dark sticky-top" style="background:#2f2f2f;">
    <div class="container-fluid px-4">
        {{-- Logo + nombre --}}
        <a class="navbar-brand d-flex align-items-center gap-2" href="/">
            <img src="{{ asset('img/icono.png') }}"
                alt="Gaterillas"
                width="48"
                height="48"
                class="rounded-circle shadow-sm">
            <span class="fw-bold fs-4 text-white">Gaterillas</span>
        </a>

        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">
            {{-- Links centrados --}}
            <ul class="navbar-nav mx-auto gap-lg-4 text-uppercase fw-semibold">
                <li class="nav-item"><a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="/">Inicio</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->is('menu') ? 'active' : '' }}" href="/menu">Menú</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->is('sucursales') ? 'active' : '' }}" href="/sucursales">Sucursales</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->is('contacto') ? 'active' : '' }}" href="/contacto">Contáctanos</a></li>
            </ul>

            {{-- Iconos derecha --}}
            <div class="d-flex align-items-center gap-2">
                {{-- ABRIR CARRITO --}}
                <button class="btn btn-outline-light rounded-pill position-relative"
                    type="button"
                    data-bs-toggle="offcanvas"
                    data-bs-target="#cartOffcanvas"
                    aria-controls="cartOffcanvas"
                    id="btnOpenCart">
                    <i class="bi bi-cart3"></i>
                    <span id="cartBadge"
                        class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                        0
                    </span>
                </button>

                @php
                $u = auth()->user();
                $isCliente = $u?->hasRole('cliente');
                $isVendedor = $u?->hasRole('vendedor');
                $isAdmin = $u?->hasRole('administrador');
                @endphp

                @guest
                {{-- Si NO hay sesión, icono manda a login --}}
                <a class="btn btn-outline-light rounded-pill" href="{{ route('login') }}" title="Iniciar sesión">
                    <i class="bi bi-person"></i>
                </a>
                @endguest

                @auth
                <div class="dropdown">
                    <button class="btn btn-outline-light rounded-pill dropdown-toggle"
                        data-bs-toggle="dropdown" aria-expanded="false" title="Mi cuenta">
                        <i class="bi bi-person-check"></i>
                    </button>

                    <div class="dropdown-menu dropdown-menu-end p-3" style="min-width:260px;">
                        <div class="fw-semibold">{{ auth()->user()->name }}</div>
                        <div class="small text-muted">{{ auth()->user()->email }}</div>
                        @if(!empty(auth()->user()->telefono))
                        <div class="small text-muted">{{ auth()->user()->telefono }}</div>
                        @endif

                        <hr class="my-2">

                        {{-- Ir al resumen / historial / estadisticas desde el dropdown --}}
                        <a class="dropdown-item" href="{{ route('cliente.historial') }}">
                            <i class="bi bi-clock-history me-2"></i> Historial de compras
                        </a>

                        <a class="dropdown-item" href="{{ route('cliente.estadisticas') }}">
                            <i class="bi bi-bar-chart-line me-2"></i> Estadísticas
                        </a>

                        <a class="dropdown-item" href="{{ route('cliente.pedidos.index') }}">
                            <i class="bi bi-receipt me-2"></i> Mis pedidos
                        </a>

                        <a class="dropdown-item" href="{{ route('cliente.pagos.index') }}">
                            <i class="bi bi-credit-card me-2"></i> Métodos de pago
                        </a>

                        <a class="dropdown-item" href="{{ route('cliente.cuenta') }}">
                            <i class="bi bi-gear me-2"></i> Ajustes / Datos
                        </a>

                        <hr class="my-2">

                        <form method="POST" action="{{ route('logout') }}" class="mt-2">
                            @csrf
                            <button class="btn w-100 rounded-pill text-white"
                                style="background:#c51f2a;border-color:#c51f2a;">
                                <i class="bi bi-box-arrow-right me-1"></i> Cerrar sesión
                            </button>
                        </form>
                    </div>
                </div>
                @endauth

                {{-- MENÚ LATERAL --}}
                <button class="btn btn-outline-light rounded-pill"
                    type="button"
                    data-bs-toggle="offcanvas"
                    data-bs-target="#menuOffcanvas"
                    aria-controls="menuOffcanvas">
                    <i class="bi bi-list"></i>
                </button>
            </div>
        </div>
    </div>
</nav>

{{-- MENÚ LATERAL --}}
<div class="offcanvas offcanvas-end" tabindex="-1" id="menuOffcanvas" aria-labelledby="menuOffcanvasLabel">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title" id="menuOffcanvasLabel">Menú rápido</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
    </div>

    <div class="offcanvas-body">
        <div class="list-group">
            <a href="/" class="list-group-item list-group-item-action">Inicio</a>
            <a href="/menu" class="list-group-item list-group-item-action">Menú</a>
            <a href="/sucursales" class="list-group-item list-group-item-action">Sucursales</a>
            <a href="/contacto" class="list-group-item list-group-item-action">Contáctanos</a>

            {{-- ABRIR CARRITO desde menú lateral --}}
            <button type="button"
                class="list-group-item list-group-item-action d-flex align-items-center justify-content-between"
                id="btnOpenCartFromMenu">
                <span><i class="bi bi-cart3 me-2"></i> Carrito</span>
                <span class="badge rounded-pill bg-danger" id="cartBadge2">0</span>
            </button>

            @guest
            <a href="{{ route('login') }}" class="list-group-item list-group-item-action">Iniciar sesión</a>
            @endguest

            @auth
            @php
            $u = auth()->user();
            @endphp

            @if($u->hasRole('cliente'))
            <a href="{{ route('cliente.inicio') }}" class="list-group-item list-group-item-action">Panel Cliente</a>
            <a href="{{ route('cliente.pedidos.index') }}" class="list-group-item list-group-item-action">Mis pedidos</a>
            <a href="{{ route('cliente.pagos.index') }}" class="list-group-item list-group-item-action">Métodos de pago</a>
            <a href="{{ route('cliente.cuenta') }}" class="list-group-item list-group-item-action">Ajustes / Datos</a>
            @elseif($u->hasRole('vendedor'))
            <a href="{{ route('vendedor.dashboard') }}" class="list-group-item list-group-item-action">Panel Vendedor</a>
            <a href="{{ route('vendedor.cuenta') }}" class="list-group-item list-group-item-action">Ajustes / Datos</a>
            @elseif($u->hasRole('administrador'))
            <a href="{{ route('admin.dashboard') }}" class="list-group-item list-group-item-action">Panel Admin</a>
            <a href="{{ route('admin.cuenta') }}" class="list-group-item list-group-item-action">Ajustes / Datos</a>
            @endif

            <form method="POST" action="{{ route('logout') }}" class="mt-2">
                @csrf
                <button type="submit" class="list-group-item list-group-item-action text-danger">
                    Cerrar sesión
                </button>
            </form>
            @endauth
        </div>
    </div>
</div>

{{-- CARRITO lateral --}}
<div class="offcanvas offcanvas-end" tabindex="-1" id="cartOffcanvas" aria-labelledby="cartOffcanvasLabel">
    <div class="offcanvas-header border-bottom">
        <h5 class="offcanvas-title" id="cartOffcanvasLabel" style="font-weight:900;">
            <i class="bi bi-basket2 me-2"></i> Tus pedidos
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
    </div>

    <div class="offcanvas-body d-flex flex-column">
        {{-- Contenedor items --}}
        <div id="cartItems" class="flex-grow-1">
            <div class="text-muted small">Cargando carrito…</div>
        </div>

        {{-- Footer carrito --}}
        <div class="border-top pt-3">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <div class="fw-semibold fs-5">Total:</div>
                <div class="fw-bold fs-5" id="cartTotal">$0</div>
            </div>

            <div class="d-grid gap-2">
                <a href="{{ route('public.checkout.datos') }}"
                    class="btn btn-warning rounded-pill fw-semibold">
                    <i class="bi bi-credit-card me-1"></i> Ir a pagar
                </a>

                <button class="btn btn-outline-dark rounded-pill" id="btnClearCart" type="button">
                    Vaciar
                </button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    (function() {
        // ---------- Config ----------
        const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

        const ROUTES = {
            get: @json(route('public.cart.get')),
            add: @json(route('public.cart.add')),
            clear: @json(route('public.cart.clear')),
            base: @json(url('/cart')), // PATCH/DELETE: /cart/{id}
        };

        // ---------- Helpers ----------
        async function api(url, method = 'GET', data = null) {
            const opts = {
                method,
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    ...(csrf ? {
                        'X-CSRF-TOKEN': csrf
                    } : {}),
                    ...(data ? {
                        'Content-Type': 'application/json'
                    } : {})
                },
                body: data ? JSON.stringify(data) : null,
            };

            const res = await fetch(url, opts);
            const json = await res.json().catch(() => ({}));
            if (!res.ok) throw json;
            return json;
        }

        function money(n) {
            return new Intl.NumberFormat('es-MX', {
                style: 'currency',
                currency: 'MXN'
            }).format(n || 0);
        }

        function setBadges(count) {
            const b1 = document.getElementById('cartBadge');
            const b2 = document.getElementById('cartBadge2');
            if (b1) b1.textContent = String(count ?? 0);
            if (b2) b2.textContent = String(count ?? 0);
        }

        function renderCart(payload) {
            const itemsWrap = document.getElementById('cartItems');
            const totalEl = document.getElementById('cartTotal');

            const count = payload?.summary?.count ?? 0;
            const total = payload?.summary?.total ?? 0;

            setBadges(count);
            if (totalEl) totalEl.textContent = money(total);

            if (!itemsWrap) return;

            const items = payload?.items || [];
            if (!items.length) {
                itemsWrap.innerHTML = `
                <div class="text-center text-muted py-4">
                    <i class="bi bi-cart3" style="font-size:2rem;"></i>
                    <div class="mt-2">Tu carrito está vacío.</div>
                </div>
            `;
                return;
            }

            itemsWrap.innerHTML = items.map(it => `
            <div class="d-flex gap-3 align-items-start py-3 border-bottom">
                <div class="rounded-3 overflow-hidden bg-light" style="width:64px;height:64px;flex:0 0 auto;">
                    ${it.image ? `<img src="${it.image}" style="width:100%;height:100%;object-fit:cover;">` : ''}
                </div>

                <div class="flex-grow-1">
                    <div class="fw-semibold">${it.name}</div>
                    <div class="text-muted small">${money(it.price)} c/u</div>

                    <div class="d-flex align-items-center gap-2 mt-2">
                        <button class="btn btn-sm btn-outline-dark rounded-pill btnQty"
                                data-id="${it.id}" data-op="minus">
                            <i class="bi bi-dash"></i>
                        </button>

                        <span class="fw-semibold cartQty" data-id="${it.id}"
                              style="min-width:24px; text-align:center;">${it.qty}</span>

                        <button class="btn btn-sm btn-outline-dark rounded-pill btnQty"
                                data-id="${it.id}" data-op="plus">
                            <i class="bi bi-plus"></i>
                        </button>

                        <button class="btn btn-sm btn-outline-danger rounded-pill ms-auto btnRemove"
                                data-id="${it.id}">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                </div>
            </div>
        `).join('');
        }

        async function refreshCart() {
            const payload = await api(ROUTES.get);
            renderCart(payload);
            return payload;
        }

        // ---------- API pública para otras páginas (menu, etc.) ----------
        window.GaterillasCart = {
            refresh: refreshCart,
            async add(varianteId, qty = 1) {
                const payload = await api(ROUTES.add, 'POST', {
                    variante_id: Number(varianteId),
                    qty: Number(qty)
                });
                renderCart(payload);
                return payload;
            },
            async updateQty(varianteId, qty) {
                const payload = await api(`${ROUTES.base}/${varianteId}`, 'PATCH', {
                    qty: Number(qty)
                });
                renderCart(payload);
                return payload;
            },
            async remove(varianteId) {
                const payload = await api(`${ROUTES.base}/${varianteId}`, 'DELETE');
                renderCart(payload);
                return payload;
            },
            async clear() {
                const payload = await api(ROUTES.clear, 'POST');
                renderCart(payload);
                return payload;
            }
        };

        // ---------- Eventos globales (sirve en TODAS las páginas) ----------
        document.addEventListener('DOMContentLoaded', async () => {
            // Carga carrito al entrar a cualquier página
            try {
                await refreshCart();
            } catch (e) {
                console.error(e);
            }

            // Abrir carrito desde menú lateral: cierra menú y abre carrito
            const btnFromMenu = document.getElementById('btnOpenCartFromMenu');
            if (btnFromMenu) {
                btnFromMenu.addEventListener('click', () => {
                    const menuEl = document.getElementById('menuOffcanvas');
                    const cartEl = document.getElementById('cartOffcanvas');
                    if (!menuEl || !cartEl) return;

                    const menu = bootstrap.Offcanvas.getInstance(menuEl) || new bootstrap.Offcanvas(menuEl);
                    const cart = bootstrap.Offcanvas.getInstance(cartEl) || new bootstrap.Offcanvas(cartEl);

                    menu.hide();
                    setTimeout(() => cart.show(), 200);
                });
            }

            // Refrescar cuando abres el carrito
            document.getElementById('btnOpenCart')?.addEventListener('click', () => {
                refreshCart().catch(console.error);
            });

            // Vaciar (REAL) usando API
            document.getElementById('btnClearCart')?.addEventListener('click', async () => {
                try {
                    await window.GaterillasCart.clear();
                } catch (e) {
                    alert(e?.message || 'No se pudo vaciar.');
                }
            });
        });

        // Delegación para +/−/eliminar dentro del carrito (también global)
        document.addEventListener('click', async (ev) => {
            const qtyBtn = ev.target.closest('.btnQty');
            const rmBtn = ev.target.closest('.btnRemove');
            if (!qtyBtn && !rmBtn) return;

            try {
                if (qtyBtn) {
                    const id = qtyBtn.getAttribute('data-id');
                    const op = qtyBtn.getAttribute('data-op');

                    const qtySpan = document.querySelector(`.cartQty[data-id="${id}"]`);
                    let qty = parseInt(qtySpan?.textContent || '1', 10);

                    qty = (op === 'plus') ? qty + 1 : qty - 1;
                    if (qty < 0) qty = 0;

                    await window.GaterillasCart.updateQty(id, qty);
                    return;
                }

                if (rmBtn) {
                    const id = rmBtn.getAttribute('data-id');
                    await window.GaterillasCart.remove(id);
                    return;
                }
            } catch (e) {
                alert(e?.message || 'Acción no realizada.');
            }
        });
    })();
</script>
@endpush