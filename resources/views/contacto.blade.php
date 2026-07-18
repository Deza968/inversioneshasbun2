<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contacto - Inversiones Hasbun</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo 1.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/logo 1.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/app.min.css') }}">
</head>

<body class="contact-page">
    @include('partials.navbar')

    <main>
        <section class="contact-hero">
            <div class="contact-hero-copy">
                <span>CONTÁCTANOS</span>
                <h1>ESTAMOS PARA<br><strong>AYUDARTE</strong></h1>
                <p>
                    ¿Tienes alguna consulta, necesitas asesoría o soporte técnico?
                    Comunícate con nosotros por el medio que prefieras.
                </p>

                <div class="hero-benefits">
                    <article>
                        <span class="material-symbols-outlined">shield</span>
                        <div>
                            <h3>Atención rápida</h3>
                            <p>Respondemos tus consultas a la brevedad.</p>
                        </div>
                    </article>

                    <article>
                        <span class="material-symbols-outlined">headset_mic</span>
                        <div>
                            <h3>Asesoría personalizada</h3>
                            <p>Te ayudamos a encontrar la mejor solución.</p>
                        </div>
                    </article>

                    <article>
                        <span class="material-symbols-outlined">verified</span>
                        <div>
                            <h3>Soporte técnico</h3>
                            <p>Profesionales listos para ayudarte.</p>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <section class="contact-methods">
            <div class="contact-title">
                <h2>ELIGE <span>TU MEDIO</span> DE CONTACTO</h2>
                <div class="line"></div>
            </div>

            <div class="method-grid">
                <article>
                    <i class="fa-brands fa-whatsapp"></i>
                    <h3>WHATSAPP</h3>
                    <p>Escríbenos directamente por WhatsApp.</p>
                    <a href="https://wa.me/51984110445" target="_blank" rel="noopener noreferrer">ESCRIBIR AHORA <i class="fa-brands fa-whatsapp"></i></a>
                </article>

                <article>
                    <span class="material-symbols-outlined">call</span>
                    <h3>TELÉFONO</h3>
                    <p>Llámanos para atención inmediata.</p>
                    <strong>+51 984 110 445</strong>
                </article>

                <article>
                    <span class="material-symbols-outlined">mail</span>
                    <h3>CORREO</h3>
                    <p>Envíanos un correo y te responderemos pronto.</p>
                    <strong>deza24sly@gmail.com</strong>
                </article>

                <article>
                    <span class="material-symbols-outlined">location_on</span>
                    <h3>DIRECCIÓN</h3>
                    <p>Visítanos en nuestra tienda física.</p>
                    <strong>Plaza de Armas de Sicuani</strong>
                </article>

                <article>
                    <span class="material-symbols-outlined">schedule</span>
                    <h3>HORARIO DE ATENCIÓN</h3>
                    <p>Lunes a viernes<br>8:00 am - 6:35 pm<br>Sábados<br>8:30 am - 6:00 pm</p>
                </article>
            </div>
        </section>

        <section class="contact-main">
            <div class="message-panel">
                <h2>ENVÍANOS UN <span>MENSAJE</span></h2>
                <p>Completa el formulario y te contactaremos a la brevedad.</p>

                <form action="mailto:deza24sly@gmail.com" method="post" enctype="text/plain">
                    <div class="input-wrap full">
                        <input type="text" name="nombre" placeholder="Nombre completo" required>
                        <span class="material-symbols-outlined">person</span>
                    </div>

                    <div class="input-wrap full">
                        <input type="email" name="correo" placeholder="Correo electrónico" required>
                        <span class="material-symbols-outlined">mail</span>
                    </div>

                    <div class="form-row">
                        <div class="input-wrap">
                            <input type="tel" name="telefono" placeholder="Teléfono / WhatsApp">
                            <span class="material-symbols-outlined">call</span>
                        </div>

                        <div class="input-wrap">
                            <input type="text" name="asunto" placeholder="Asunto">
                            <span class="material-symbols-outlined">edit_square</span>
                        </div>
                    </div>

                    <div class="input-wrap full">
                        <textarea name="mensaje" placeholder="Escribe tu mensaje..." rows="5" required></textarea>
                        <span class="material-symbols-outlined">chat</span>
                    </div>

                    <label class="privacy">
                        <input type="checkbox" required>
                        Acepto la <a href="#">política de privacidad</a>
                    </label>

                    <button type="submit">
                        ENVIAR MENSAJE
                        <span class="material-symbols-outlined">send</span>
                    </button>
                </form>
            </div>

            <div class="map-panel">
                <h2>¿DÓNDE <span>ESTAMOS?</span></h2>
                <p>Encuentra nuestra tienda en el mapa.</p>

                <iframe
                    src="https://www.google.com/maps?q=Plaza%20de%20Armas%20de%20Sicuani%20Cusco%20Peru&output=embed"
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"
                    title="Mapa de Inversiones Hasbun en Sicuani">
                </iframe>

                <div class="store-card">
                    <img src="{{ asset('images/logo.png') }}" alt="Tienda Inversiones Hasbun">
                    <div>
                        <h3>INVERSIONES HASBUN</h3>
                        <p>Plaza de Armas de Sicuani<br>Cusco - Perú</p>
                        <a href="https://www.google.com/maps?q=Plaza%20de%20Armas%20de%20Sicuani%20Cusco%20Peru" target="_blank" rel="noopener noreferrer">
                            <i class="fa-solid fa-location-dot"></i>
                            Abrir en Google Maps
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <section class="faq-section">
            <div class="contact-title dark">
                <h2>PREGUNTAS <span>FRECUENTES</span></h2>
                <div class="line"></div>
            </div>

            <div class="faq-grid">
                <details>
                    <summary>¿Hacen envíos a todo el Perú?</summary>
                    <p>Sí, coordinamos envíos según disponibilidad y destino.</p>
                </details>
                <details>
                    <summary>¿Realizan instalación de cámaras y redes?</summary>
                    <p>Sí, brindamos instalación y configuración para hogares y negocios.</p>
                </details>
                <details>
                    <summary>¿Qué métodos de pago aceptan?</summary>
                    <p>Aceptamos efectivo, transferencias y pagos digitales.</p>
                </details>
                <details>
                    <summary>¿Tienen soporte técnico?</summary>
                    <p>Sí, contamos con soporte técnico para equipos, redes e impresoras.</p>
                </details>
                <details>
                    <summary>¿Ofrecen garantía en los productos?</summary>
                    <p>Sí, los productos y servicios cuentan con garantía según el caso.</p>
                </details>
                <details>
                    <summary>¿Puedo retirar mi producto en tienda?</summary>
                    <p>Sí, puedes coordinar el recojo directamente en tienda.</p>
                </details>
            </div>
        </section>

        <section class="urgent-contact">
            <div class="urgent-icon">
                <i class="fa-brands fa-whatsapp"></i>
            </div>
            <div>
                <h2>¿NECESITAS <span>ATENCIÓN INMEDIATA?</span></h2>
                <p>Escríbenos ahora por WhatsApp y uno de nuestros asesores te ayudará.</p>
            </div>
            <a href="https://wa.me/51984110445" target="_blank" rel="noopener noreferrer">
                ESCRIBIR POR WHATSAPP
                <i class="fa-brands fa-whatsapp"></i>
            </a>
        </section>
    </main>

    @include('partials.footer')
</body>

</html>
