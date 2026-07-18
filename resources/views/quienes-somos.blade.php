<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quiénes Somos - Inversiones Hasbun</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo 1.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/logo 1.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/app.min.css') }}">
</head>

<body class="about-page">
    @include('partials.navbar')

    <main>
        <section class="about-hero">
            <div class="about-hero-content">
                <span>QUIÉNES SOMOS</span>
                <h1>CONOCE NUESTRA HISTORIA<br>Y LO QUE HACEMOS</h1>
                <p>
                    Somos Inversiones Hasbun SRL, una empresa peruana especializada en brindar
                    Servicios Tecnológicos Integrales, proponiendo un paquete de soluciones a la
                    medida, que revoluciona drásticamente la manera de brindar Servicios IT.
                </p>
            </div>
        </section>

        <section class="about-history">
            <div class="history-photo">
                <img src="{{ asset('images/logo.png') }}" alt="Tienda de Inversiones Hasbun">
            </div>

            <div class="history-copy">
                <h2>NUESTRA <span>HISTORIA</span></h2>
                <p>
                    Inversiones Hasbun SRL inició sus actividades con el objetivo de brindar
                    soluciones tecnológicas confiables y de calidad en la provincia de Sicuani - Cusco.
                </p>
                <p>
                    Contamos con profesionales con el principal deseo de ofrecer soluciones a los
                    clientes, aportando conocimientos, experiencia e ideas innovadoras, altamente
                    calificados para afrontar proyectos en Tecnología Informática de diferentes
                    complejidades. Prestamos servicio a pequeñas, medianas y grandes empresas,
                    entidades de gobierno y ONG's con la misma calidad de servicio.
                </p>

                <div class="years-box">
                    <span class="material-symbols-outlined">calendar_month</span>
                    <div>
                        <h3>Más de 10 años</h3>
                        <p>brindando soluciones tecnológicas</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="mission-vision">
            <div class="mv-item">
                <span class="material-symbols-outlined">track_changes</span>
                <div>
                    <h3>MISIÓN</h3>
                    <p>
                        Contribuir a la adaptación de la era informática, a través de soluciones
                        integrales en tecnología para el sector empresarial, educativo, privado y
                        público y asesorar instituciones de nuestra provincia a implementar un
                        modelo de competencias tecnológicas para la productividad.
                    </p>
                </div>
            </div>

            <div class="mv-divider"></div>

            <div class="mv-item">
                <span class="material-symbols-outlined">visibility</span>
                <div>
                    <h3>VISIÓN</h3>
                    <p>
                        Ser la mejor empresa integradora, especializada en brindar soluciones en
                        tecnologías de la información y comunicaciones. Ser la empresa líder en la
                        distribución de Soluciones Tecnológicas en Educación, Empresarial, Privadas
                        y Públicas, implementando un nuevo modelo de habilidades tecnológicas para
                        mejorar la productividad.
                    </p>
                </div>
            </div>
        </section>

        <section class="about-values">
            <div class="about-title">
                <h2>NUESTRO <span>MODELO DE NEGOCIO</span></h2>
                <div class="line"></div>
            </div>

            <div class="about-service-grid">
                <article>
                    <span class="material-symbols-outlined">handshake</span>
                    <h3>HONESTIDAD Y TRANSPARENCIA</h3>
                    <p>Actuamos con integridad en cada relación comercial.</p>
                </article>

                <article>
                    <span class="material-symbols-outlined">star</span>
                    <h3>FOCO EN EXCELENCIA</h3>
                    <p>Buscamos la más alta calidad en cada servicio que brindamos.</p>
                </article>

                <article>
                    <span class="material-symbols-outlined">lightbulb</span>
                    <h3>CREATIVIDAD</h3>
                    <p>Innovamos constantemente para ofrecer soluciones originales y efectivas.</p>
                </article>

                <article>
                    <span class="material-symbols-outlined">tune</span>
                    <h3>CUSTOMIZACIÓN</h3>
                    <p>Adaptamos cada solución a las necesidades específicas de nuestros clientes.</p>
                </article>

                <article>
                    <span class="material-symbols-outlined">speed</span>
                    <h3>EFICIENCIA</h3>
                    <p>Optimizamos recursos y tiempos para maximizar resultados.</p>
                </article>

                <article>
                    <span class="material-symbols-outlined">groups</span>
                    <h3>EQUIPO DE ALTO DESEMPEÑO</h3>
                    <p>Profesionales capacitados y comprometidos con la excelencia.</p>
                </article>
            </div>
        </section>

        <section class="about-values">
            <div class="about-title">
                <h2>NUESTROS <span>VALORES</span></h2>
                <div class="line"></div>
            </div>

            <div class="about-service-grid">
                <article>
                    <span class="material-symbols-outlined">diversity_3</span>
                    <h3>GENTE</h3>
                    <p>
                        Inversiones Hasbun tiene la firme convicción que el activo más valioso
                        que posee es su personal. Nuestras iniciativas están orientadas a proveer
                        el bienestar de nuestros empleados a través de la creación de zonas de
                        oportunidad para desarrollar todo su potencial.
                    </p>
                </article>

                <article>
                    <span class="material-symbols-outlined">handshake</span>
                    <h3>CLIENTE</h3>
                    <p>
                        Inversiones Hasbun tiene la firme convicción que nuestros clientes son
                        nuestros socios de negocio. Nuestro principal objetivo es servirlos como
                        nos gusta servirnos a nosotros mismos.
                    </p>
                </article>
            </div>
        </section>

        <section class="what-we-do">
            <div class="about-title">
                <h2>¿QUÉ <span>HACEMOS?</span></h2>
                <div class="line"></div>
            </div>

            <div class="about-service-grid">
                <article>
                    <span class="material-symbols-outlined">laptop_mac</span>
                    <h3>VENTA DE EQUIPOS</h3>
                    <p>Computadoras, laptops y accesorios de las mejores marcas.</p>
                </article>

                <article>
                    <span class="material-symbols-outlined">videocam</span>
                    <h3>CÁMARAS DE SEGURIDAD</h3>
                    <p>Instalación de sistemas de videovigilancia para hogares y negocios.</p>
                </article>

                <article>
                    <span class="material-symbols-outlined">construction</span>
                    <h3>SERVICIO TÉCNICO</h3>
                    <p>Mantenimiento y reparación de computadoras, impresoras y más.</p>
                </article>

                <article>
                    <span class="material-symbols-outlined">wifi</span>
                    <h3>REDES Y CONECTIVIDAD</h3>
                    <p>Instalación y configuración de redes cableadas e inalámbricas.</p>
                </article>

                <article>
                    <span class="material-symbols-outlined">print</span>
                    <h3>IMPRESIÓN</h3>
                    <p>Venta de impresoras, tintas, tóner y suministros.</p>
                </article>

                <article>
                    <span class="material-symbols-outlined">headset_mic</span>
                    <h3>SOPORTE TÉCNICO</h3>
                    <p>Asesoría y soporte técnico especializado para nuestros clientes.</p>
                </article>
            </div>
        </section>

        <section class="why-choose">
            <div class="about-title dark">
                <h2>¿POR QUÉ <span>ELEGIRNOS?</span></h2>
                <div class="line"></div>
            </div>

            <div class="why-grid">
                <article>
                    <span class="material-symbols-outlined">check_circle</span>
                    <h3>ATENCIÓN PERSONALIZADA</h3>
                    <p>Nos adaptamos a las necesidades de cada cliente.</p>
                </article>

                <article>
                    <span class="material-symbols-outlined">check_circle</span>
                    <h3>PRODUCTOS DE CALIDAD</h3>
                    <p>Trabajamos con marcas líderes del mercado.</p>
                </article>

                <article>
                    <span class="material-symbols-outlined">check_circle</span>
                    <h3>GARANTÍA EN SERVICIOS</h3>
                    <p>Brindamos garantía en todos nuestros trabajos.</p>
                </article>

                <article>
                    <span class="material-symbols-outlined">check_circle</span>
                    <h3>SOPORTE TÉCNICO PROFESIONAL</h3>
                    <p>Contamos con técnicos especializados y capacitados.</p>
                </article>

                <article>
                    <span class="material-symbols-outlined">check_circle</span>
                    <h3>EXPERIENCIA Y CONFIANZA</h3>
                    <p>Más de 10 años ofreciendo soluciones tecnológicas.</p>
                </article>

                <article>
                    <span class="material-symbols-outlined">check_circle</span>
                    <h3>ATENCIÓN RÁPIDA Y EFICIENTE</h3>
                    <p>Respondemos con rapidez y eficiencia a cada solicitud.</p>
                </article>
            </div>
        </section>

        <section class="about-brands">
            <div class="about-title">
                <h2>MARCAS QUE <span>TRABAJAMOS</span></h2>
                <div class="line"></div>
            </div>

            <div class="brand-grid">
                <a href="{{ url('/productos?marca=HP') }}"><img src="{{ asset('images/marcas/hp.png') }}" alt="HP"></a>
                <a href="{{ url('/productos?marca=Dell') }}"><img src="{{ asset('images/marcas/dell.png') }}" alt="Dell"></a>
                <a href="{{ url('/productos?marca=Lenovo') }}"><img src="{{ asset('images/marcas/lenovo.png') }}" alt="Lenovo"></a>
                <a href="{{ url('/productos?marca=Epson') }}"><img src="{{ asset('images/marcas/epson.png') }}" alt="Epson"></a>
                <a href="{{ url('/productos?marca=TP-Link') }}"><img src="{{ asset('images/marcas/tplink.png') }}" alt="TP-Link"></a>
                <a href="{{ url('/productos?marca=Intel') }}"><img src="{{ asset('images/marcas/intel.png') }}" alt="Intel"></a>
            </div>
        </section>
    </main>

    @include('partials.footer')
</body>

</html>
