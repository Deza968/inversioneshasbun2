<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inversiones Hasbun</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo 1.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/logo 1.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/app.min.css') }}">
</head>

<body class="home-page">
    @include('partials.navbar')

    <main>
        <section class="home-hero">
            <div class="home-hero-copy">
                <span>EL LADO HUMANO DE LAS TIC</span>
                <h1>SOLUCIONES<br>TECNOLÓGICAS</h1>
                <p>
                    Somos una empresa peruana especializada en brindar Servicios Tecnológicos
                    Integrales, proponiendo soluciones a la medida que revolucionan la manera
                    de brindar Servicios IT.
                </p>

                <div class="home-actions">
                    <a href="https://wa.me/51984110445" target="_blank" rel="noopener noreferrer">
                        <i class="fa-brands fa-whatsapp"></i>
                        Contáctanos
                        <small>+51 984 110 445</small>
                    </a>
                    <a href="{{ url('/servicios') }}">Nuestros Servicios</a>
                </div>

                <div class="home-features">
                    <article>
                        <span class="material-symbols-outlined">verified_user</span>
                        <div>
                            <h3>GARANTÍA</h3>
                            <p>Calidad asegurada</p>
                        </div>
                    </article>

                    <article>
                        <span class="material-symbols-outlined">schedule</span>
                        <div>
                            <h3>SOPORTE 24/7</h3>
                            <p>Estamos siempre</p>
                        </div>
                    </article>

                    <article>
                        <span class="material-symbols-outlined">groups</span>
                        <div>
                            <h3>PROFESIONALES</h3>
                            <p>Expertos certificados</p>
                        </div>
                    </article>
                </div>
            </div>

            <div class="tech-orb" data-tech-orb aria-label="Soluciones tecnológicas destacadas">
                <div class="orb-glow"></div>
                <div class="orbit-stage" data-depth="10">
                    <span class="orbit-ring ring-red"></span>
                    <span class="orbit-ring ring-white"></span>
                    <span class="orbit-spark spark-one"></span>
                    <span class="orbit-spark spark-two"></span>
                    <span class="orbit-spark spark-three"></span>
                    <span class="orbit-spark spark-four"></span>

                    <div class="orb-core">
                        <img src="{{ asset('images/logo 1.png') }}" alt="Logo de Inversiones Hasbun">
                    </div>

                    <div class="orbit-path">
                        <article class="orbit-node node-top">
                            <span class="material-symbols-outlined">construction</span>
                            <strong>Reparación</strong>
                        </article>
                        <article class="orbit-node node-right">
                            <span class="material-symbols-outlined">laptop_mac</span>
                            <strong>Software</strong>
                        </article>
                        <article class="orbit-node node-bottom">
                            <span class="material-symbols-outlined">photo_camera</span>
                            <strong>Cámaras</strong>
                        </article>
                        <article class="orbit-node node-left">
                            <span class="material-symbols-outlined">shopping_cart</span>
                            <strong>Productos</strong>
                        </article>
                    </div>
                </div>
            </div>
        </section>

        <section class="home-about">
            <div class="home-about-image">
                <img src="{{ asset('images/logo.png') }}" alt="Tienda de Inversiones Hasbun" loading="lazy">
            </div>

            <div class="home-about-copy">
                <span>QUIÉNES SOMOS</span>
                <h2>Conoce nuestra historia</h2>
                <p>
                    Somos Inversiones Hasbun SRL, una empresa peruana especializada en
                    brindar Servicios Tecnológicos Integrales, proponiendo un paquete de
                    soluciones a la medida que revoluciona drásticamente la manera de
                    brindar Servicios IT.
                </p>
                <p>
                    Contamos con profesionales altamente calificados, con el principal deseo
                    de ofrecer soluciones a los clientes, aportando conocimientos, experiencia
                    e ideas innovadoras para afrontar proyectos en Tecnología Informática de
                    diferentes complejidades.
                </p>
                <a href="{{ url('/quienes-somos') }}">
                    Saber más sobre nosotros
                    <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>
        </section>

        <section class="home-services">
            <div class="home-section-title">
                <span>QUÉ OFRECEMOS</span>
                <h2>Soluciones para cada necesidad</h2>
            </div>

            <div class="home-service-grid">
                <article>
                    <span class="material-symbols-outlined">laptop_mac</span>
                    <h3>VENTA DE EQUIPOS</h3>
                    <p>Computadoras, laptops, impresoras y accesorios de las mejores marcas.</p>
                </article>

                <article>
                    <span class="material-symbols-outlined">videocam</span>
                    <h3>CÁMARAS DE SEGURIDAD</h3>
                    <p>Sistemas de videovigilancia para hogares y negocios.</p>
                </article>

                <article>
                    <span class="material-symbols-outlined">construction</span>
                    <h3>SERVICIO TÉCNICO</h3>
                    <p>Reparación y mantenimiento de equipos.</p>
                </article>

                <article>
                    <span class="material-symbols-outlined">wifi</span>
                    <h3>REDES</h3>
                    <p>Instalación y configuración de redes cableadas e inalámbricas.</p>
                </article>

                <article>
                    <span class="material-symbols-outlined">print</span>
                    <h3>IMPRESIÓN</h3>
                    <p>Impresoras, tintas, tóner y suministros originales y compatibles.</p>
                </article>

                <article>
                    <span class="material-symbols-outlined">headset_mic</span>
                    <h3>SOPORTE TÉCNICO</h3>
                    <p>Asesoría y soporte técnico personalizado.</p>
                </article>
            </div>
        </section>

        <section class="home-why">
            <div class="home-why-copy">
                <span>¿POR QUÉ ELEGIRNOS?</span>
                <h2>Más de 10 años brindando soluciones tecnológicas</h2>
                <p>
                    En la era digital actual, el capital más importante para cualquier organización
                    es su información. Por ello, una empresa sin inversión en tecnología es una
                    empresa sin potencial de crecimiento.
                </p>

                <div class="home-stats">
                    <article>
                        <span class="material-symbols-outlined">badge</span>
                        <h3>+10 años</h3>
                        <p>de experiencia</p>
                    </article>
                    <article>
                        <span class="material-symbols-outlined">groups</span>
                        <h3>+1000</h3>
                        <p>clientes satisfechos</p>
                    </article>
                    <article>
                        <span class="material-symbols-outlined">schedule</span>
                        <h3>24/7</h3>
                        <p>soporte constante</p>
                    </article>
                    <article>
                        <span class="material-symbols-outlined">favorite</span>
                        <h3>100%</h3>
                        <p>garantía de calidad</p>
                    </article>
                </div>
            </div>

            <div class="home-why-image">
                <img src="{{ asset('images/logo.png') }}" alt="Fachada de Inversiones Hasbun" loading="lazy">
            </div>
        </section>

        <section class="home-products">
            <div class="home-section-title">
                <span>PRODUCTOS DESTACADOS</span>
                <h2>Lo mejor en tecnología para ti</h2>
                <a href="{{ url('/productos') }}">Ver todos los productos <i class="fa-solid fa-arrow-right"></i></a>
            </div>

            <div class="home-product-row">
                @forelse ($featuredProducts as $product)
                    <article>
                        <img src="{{ asset($product->image) }}" alt="{{ $product->name }}" loading="lazy" onerror="this.onerror=null;this.src='{{ $product->image_fallback }}';this.onerror=function(){this.src='{{ $product->image_online_fallback }}';this.onerror=null}">
                        <h3>{{ $product->name }}</h3>
                        <strong>S/ {{ number_format($product->price, 0) }}</strong>
                        <a href="https://wa.me/51984110445?text=Hola,%20quiero%20consultar%20por%20{{ urlencode($product->name) }}" target="_blank" rel="noopener noreferrer">
                            <i class="fa-brands fa-whatsapp"></i>
                            Consultar
                        </a>
                    </article>
                @empty
                    <article>
                        <img src="{{ asset('images/laptop.png') }}" alt="Laptop Gamer ASUS">
                        <h3>Laptop Gamer ASUS</h3>
                        <strong>S/ 3,299</strong>
                        <a href="https://wa.me/51984110445" target="_blank" rel="noopener noreferrer">
                            <i class="fa-brands fa-whatsapp"></i>
                            Consultar
                        </a>
                    </article>
                @endforelse
            </div>
        </section>

        <section class="home-categories">
            <div class="home-section-title compact">
                <span>CATEGORÍAS DE COMPRA</span>
            </div>

            <div class="category-row">
                <a href="{{ url('/productos?categoria=Para estudiar') }}" class="category-card"><span class="material-symbols-outlined">school</span><img src="{{ asset('images/laptop.jpg') }}" alt="" loading="lazy"><h3>Para Estudiar</h3></a>
                <a href="{{ url('/productos?categoria=Zona gamer') }}" class="category-card"><span class="material-symbols-outlined">sports_esports</span><img src="{{ asset('images/amd.jpg') }}" alt="" loading="lazy"><h3>Zona Gamer</h3></a>
                <a href="{{ url('/productos?categoria=Para oficina') }}" class="category-card"><span class="material-symbols-outlined">business_center</span><img src="{{ asset('images/laptop.png') }}" alt="" loading="lazy"><h3>Para Oficina</h3></a>
                <a href="{{ url('/productos?categoria=Para diseño') }}" class="category-card"><span class="material-symbols-outlined">design_services</span><img src="{{ asset('images/laptop.jpg') }}" alt="" loading="lazy"><h3>Diseño y Edición</h3></a>
                <a href="{{ url('/productos?categoria=Seguridad') }}" class="category-card"><span class="material-symbols-outlined">shield</span><img src="{{ asset('images/ojo.jpg') }}" alt="" loading="lazy"><h3>Seguridad</h3></a>
                <a href="{{ url('/productos?categoria=Entretenimiento') }}" class="category-card"><span class="material-symbols-outlined">movie</span><img src="{{ asset('images/impe.jpg') }}" alt="" loading="lazy"><h3>Hogar y Entretenimiento</h3></a>
            </div>
        </section>

        <section class="home-brands">
            <div class="home-section-title compact">
                <span>MARCAS QUE TRABAJAMOS</span>
            </div>

            <div class="brand-strip">
                <a href="{{ url('/productos?marca=HP') }}"><img src="{{ asset('images/marcas/hp.png') }}" alt="HP"></a>
                <a href="{{ url('/productos?marca=Dell') }}"><img src="{{ asset('images/marcas/dell.png') }}" alt="Dell"></a>
                <a href="{{ url('/productos?marca=Lenovo') }}"><img src="{{ asset('images/marcas/lenovo.png') }}" alt="Lenovo"></a>
                <a href="{{ url('/productos?marca=Epson') }}"><img src="{{ asset('images/marcas/epson.png') }}" alt="Epson"></a>
                <a href="{{ url('/productos?marca=Canon') }}"><img src="{{ asset('images/marcas/canon.png') }}" alt="Canon"></a>
                <a href="{{ url('/productos?marca=Hikvision') }}"><img src="{{ asset('images/marcas/hikvision.png') }}" alt="Hikvision"></a>
                <a href="{{ url('/productos?marca=TP-Link') }}"><img src="{{ asset('images/marcas/tplink.png') }}" alt="TP-Link"></a>
                <a href="{{ url('/productos?marca=Intel') }}"><img src="{{ asset('images/marcas/intel.png') }}" alt="Intel"></a>
            </div>
        </section>

        <section class="home-whatsapp">
            <div>
                <i class="fa-brands fa-whatsapp"></i>
                <div>
                    <h2>¿NECESITAS ASESORÍA PERSONALIZADA?</h2>
                    <p>Escríbenos por WhatsApp y uno de nuestros asesores te ayudará.</p>
                </div>
            </div>
            <a href="https://wa.me/51984110445" target="_blank" rel="noopener noreferrer">
                ESCRIBIR POR WHATSAPP
                <i class="fa-solid fa-arrow-right"></i>
            </a>
        </section>
    </main>

    @include('partials.footer')

    <script>
        (() => {
            const orb = document.querySelector('[data-tech-orb]');

            if (!orb) {
                return;
            }

            orb.addEventListener('pointermove', (event) => {
                const rect = orb.getBoundingClientRect();
                const x = ((event.clientX - rect.left) / rect.width - 0.5) * 2;
                const y = ((event.clientY - rect.top) / rect.height - 0.5) * 2;

                orb.querySelectorAll('[data-depth]').forEach((element) => {
                    const depth = Number(element.dataset.depth || 0);
                    element.style.setProperty('--parallax-x', `${x * depth}px`);
                    element.style.setProperty('--parallax-y', `${y * depth}px`);
                });
            });

            orb.addEventListener('pointerleave', () => {
                orb.querySelectorAll('[data-depth]').forEach((element) => {
                    element.style.setProperty('--parallax-x', '0px');
                    element.style.setProperty('--parallax-y', '0px');
                });
            });
        })();
    </script>
</body>

</html>
