<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Productos - Inversiones Hasbun</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo 1.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/logo 1.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=Material+Symbols+Outlined" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/app.min.css') }}">
</head>

<body class="alt-products-page">
    @include('partials.navbar')

    <main>
        <div class="alt-breadcrumb">
            <a href="/">Inicio</a>
            <i class="fa-solid fa-chevron-right"></i>
            <span>Productos</span>
        </div>

        <div class="alt-container">
            <section class="alt-catalog" id="alt-catalog">

                <aside class="alt-sidebar" data-alt-sidebar>
                    <div class="alt-sidebar-header">
                        <h2><i class="fa-solid fa-filter"></i> Filtrar</h2>
                        <button class="alt-sidebar-close" data-alt-close type="button"><i class="fa-solid fa-xmark"></i></button>
                    </div>

                    <div class="alt-sidebar-scroll">

                        <div class="alt-sbar-section">
                            <h3>Buscar</h3>
                            <div class="alt-search">
                                <i class="fa-solid fa-magnifying-glass"></i>
                                <input type="search" placeholder="Buscar en resultados..." data-alt-search>
                            </div>
                        </div>

                        <div class="alt-sbar-section">
                            <div class="alt-sbar-head" data-alt-toggle="categoria">
                                <h3>Categoría</h3>
                                <i class="fa-solid fa-chevron-down"></i>
                            </div>
                            <div class="alt-sbar-body" data-alt-body="categoria">
                                @foreach ($categories as $category)
                                    <label class="alt-check">
                                        <input type="checkbox" value="{{ $category }}" data-alt-cat>
                                        <span class="alt-check-box"></span>
                                        <span class="alt-check-label">{{ $category }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <div class="alt-sbar-section">
                            <div class="alt-sbar-head" data-alt-toggle="marca">
                                <h3>Marca</h3>
                                <i class="fa-solid fa-chevron-down"></i>
                            </div>
                            <div class="alt-sbar-body" data-alt-body="marca">
                                @foreach ($brands as $brand)
                                    <label class="alt-check">
                                        <input type="checkbox" value="{{ $brand }}" name="marca" data-alt-srv>
                                        <span class="alt-check-box"></span>
                                        <span class="alt-check-label">{{ $brand }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <div class="alt-sbar-section">
                            <div class="alt-sbar-head" data-alt-toggle="ram">
                                <h3>RAM</h3>
                                <i class="fa-solid fa-chevron-down"></i>
                            </div>
                            <div class="alt-sbar-body" data-alt-body="ram">
                                @foreach ($ramValues as $ram => $count)
                                    <label class="alt-check">
                                        <input type="checkbox" value="{{ $ram }}" name="ram" data-alt-srv>
                                        <span class="alt-check-box"></span>
                                        <span class="alt-check-label">{{ $ram }}GB</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <div class="alt-sbar-section">
                            <div class="alt-sbar-head" data-alt-toggle="proveedor">
                                <h3>Proveedor</h3>
                                <i class="fa-solid fa-chevron-down"></i>
                            </div>
                            <div class="alt-sbar-body" data-alt-body="proveedor">
                                @foreach ($proveedors as $prov)
                                    <label class="alt-check">
                                        <input type="checkbox" value="{{ $prov }}" name="proveedor" data-alt-srv>
                                        <span class="alt-check-box"></span>
                                        <span class="alt-check-label">{{ $prov }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <div class="alt-sbar-section">
                            <div class="alt-sbar-head" data-alt-toggle="precio">
                                <h3>Precio</h3>
                                <i class="fa-solid fa-chevron-down"></i>
                            </div>
                            <div class="alt-sbar-body" data-alt-body="precio">
                                <div class="alt-price-range">
                                    <input type="number" placeholder="S/ min" data-alt-min>
                                    <span>—</span>
                                    <input type="number" placeholder="S/ max" data-alt-max>
                                </div>
                                <button class="alt-price-go" data-alt-price-go>Aplicar</button>
                            </div>
                        </div>

                        <div class="alt-sbar-section">
                            <div class="alt-sbar-head" data-alt-toggle="stock">
                                <h3>Stock</h3>
                                <i class="fa-solid fa-chevron-down"></i>
                            </div>
                            <div class="alt-sbar-body" data-alt-body="stock">
                                <label class="alt-check">
                                    <input type="checkbox" value="disponible" name="stock" data-alt-srv>
                                    <span class="alt-check-box"></span>
                                    <span class="alt-check-label">Disponible</span>
                                </label>
                                <label class="alt-check">
                                    <input type="checkbox" value="agotado" name="stock" data-alt-srv>
                                    <span class="alt-check-box"></span>
                                    <span class="alt-check-label">Agotado</span>
                                </label>
                                <label class="alt-check">
                                    <input type="checkbox" value="consultar" name="stock" data-alt-srv>
                                    <span class="alt-check-box"></span>
                                    <span class="alt-check-label">Consultar</span>
                                </label>
                            </div>
                        </div>

                        <button class="alt-clear" data-alt-clear>Limpiar filtros</button>
                    </div>
                </aside>

                <div class="alt-overlay" data-alt-overlay></div>

                <div class="alt-main">
                    <div class="alt-toolbar">
                        <button class="alt-filter-btn" data-alt-filter-btn type="button">
                            <i class="fa-solid fa-sliders"></i> Filtrar
                        </button>

                        <p class="alt-result-count">
                            <span data-alt-count>{{ $products->total() }}</span> resultados &mdash; Página {{ $products->currentPage() }} de {{ $products->lastPage() }}
                        </p>

                        <div class="alt-toolbar-right">
                            <label class="alt-sort-label">
                                Ordenar:
                                <select data-alt-sort>
                                    <option value="featured">Destacados</option>
                                    <option value="price_asc">Menor precio</option>
                                    <option value="price_desc">Mayor precio</option>
                                    <option value="name">Nombre A-Z</option>
                                </select>
                            </label>

                            <div class="alt-view-toggle">
                                <button class="alt-view-btn active" data-alt-view="grid" aria-label="Vista cuadrícula">
                                    <i class="fa-solid fa-grid-2"></i>
                                </button>
                                <button class="alt-view-btn" data-alt-view="list" aria-label="Vista lista">
                                    <i class="fa-solid fa-list"></i>
                                </button>
                            </div>

                            <a href="{{ url('/productos') }}" class="alt-view-switch" title="Ver diseño clásico">
                                <i class="fa-regular fa-eye"></i>
                            </a>
                        </div>
                    </div>

                    <div class="alt-grid" data-alt-grid data-alt-mode="grid">
                        @foreach ($products as $i => $product)
                            @php $discount = $product->discount_percent; @endphp
                            <article
                                class="alt-card"
                                style="--i: {{ $i }}"
                                data-name="{{ strtolower($product->name) }}"
                                data-category="{{ $product->category }}"
                                data-brand="{{ $product->brand }}"
                                data-proveedor="{{ $product->proveedor }}"
                                data-price="{{ $product->price }}"
                                data-order="{{ $product->sort_order }}"
                            >
                                <div class="ef-card">
                                    <a href="https://wa.me/51984110445?text=Hola,%20quiero%20consultar%20por%20{{ urlencode($product->name) }}" class="ef-card-img" target="_blank" rel="noopener noreferrer">
                                        <img
                                            src="{{ asset($product->image) }}"
                                            alt="{{ $product->name }}"
                                            loading="lazy"
                                            onerror="this.onerror=null;this.src='{{ $product->image_fallback }}';this.onerror=function(){this.src='{{ $product->image_online_fallback }}';this.onerror=null}"
                                        >
                                        @if ($discount)
                                            <div class="ef-badge-discount">-{{ $discount }}%</div>
                                        @endif
                                    </a>

                                    <div class="ef-card-body">
                                        @if ($product->brand)
                                            <div class="ef-brand">{{ $product->brand }}</div>
                                        @endif

                                        @if ($product->proveedor)
                                            <div class="ef-sold-by">Vendido por {{ $product->proveedor }}</div>
                                        @endif

                                        <strong class="ef-name">
                                            <a href="https://wa.me/51984110445?text=Hola,%20quiero%20consultar%20por%20{{ urlencode($product->name) }}" target="_blank" rel="noopener noreferrer">
                                                {{ $product->name }}
                                            </a>
                                        </strong>

                                        <div class="ef-price-box">
                                            @if ($product->sale_price)
                                                @if ($discount)
                                                    <span class="ef-old-price">
                                                        <span class="ef-price-label">Precio habitual</span>
                                                        <span class="ef-price">S/ {{ number_format($product->price, 2) }}</span>
                                                    </span>
                                                @endif
                                                <span class="ef-sale-price">
                                                    @if ($discount) <span class="ef-price-label">Precio especial</span> @endif
                                                    <span class="ef-price">{{ $product->sale_price_formatted }}</span>
                                                </span>
                                            @else
                                                <span class="ef-sale-price">
                                                    <span class="ef-price">Consultar precio</span>
                                                </span>
                                            @endif
                                        </div>

                                        <div class="ef-stock ef-stock--{{ $product->stock_badge }}">
                                            @switch($product->stock_badge)
                                                @case('disponible')
                                                    <span class="ef-stock-dot"></span> Disponible
                                                    @break
                                                @case('agotado')
                                                    <span class="ef-stock-dot"></span> Agotado
                                                    @break
                                                @default
                                                    <span class="ef-stock-dot"></span> Consultar stock
                                            @endswitch
                                        </div>

                                        <div class="ef-actions">
                                            <a href="https://wa.me/51984110445?text=Hola,%20quiero%20consultar%20por%20{{ urlencode($product->name) }}" target="_blank" rel="noopener noreferrer" class="ef-btn ef-btn--whatsapp">
                                                <i class="fa-brands fa-whatsapp"></i> Consultar
                                            </a>
                                            <a href="https://wa.me/51984110445?text=Hola,%20quiero%20consultar%20por%20{{ urlencode($product->name) }}" target="_blank" rel="noopener noreferrer" class="ef-btn ef-btn--info" aria-label="Más información">
                                                <i class="fa-regular fa-eye"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>

                    <div class="pagination-wrap">
                        {{ $products->links() }}
                    </div>
                </div>
            </section>
        </div>

        <div class="alt-whatsapp-float">
            <a href="https://wa.me/51984110445" target="_blank" rel="noopener noreferrer">
                <i class="fa-brands fa-whatsapp"></i> ¿Necesitas ayuda?
            </a>
        </div>
    </main>

    @include('partials.footer')

    <script>
        (() => {
            const grid = document.querySelector('[data-alt-grid]');
            if (!grid) return;
            const cards = [...grid.querySelectorAll('.alt-card')];

            const search = document.querySelector('[data-alt-search]');
            const sort = document.querySelector('[data-alt-sort]');
            const count = document.querySelector('[data-alt-count]');
            const clear = document.querySelector('[data-alt-clear]');
            const priceGo = document.querySelector('[data-alt-price-go]');

            const filterBtn = document.querySelector('[data-alt-filter-btn]');
            const sidebar = document.querySelector('[data-alt-sidebar]');
            const overlay = document.querySelector('[data-alt-overlay]');
            const sidebarClose = document.querySelector('[data-alt-close]');
            const viewBtns = [...document.querySelectorAll('[data-alt-view]')];

            // Accordion toggle
            const toggleHeads = [...document.querySelectorAll('[data-alt-toggle]')];
            toggleHeads.forEach(head => {
                head.addEventListener('click', () => {
                    const target = head.dataset.altToggle;
                    const body = document.querySelector(`[data-alt-body="${target}"]`);
                    if (body) {
                        body.classList.toggle('open');
                        head.classList.toggle('open');
                    }
                });
                const target = head.dataset.altToggle;
                const body = document.querySelector(`[data-alt-body="${target}"]`);
                if (body) body.classList.add('open');
            });

            filterBtn?.addEventListener('click', () => {
                sidebar?.classList.add('open');
                overlay?.classList.add('open');
            });

            sidebarClose?.addEventListener('click', () => {
                sidebar?.classList.remove('open');
                overlay?.classList.remove('open');
            });

            overlay?.addEventListener('click', () => {
                sidebar?.classList.remove('open');
                overlay?.classList.remove('open');
            });

            viewBtns.forEach(btn => {
                btn.addEventListener('click', () => {
                    viewBtns.forEach(b => b.classList.remove('active'));
                    btn.classList.add('active');
                    grid.dataset.altMode = btn.dataset.altView;
                });
            });

            // Build URL from current filters and navigate
            const buildUrl = () => {
                const params = new URLSearchParams();
                params.set('vista', 'alt');
                document.querySelectorAll('[data-alt-srv]:checked').forEach(cb => {
                    params.append(cb.name, cb.value);
                });
                const min = document.querySelector('[data-alt-min]')?.value;
                const max = document.querySelector('[data-alt-max]')?.value;
                if (min) params.set('precio_min', min);
                if (max) params.set('precio_max', max);
                return window.location.pathname + '?' + params.toString();
            };

            const navigate = () => { window.location.href = buildUrl(); };

            document.querySelectorAll('[data-alt-srv]').forEach(cb => {
                cb.addEventListener('change', navigate);
            });
            priceGo?.addEventListener('click', navigate);

            // Client-side search (within current page)
            const applySearch = () => {
                const term = (search?.value || '').trim().toLowerCase();
                let visible = 0;
                cards.forEach(card => {
                    const match = !term || (card.dataset.name || '').includes(term);
                    card.hidden = !match;
                    if (match) visible++;
                });
                if (count) count.textContent = visible;
            };
            search?.addEventListener('input', applySearch);

            // Client-side sort (within current page)
            const sortCards = () => {
                const sorted = [...cards].sort((a, b) => {
                    const v = sort?.value || 'featured';
                    if (v === 'price_asc') return parseFloat(a.dataset.price) - parseFloat(b.dataset.price);
                    if (v === 'price_desc') return parseFloat(b.dataset.price) - parseFloat(a.dataset.price);
                    if (v === 'name') return (a.dataset.name || '').localeCompare(b.dataset.name || '');
                    return parseInt(a.dataset.order) - parseInt(b.dataset.order);
                });
                sorted.forEach((card, i) => {
                    card.style.setProperty('--i', i);
                    grid.appendChild(card);
                });
            };
            sort?.addEventListener('change', sortCards);

            // Clear filters → navigate to base alt view
            clear?.addEventListener('click', () => {
                window.location.href = window.location.pathname + '?vista=alt';
            });

            // Check checkboxes based on URL params on load
            const params = new URLSearchParams(location.search);
            params.forEach((value, key) => {
                if (key === 'precio_min') {
                    document.querySelector('[data-alt-min]').value = value;
                } else if (key === 'precio_max') {
                    document.querySelector('[data-alt-max]').value = value;
                } else {
                    document.querySelectorAll(`[data-alt-srv][name="${key}"][value="${value}"]`).forEach(cb => cb.checked = true);
                }
            });
        })();
    </script>
</body>

</html>
