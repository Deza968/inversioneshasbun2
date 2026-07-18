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
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/app.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/productos.css') }}">
</head>

<body class="products-page">
    @include('partials.navbar')

    <main>
        <section class="products-hero">
            <div class="products-hero-copy">
                <span>NUESTROS PRODUCTOS</span>
                <h1>ENCUENTRA EL EQUIPO<br>IDEAL PARA TI</h1>
                <p>Tecnología de calidad para cada necesidad y presupuesto.</p>

                <div class="products-hero-actions">
                    <a href="#catalogo" class="catalog-btn">
                        VER CATÁLOGO
                        <span class="material-symbols-outlined">shopping_bag</span>
                    </a>
                    <a href="https://wa.me/51984110445" class="write-btn" target="_blank" rel="noopener noreferrer">
                        ESCRÍBENOS
                        <i class="fa-brands fa-whatsapp"></i>
                    </a>
                </div>
            </div>

            <div class="product-slider" data-product-slider>
                <button class="slider-btn prev" type="button" data-slider-prev aria-label="Producto anterior">
                    <i class="fa-solid fa-chevron-left"></i>
                </button>

                <div class="slider-track" data-slider-track>
                    @foreach ($featuredProducts as $index => $product)
                        <article class="slider-slide {{ $index === 0 ? 'active' : '' }}">
                            <img src="{{ asset($product->image) }}" alt="{{ $product->name }}"
                                 onerror="this.onerror=null;this.src='{{ $product->image_fallback }}';this.onerror=function(){this.src='{{ $product->image_online_fallback }}';this.onerror=null}">
                            <div>
                                <span>{{ $product->badge ?? $product->category }}</span>
                                <h2>{{ $product->name }}</h2>
                                <p>{{ $product->description ?: $product->specs }}</p>
                                <strong>@if ($product->sale_price) {{ $product->sale_price_formatted }} @else Consultar precio @endif</strong>
                            </div>
                        </article>
                    @endforeach
                </div>

                <button class="slider-btn next" type="button" data-slider-next aria-label="Siguiente producto">
                    <i class="fa-solid fa-chevron-right"></i>
                </button>

                <div class="slider-dots" data-slider-dots>
                    @foreach ($featuredProducts as $index => $product)
                        <button type="button" class="{{ $index === 0 ? 'active' : '' }}" data-slide-to="{{ $index }}" aria-label="Ver {{ $product->name }}"></button>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="need-section">
            <div class="favs-container">
                <header class="favs-header">
                    <h2 class="favs-title">
                        <span class="title-black">LAS CATEGORÍAS</span>
                        <span class="title-accent">FAVORITAS</span>
                    </h2>
                    <div class="favs-divider"></div>
                </header>

                <div class="favs-grid">
                    <a href="{{ url('/categoria/impresoras') }}" class="favs-card">
                        <span class="favs-card-name" style="justify-content:center;">Impresoras <i class="fa-solid fa-arrow-right"></i></span>
                        <div class="favs-card-image">
                            <img src="{{ asset('images/categorias/lineablanca.png') }}" alt="Impresoras" loading="lazy">
                        </div>
                    </a>

                    <a href="{{ url('/categoria/monitores') }}" class="favs-card">
                        <span class="favs-card-name" style="justify-content:center;">Monitor <i class="fa-solid fa-arrow-right"></i></span>
                        <div class="favs-card-image">
                            <img src="{{ asset('images/categorias/tele.png') }}" alt="Monitor" loading="lazy">
                        </div>
                    </a>

                    <a href="{{ url('/categoria/laptops') }}" class="favs-card">
                        <span class="favs-card-name" style="justify-content:center;">Laptops <i class="fa-solid fa-arrow-right"></i></span>
                        <div class="favs-card-image">
                            <img src="{{ asset('images/categorias/laptop.png') }}" alt="Laptops" loading="lazy">
                        </div>
                    </a>

                    <a href="{{ url('/categoria/seguridad') }}" class="favs-card">
                        <span class="favs-card-name" style="justify-content:center;">Seguridad <i class="fa-solid fa-arrow-right"></i></span>
                        <div class="favs-card-image">
                            <img src="{{ asset('images/categorias/camra.png') }}" alt="Seguridad" loading="lazy">
                        </div>
                    </a>

                    <a href="{{ url('/categoria/pc-computadoras') }}" class="favs-card">
                        <span class="favs-card-name" style="justify-content:center;">Computadoras <i class="fa-solid fa-arrow-right"></i></span>
                        <div class="favs-card-image">
                            <img src="{{ asset('images/categorias/computadora.png') }}" alt="PC y Computadoras" loading="lazy">
                        </div>
                    </a>

                </div>
            </div>
        </section>

        <section class="oferta-section">
            <div class="oferta-container">
                <h2 class="oferta-title">PRODUCTOS EN <span>OFERTA</span></h2>
                <div class="oferta-divider"></div>

                <div class="oferta-slider" data-oferta-slider>
                    <div class="os-track" data-os-track>
                        <div class="os-slide">
                            <img src="{{ asset('images/categorias/2.jpeg') }}" alt="Producto">
                        </div>
                        <div class="os-slide">
                            <img src="{{ asset('images/categorias/3.jpg') }}" alt="Producto">
                        </div>
                        <div class="os-slide">
                            <img src="{{ asset('images/categorias/descueto.jpeg') }}" alt="Producto">
                        </div>
                    </div>

                    <div class="os-dots" data-os-dots></div>
                </div>
            </div>
        </section>

        <section class="deltron-section">
            <div class="deltron-container">
                <h2 class="deltron-title">MONITORES <span>DELTRON</span></h2>
                <div class="deltron-divider"></div>
                <p class="deltron-sub">Los mejores monitores para tu setup</p>

                <div class="deltron-grid" id="deltron-monitores">
                    <div class="deltron-loading">Cargando productos...</div>
                </div>
            </div>
        </section>

        <section class="deltron-section" style="background:#f8f8f8">
            <div class="deltron-container">
                <h2 class="deltron-title">LAPTOPS <span>DELTRON</span></h2>
                <div class="deltron-divider"></div>
                <p class="deltron-sub">Portátiles para trabajo y estudio</p>

                <div class="deltron-grid" id="deltron-laptops">
                    <div class="deltron-loading">Cargando productos...</div>
                </div>
            </div>
        </section>

        <section class="deltron-section">
            <div class="deltron-container">
                <h2 class="deltron-title">COMPUTADORAS <span>DELTRON</span></h2>
                <div class="deltron-divider"></div>
                <p class="deltron-sub">PCs y desktops para cualquier necesidad</p>

                <div class="deltron-grid" id="deltron-computadoras">
                    <div class="deltron-loading">Cargando productos...</div>
                </div>
            </div>
        </section>

        <section class="deltron-section" style="background:#f8f8f8">
            <div class="deltron-container">
                <h2 class="deltron-title">CÁMARAS <span>SEGO</span></h2>
                <div class="deltron-divider"></div>
                <p class="deltron-sub">Videovigilancia profesional para tu negocio</p>

                <div class="deltron-grid" id="sego-cctv">
                    <div class="deltron-loading">Cargando productos...</div>
                </div>
            </div>
        </section>

        <section class="deltron-section">
            <div class="deltron-container">
                <h2 class="deltron-title">NETWORKING <span>SEGO</span></h2>
                <div class="deltron-divider"></div>
                <p class="deltron-sub">Equipos de red y conectividad</p>

                <div class="deltron-grid" id="sego-networking">
                    <div class="deltron-loading">Cargando productos...</div>
                </div>
            </div>
        </section>

        <section class="deltron-section" style="background:#f8f8f8">
            <div class="deltron-container">
                <h2 class="deltron-title">ALARMAS <span>SEGO</span></h2>
                <div class="deltron-divider"></div>
                <p class="deltron-sub">Protege tu hogar o negocio</p>

                <div class="deltron-grid" id="sego-alarmas">
                    <div class="deltron-loading">Cargando productos...</div>
                </div>
            </div>
        </section>

    </main>

    @include('partials.footer')

    <script>
        (() => {
            const slider = document.querySelector('[data-product-slider]');
            if (slider) {
                const slides = [...slider.querySelectorAll('.slider-slide')];
                const dots = [...slider.querySelectorAll('[data-slide-to]')];
                const prev = slider.querySelector('[data-slider-prev]');
                const next = slider.querySelector('[data-slider-next]');
                let current = 0;

                const showSlide = (index) => {
                    current = (index + slides.length) % slides.length;
                    slides.forEach((slide, slideIndex) => slide.classList.toggle('active', slideIndex === current));
                    dots.forEach((dot, dotIndex) => dot.classList.toggle('active', dotIndex === current));
                };

                prev?.addEventListener('click', () => showSlide(current - 1));
                next?.addEventListener('click', () => showSlide(current + 1));
                dots.forEach((dot) => dot.addEventListener('click', () => showSlide(Number(dot.dataset.slideTo))));

                if (slides.length > 1) {
                    setInterval(() => showSlide(current + 1), 3000);
                }
            }

            const dm = document.getElementById('deltron-monitores');
            if (dm) {
                fetch('/api/deltron/monitores')
                    .then(r => r.json())
                    .then(products => {
                        if (!products.length) {
                            dm.innerHTML = '<p class="deltron-loading">No hay productos disponibles.</p>';
                            return;
                        }
                        dm.innerHTML = products.map(p => {
                            const src = p.imagen_local
                                ? (p.imagen_local.startsWith('http') ? p.imagen_local : '/' + p.imagen_local)
                                : 'https://placehold.co/400x300/1a1a1a/ff1f4b?text=' + encodeURIComponent((p.name || p.brand || 'Monitor').substring(0, 25));
                            const hasPrice = p.sale_price > 0 || p.price > 0;
                            const sale = parseFloat(p.sale_price || 0);
                            const reg = parseFloat(p.price || 0);
                            const disc = reg > sale && sale > 0 ? Math.round((1 - sale/reg) * 100) : null;
                            const stockTxt = (p.stock || '').toLowerCase();
                            const stockClass = stockTxt.includes('agotado') || stockTxt.includes('sin stock') ? 'agotado' : (stockTxt.includes('stock') || /\d+/.test(stockTxt) ? '' : 'consultar');
                            const stockLabel = stockClass === 'agotado' ? 'Agotado' : (stockClass === 'consultar' ? 'Consultar stock' : 'En stock');
                            const specs = p.specs || p.description || '';
                            return `<article class="deltron-card">
                                <div class="deltron-card-img">
                                    <img src="${src}" alt="${p.name}" loading="lazy"
                                         onerror="this.onerror=null;this.src='https://placehold.co/400x300/1a1a1a/ff1f4b?text=${encodeURIComponent((p.name || p.brand || 'Monitor').substring(0, 25))}'">
                                </div>
                                <div class="deltron-card-body">
                                    <div class="deltron-card-name">${p.name}</div>
                                    ${specs ? `<div class="deltron-card-specs">${specs.substring(0, 120)}</div>` : ''}
                                    <div class="deltron-card-price">
                                        ${disc ? `<span class="old">S/ ${reg.toFixed(2)}</span>` : ''}
                                        <span class="current">${hasPrice ? 'S/ ' + (sale || reg).toFixed(2) : 'Consultar precio'}</span>
                                    </div>
                                    <div class="deltron-card-stock ${stockClass}">${stockLabel}</div>
                                    <a href="https://wa.me/51984110445?text=${encodeURIComponent('Quiero el monitor: ' + p.name)}" target="_blank" rel="noopener noreferrer" class="deltron-card-btn">Consultar</a>
                                </div>
                            </article>`;
                        }).join('');
                    })
                    .catch(() => {
                        dm.innerHTML = '<p class="deltron-loading">Error al cargar productos.</p>';
                    });
            }

            const renderDeltron = (id, cat, label) => {
                const el = document.getElementById(id);
                if (!el) return;
                fetch('/api/deltron/productos/' + cat)
                    .then(r => r.json())
                    .then(products => {
                        if (!products.length) {
                            el.innerHTML = '<p class="deltron-loading">No hay productos disponibles.</p>';
                            return;
                        }
                        el.innerHTML = products.map(p => {
                            const src = p.imagen_local
                                ? (p.imagen_local.startsWith('http') ? p.imagen_local : '/' + p.imagen_local)
                                : 'https://placehold.co/400x300/1a1a1a/ff1f4b?text=' + encodeURIComponent((p.name || 'Producto').substring(0, 25));
                            const hasPrice = p.sale_price > 0 || p.price > 0;
                            const sale = parseFloat(p.sale_price || 0);
                            const reg = parseFloat(p.price || 0);
                            const disc = reg > sale && sale > 0 ? Math.round((1 - sale/reg) * 100) : null;
                            const stockTxt = (p.stock || '').toLowerCase();
                            const stockClass = stockTxt.includes('agotado') || stockTxt.includes('sin stock') ? 'agotado' : (stockTxt.includes('stock') || /\d+/.test(stockTxt) ? '' : 'consultar');
                            const stockLabel = stockClass === 'agotado' ? 'Agotado' : (stockClass === 'consultar' ? 'Consultar stock' : 'En stock');
                            const specs = p.specs || p.description || '';
                            return `<article class="deltron-card">
                                <div class="deltron-card-img">
                                    <img src="${src}" alt="${p.name}" loading="lazy"
                                         onerror="this.onerror=null;this.src='https://placehold.co/400x300/1a1a1a/ff1f4b?text=${encodeURIComponent((p.name || 'Producto').substring(0, 25))}'">
                                </div>
                                <div class="deltron-card-body">
                                    <div class="deltron-card-name">${p.name}</div>
                                    ${specs ? `<div class="deltron-card-specs">${specs.substring(0, 120)}</div>` : ''}
                                    <div class="deltron-card-price">
                                        ${disc ? `<span class="old">S/ ${reg.toFixed(2)}</span>` : ''}
                                        <span class="current">${hasPrice ? 'S/ ' + (sale || reg).toFixed(2) : 'Consultar precio'}</span>
                                    </div>
                                    <div class="deltron-card-stock ${stockClass}">${stockLabel}</div>
                                    <a href="https://wa.me/51984110445?text=${encodeURIComponent('Quiero ' + label + ': ' + p.name)}" target="_blank" rel="noopener noreferrer" class="deltron-card-btn">Consultar</a>
                                </div>
                            </article>`;
                        }).join('');
                    })
                    .catch(() => {
                        el.innerHTML = '<p class="deltron-loading">Error al cargar productos.</p>';
                    });
            };
            renderDeltron('deltron-laptops', 'laptops', 'la laptop');
            renderDeltron('deltron-computadoras', 'computadoras', 'la computadora');

            const renderSego = (id, cat) => {
                const el = document.getElementById(id);
                if (!el) return;
                fetch('/api/sego/productos?cat=' + cat)
                    .then(r => r.json())
                    .then(products => {
                        if (!products.length) {
                            el.innerHTML = '<p class="deltron-loading">No hay productos disponibles.</p>';
                            return;
                        }
                        el.innerHTML = products.map(p => {
                            const src = p.image && !p.image.startsWith('//')
                                ? (p.image.startsWith('http') ? p.image : 'https://www.sego.com.pe' + p.image)
                                : 'https://placehold.co/400x300/1a1a1a/ff1f4b?text=' + encodeURIComponent(p.name.substring(0, 25));
                            return `<article class="deltron-card">
                                <div class="deltron-card-img">
                                    <img src="${src}" alt="${p.name}" loading="lazy"
                                         onerror="this.onerror=null;this.src='https://placehold.co/400x300/1a1a1a/ff1f4b?text=${encodeURIComponent(p.name.substring(0, 25))}'">
                                </div>
                                <div class="deltron-card-body">
                                    <div class="deltron-card-name">${p.name}</div>
                                    <div class="deltron-card-price">
                                        <span class="current">Consultar precio</span>
                                    </div>
                                    <a href="https://wa.me/51984110445?text=${encodeURIComponent('Quiero: ' + p.name)}" target="_blank" rel="noopener noreferrer" class="deltron-card-btn">Consultar</a>
                                </div>
                            </article>`;
                        }).join('');
                    })
                    .catch(() => {
                        el.innerHTML = '<p class="deltron-loading">Error al cargar productos.</p>';
                    });
            };
            renderSego('sego-cctv', 'cctv');
            renderSego('sego-networking', 'networking');
            renderSego('sego-alarmas', 'alarmas');

            const os = document.querySelector('[data-oferta-slider]');
            if (os) {
                const track = os.querySelector('[data-os-track]');
                const dots = os.querySelector('[data-os-dots]');
                const slides = [...track.children];
                let pos = 0;

                slides.forEach((_, i) => {
                    const btn = document.createElement('button');
                    btn.classList.toggle('active', i === 0);
                    btn.addEventListener('click', () => { pos = i; update(); });
                    dots.appendChild(btn);
                });

                const update = () => {
                    const w = slides[0].offsetWidth + 20;
                    track.scrollTo({ left: w * pos, behavior: 'smooth' });
                    dots.querySelectorAll('button').forEach((b, i) => b.classList.toggle('active', i === pos));
                };

                setInterval(() => {
                    pos = (pos + 1) % slides.length;
                    update();
                }, 3000);
            }
        })();


    </script>
</body>

</html>
