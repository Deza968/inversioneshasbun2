<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Servicios - Inversiones Hasbun</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo 1.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/logo 1.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/app.min.css') }}">
</head>

<body class="services-page">
    @include('partials.navbar')

    <main>
        <section class="services-hero">
            <div class="services-hero-copy">
                <span>NUESTROS SERVICIOS</span>
                <h1>SOLUCIONES TECNOLÓGICAS<br>A TU MEDIDA</h1>
                <p>
                    Ofrecemos servicios profesionales con calidad, responsabilidad
                    y garantía para hogares, negocios e instituciones.
                </p>
            </div>
        </section>

        <section class="services-list">
            <div class="services-title">
                <h2>NUESTROS <span>SERVICIOS</span></h2>
                <div class="line"></div>
            </div>

            <div class="service-card-grid">
                <article class="service-card">
                    <div class="service-card-image">
                        <img src="{{ asset('images/laptop.jpg') }}" alt="Laptop en servicio de venta de equipos">
                    </div>
                    <div class="service-card-copy">
                        <span class="material-symbols-outlined">laptop_mac</span>
                        <h3>VENTA DE EQUIPOS</h3>
                        <p>Contamos con una amplia variedad de computadoras, laptops y accesorios de las mejores marcas.</p>
                    </div>
                </article>

                <article class="service-card">
                    <div class="service-card-image">
                        <img src="{{ asset('images/ojo.jpg') }}" alt="Cámara de seguridad">
                    </div>
                    <div class="service-card-copy">
                        <span class="material-symbols-outlined">videocam</span>
                        <h3>CÁMARAS DE SEGURIDAD</h3>
                        <p>Instalación y configuración de sistemas de videovigilancia para hogares y negocios.</p>
                    </div>
                </article>

                <article class="service-card">
                    <div class="service-card-image">
                        <img src="{{ asset('images/amd.jpg') }}" alt="Computadora para servicio técnico">
                    </div>
                    <div class="service-card-copy">
                        <span class="material-symbols-outlined">construction</span>
                        <h3>SERVICIO TÉCNICO</h3>
                        <p>Mantenimiento, reparación y optimización de computadoras y laptops.</p>
                    </div>
                </article>

                <article class="service-card">
                    <div class="service-card-image">
                        <img src="{{ asset('images/logo.png') }}" alt="Redes y conectividad para negocios">
                    </div>
                    <div class="service-card-copy">
                        <span class="material-symbols-outlined">wifi</span>
                        <h3>REDES Y CONECTIVIDAD</h3>
                        <p>Instalación y configuración de redes cableadas e inalámbricas para empresas y hogares.</p>
                    </div>
                </article>

                <article class="service-card">
                    <div class="service-card-image">
                        <img src="{{ asset('images/impe.jpg') }}" alt="Impresora y suministros">
                    </div>
                    <div class="service-card-copy">
                        <span class="material-symbols-outlined">print</span>
                        <h3>IMPRESIÓN</h3>
                        <p>Venta y reparación de impresoras, tintas, tóner y suministros originales y compatibles.</p>
                    </div>
                </article>

                <article class="service-card">
                    <div class="service-card-image">
                        <img src="{{ asset('images/laptop.png') }}" alt="Soporte técnico especializado">
                    </div>
                    <div class="service-card-copy">
                        <span class="material-symbols-outlined">headset_mic</span>
                        <h3>SOPORTE TÉCNICO</h3>
                        <p>Asesoría y soporte técnico especializado para resolver tus dudas y problemas tecnológicos.</p>
                    </div>
                </article>
            </div>
        </section>

        <section class="service-reasons">
            <div class="services-title dark">
                <h2>¿POR QUÉ <span>ELEGIR NUESTROS SERVICIOS?</span></h2>
                <div class="line"></div>
            </div>

            <div class="reason-grid">
                <article>
                    <span class="material-symbols-outlined">check_circle</span>
                    <h3>PROFESIONALES EXPERTOS</h3>
                    <p>Contamos con técnicos capacitados y con experiencia.</p>
                </article>

                <article>
                    <span class="material-symbols-outlined">check_circle</span>
                    <h3>SERVICIO GARANTIZADO</h3>
                    <p>Brindamos garantía en todos nuestros servicios y productos.</p>
                </article>

                <article>
                    <span class="material-symbols-outlined">check_circle</span>
                    <h3>ATENCIÓN PERSONALIZADA</h3>
                    <p>Nos adaptamos a tus necesidades y te damos la mejor solución.</p>
                </article>

                <article>
                    <span class="material-symbols-outlined">check_circle</span>
                    <h3>PRECIOS COMPETITIVOS</h3>
                    <p>Ofrecemos precios justos con la mejor relación calidad-precio.</p>
                </article>

                <article>
                    <span class="material-symbols-outlined">check_circle</span>
                    <h3>SOPORTE CONTINUO</h3>
                    <p>Estamos siempre disponibles para ayudarte.</p>
                </article>

                <article>
                    <span class="material-symbols-outlined">check_circle</span>
                    <h3>TECNOLOGÍA DE CALIDAD</h3>
                    <p>Trabajamos con equipos y herramientas de última generación.</p>
                </article>
            </div>
        </section>
    </main>

    @include('partials.footer')
</body>

</html>
