<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catálogo Deltron - Inversiones Hasbun</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo 1.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/app.min.css') }}">
</head>
<body class="deltron-page">
    @include('partials.navbar')

    <main>
        <div class="deltron-hero">
            <div class="deltron-hero-content">
                <span class="deltron-hero-tag">CATÁLOGO DELTRON</span>
                <h1>Productos de <span>Tecnología</span></h1>
                <p>Equipos originales, las mejores marcas y precios corporativos para tu empresa u hogar.</p>
            </div>
        </div>

        <div class="deltron-container">
            <div class="deltron-layout">
                <aside class="deltron-sidebar">
                    <div class="deltron-sidebar-inner">
                        <h3 class="deltron-sidebar-title"><i class="fa-solid fa-sliders"></i> Filtrar</h3>

                        <form method="GET" action="{{ route('deltron.catalogo') }}" id="deltron-form">
                            <div class="deltron-search">
                                <i class="fa-solid fa-search"></i>
                                <input type="search" name="q" placeholder="Buscar producto..." value="{{ $filters['q'] }}">
                                @if ($filters['q'])
                                    <a href="{{ route('deltron.catalogo') }}" class="deltron-search-clear"><i class="fa-solid fa-xmark"></i></a>
                                @endif
                            </div>

                            <div class="deltron-filter-section">
                                <h4>Categoría</h4>
                                <div class="deltron-filter-options">
                                    <a href="{{ route('deltron.catalogo', array_merge(request()->except(['categoria', 'page']), ['categoria' => ''])) }}"
                                       class="deltron-filter-link {{ !$filters['categoria'] ? 'active' : '' }}">
                                        Todas <span>({{ $categories->sum('total') }})</span>
                                    </a>
                                    @foreach ($categories as $cat)
                                        <a href="{{ route('deltron.catalogo', array_merge(request()->except(['categoria', 'page']), ['categoria' => $cat->category])) }}"
                                           class="deltron-filter-link {{ $filters['categoria'] === $cat->category ? 'active' : '' }}">
                                            {{ $cat->category }} <span>({{ $cat->total }})</span>
                                        </a>
                                    @endforeach
                                </div>
                            </div>

                            <div class="deltron-filter-section">
                                <h4>Marca</h4>
                                <div class="deltron-filter-options">
                                    <a href="{{ route('deltron.catalogo', array_merge(request()->except(['marca', 'page']), ['marca' => ''])) }}"
                                       class="deltron-filter-link {{ !$filters['marca'] ? 'active' : '' }}">
                                        Todas
                                    </a>
                                    @foreach ($brands as $b)
                                        <a href="{{ route('deltron.catalogo', array_merge(request()->except(['marca', 'page']), ['marca' => $b->brand])) }}"
                                           class="deltron-filter-link {{ $filters['marca'] === $b->brand ? 'active' : '' }}">
                                            {{ $b->brand }} <span>({{ $b->total }})</span>
                                        </a>
                                    @endforeach
                                </div>
                            </div>

                            <input type="hidden" name="orden" value="{{ $filters['orden'] }}">
                            <input type="hidden" name="por_pagina" value="{{ $filters['por_pagina'] }}">
                        </form>
                    </div>
                </aside>

                <div class="deltron-main">
                    <div class="deltron-toolbar">
                        <div class="deltron-toolbar-left">
                            <p class="deltron-count">
                                {{ $products->firstItem() }}–{{ $products->lastItem() }} de
                                <strong>{{ $products->total() }}</strong> productos
                            </p>
                            <button class="deltron-filter-mobile" onclick="document.querySelector('.deltron-sidebar').classList.toggle('open')">
                                <i class="fa-solid fa-sliders"></i> Filtros
                            </button>
                        </div>
                        <div class="deltron-toolbar-right">
                            <label class="deltron-sort">
                                Ordenar:
                                <select name="orden" form="deltron-form" onchange="this.form.submit()">
                                    <option value="nombre" {{ $filters['orden'] === 'nombre' ? 'selected' : '' }}>Nombre A-Z</option>
                                    <option value="precio_asc" {{ $filters['orden'] === 'precio_asc' ? 'selected' : '' }}>Menor precio</option>
                                    <option value="precio_desc" {{ $filters['orden'] === 'precio_desc' ? 'selected' : '' }}>Mayor precio</option>
                                </select>
                            </label>
                            <label class="deltron-perpage">
                                <select name="por_pagina" form="deltron-form" onchange="this.form.submit()">
                                    <option value="24" {{ $filters['por_pagina'] == 24 ? 'selected' : '' }}>24</option>
                                    <option value="48" {{ $filters['por_pagina'] == 48 ? 'selected' : '' }}>48</option>
                                    <option value="96" {{ $filters['por_pagina'] == 96 ? 'selected' : '' }}>96</option>
                                </select> / pág
                            </label>
                        </div>
                    </div>

                    <div class="deltron-grid">
                        @forelse ($products as $product)
                            <article class="deltron-card">
                                <div class="deltron-card-img">
                                    <img
                                        src="{{ $product->imagen_local ? asset($product->imagen_local) : asset($product->image) }}"
                                        alt="{{ $product->name }}"
                                        loading="lazy"
                                        onerror="this.onerror=null;this.src='{{ $product->image_fallback }}';this.onerror=function(){this.src='{{ $product->image_online_fallback }}';this.onerror=null}"
                                    >
                                    @if ($product->brand)
                                        <span class="deltron-card-brand">{{ $product->brand }}</span>
                                    @endif
                                </div>
                                <div class="deltron-card-body">
                                    <h3 class="deltron-card-name">{{ $product->name }}</h3>
                                    <p class="deltron-card-code">{{ $product->code ? "Código: {$product->code}" : '' }}</p>
                                    <div class="deltron-card-price">
                                        @if ($product->sale_price)
                                            <span class="deltron-price-soles">S/</span>
                                            <span class="deltron-price-amount">{{ number_format($product->sale_price, 2) }}</span>
                                        @else
                                            <span class="deltron-price-consult">Consultar precio</span>
                                        @endif
                                    </div>
                                    <div class="deltron-card-stock {{ $product->stock_badge }}">
                                        <i class="fa-solid fa-circle"></i>
                                        @switch($product->stock_badge)
                                            @case('disponible') En stock @break
                                            @case('agotado') Agotado @break
                                            @default Consultar stock
                                        @endswitch
                                    </div>
                                </div>
                                <div class="deltron-card-actions">
                                    <a href="https://wa.me/51984110445?text=Hola,%20quiero%20informacion%20del%20producto:%20{{ urlencode($product->name) }}%20(Código:%20{{ $product->code }})"
                                       target="_blank" rel="noopener noreferrer" class="deltron-btn-detail">
                                        <i class="fa-regular fa-eye"></i> Ver detalle
                                    </a>
                                    <a href="https://wa.me/51984110445?text=Hola,%20quiero%20comprar:%20{{ urlencode($product->name) }}%20(Código:%20{{ $product->code }})"
                                       target="_blank" rel="noopener noreferrer" class="deltron-btn-buy">
                                        <i class="fa-brands fa-whatsapp"></i> Comprar
                                    </a>
                                </div>
                            </article>
                        @empty
                            <div class="deltron-empty">
                                <i class="fa-regular fa-box-open"></i>
                                <h3>No se encontraron productos</h3>
                                <p>Intenta con otros términos de búsqueda o filtros.</p>
                                <a href="{{ route('deltron.catalogo') }}" class="deltron-btn-reset">Limpiar filtros</a>
                            </div>
                        @endforelse
                    </div>

                    @if ($products->hasPages())
                        <div class="deltron-pagination">
                            {{ $products->appends(request()->except('page'))->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="deltron-banner">
            <div class="deltron-banner-content">
                <div class="deltron-banner-icon">
                    <i class="fa-brands fa-whatsapp"></i>
                </div>
                <div class="deltron-banner-text">
                    <h3>¿Necesitas asesoría?</h3>
                    <p>Nuestro equipo te ayuda a elegir el producto ideal para tu proyecto.</p>
                </div>
                <a href="https://wa.me/51984110445" target="_blank" rel="noopener noreferrer" class="deltron-banner-btn">
                    <i class="fa-brands fa-whatsapp"></i> Consultar ahora
                </a>
            </div>
        </div>
    </main>

    @include('partials.footer')
</body>
</html>
