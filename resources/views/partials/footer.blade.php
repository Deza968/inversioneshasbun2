<footer id="contacto" class="site-footer">
    <section class="footer-priority">
        <div class="footer-priority-icon">
            <span class="material-symbols-outlined">verified_user</span>
        </div>

        <div class="footer-priority-text">
            <p>
                En Inversiones Hasbun trabajamos cada día para ofrecer tecnología,
                confianza y soluciones que impulsen el crecimiento de nuestros clientes.
            </p>
            <strong>¡Tu satisfacción es nuestra prioridad!</strong>
        </div>
    </section>

    <section class="footer-main">
        <div class="footer-brand">
            <div class="footer-logo-row">
                <div class="footer-logo">
                    <img src="{{ asset('images/logo 1.png') }}" alt="Logo de Inversiones Hasbun">
                </div>
                <h3>INVERSIONES<br>HASBUN</h3>
            </div>
            <p>Tecnología - Seguridad - Confianza</p>
            <p><em>El lado humano de las TIC</em></p>
            <p>Plaza de Armas de Sicuani</p>
        </div>

        <div class="footer-column">
            <h4>ENLACES RÁPIDOS</h4>
            <a href="{{ url('/') }}">Inicio</a>
            <a href="{{ url('/quienes-somos') }}">Quiénes Somos</a>
            <a href="{{ url('/servicios') }}">Servicios</a>
            <a href="{{ url('/productos') }}">Productos</a>
            <a href="{{ url('/contacto') }}">Contacto</a>
        </div>

        <div class="footer-column">
            <h4>SERVICIOS</h4>
            <a href="{{ url('/servicios') }}">Venta de Equipos</a>
            <a href="{{ url('/servicios') }}">Cámaras de Seguridad</a>
            <a href="{{ url('/servicios') }}">Servicio Técnico</a>
            <a href="{{ url('/servicios') }}">Redes y Conectividad</a>
            <a href="{{ url('/servicios') }}">Soporte Técnico</a>
        </div>

        <div class="footer-contact">
            <h4>CONTÁCTANOS</h4>
            <p><i class="fa-brands fa-whatsapp"></i> +51 984 110 445</p>
            <p><i class="fa-regular fa-envelope"></i> deza24sly@gmail.com</p>
            <p><i class="fa-solid fa-location-dot"></i> Plaza de Armas de Sicuani</p>
            <p><i class="fa-regular fa-clock"></i> Lun - Vie: 8:00 am - 6:35 pm</p>
            <p><i class="fa-regular fa-clock"></i> Sáb: 8:30 am - 6:00 pm</p>

            <div class="footer-social">
                <a href="#" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
                <a href="#" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
                <a href="#" aria-label="TikTok"><i class="fa-brands fa-tiktok"></i></a>
                <a href="https://wa.me/51984110445" aria-label="WhatsApp" target="_blank" rel="noopener noreferrer">
                    <i class="fa-brands fa-whatsapp"></i>
                </a>
            </div>
        </div>
    </section>

    <section class="footer-bottom">
        <p>© {{ date('Y') }} Inversiones Hasbun. Todos los derechos reservados.</p>
        <p>Diseñado con <span>♥</span> para nuestros clientes</p>
    </section>

    <a href="#" class="back-top" aria-label="Volver arriba">
        <i class="fa-solid fa-chevron-up"></i>
    </a>
</footer>
