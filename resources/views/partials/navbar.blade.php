<header class="navbar">
    <a href="{{ url('/') }}" class="logo" aria-label="Ir al inicio">
        <div class="logo-circle">
            <img src="{{ asset('images/logo 1.png') }}" alt="Logo de Inversiones Hasbun">
        </div>
        <span><span class="brand-name">INVERSIONES HASBUN</span><small>El lado humano de las TIC</small></span>
    </a>

    <button class="menu-toggle" type="button" aria-label="Abrir menú" aria-expanded="false">
        <span></span>
        <span></span>
        <span></span>
    </button>

    <nav class="main-nav" aria-label="Navegación principal">
        <a href="{{ url('/') }}" class="{{ request()->is('/') ? 'active' : '' }}">INICIO</a>
        <a href="{{ url('/quienes-somos') }}" class="{{ request()->is('quienes-somos') ? 'active' : '' }}">QUIÉNES SOMOS</a>
        <a href="{{ url('/servicios') }}" class="{{ request()->is('servicios') ? 'active' : '' }}">SERVICIOS</a>
        <div class="dropdown">
            <a href="{{ url('/productos') }}" class="dropbtn {{ request()->is('productos') || request()->is('categoria*') ? 'active' : '' }}">PRODUCTOS</a>
            <div class="dropdown-content">
                <a href="{{ url('/productos') }}">VER MÁS</a>
            </div>
        </div>
        <a href="{{ url('/contacto') }}" class="{{ request()->is('contacto') ? 'active' : '' }}">CONTACTO</a>
        <a href="https://wa.me/51984110445" class="mobile-contact-link" target="_blank" rel="noopener noreferrer">
            <i class="fa-brands fa-whatsapp"></i>
            CONTÁCTANOS
        </a>
    </nav>

    <a href="https://wa.me/51984110445" class="btn-contacto" target="_blank" rel="noopener noreferrer">
        <i class="fa-brands fa-whatsapp"></i>
        CONTÁCTANOS
    </a>
</header>

<style>
.dropdown{position:relative;display:inline-block}.dropdown-content{display:none;position:absolute;top:calc(100% + 12px);left:50%;transform:translateX(-50%);background:var(--card);border:1px solid var(--line);border-radius:14px;min-width:180px;z-index:100;padding:10px 0;box-shadow:0 16px 40px rgba(0,0,0,.55)}.dropdown-content::before{content:"";position:absolute;top:-8px;left:50%;transform:translateX(-50%) rotate(45deg);width:14px;height:14px;background:var(--card);border-left:1px solid var(--line);border-top:1px solid var(--line)}.dropdown-content a{display:block;padding:12px 28px;color:var(--text);text-decoration:none;font-size:14px;font-weight:600;white-space:nowrap;transition:.3s;letter-spacing:.5px}.dropdown-content a::after{display:none!important}.dropdown-content a:hover{color:var(--accent);background:rgba(255,31,75,.1)}.dropdown:hover .dropdown-content,.dropdown.active .dropdown-content{display:block}@media(max-width:900px){.main-nav .dropdown{width:100%}.main-nav .dropbtn{width:100%;padding:14px 4px;border-bottom:1px solid #1f1f1f;font-size:13px}.main-nav .dropbtn::after{bottom:8px}.main-nav .dropdown.active .dropdown-content{display:block;position:static;background:0 0;border:none;box-shadow:none;border-radius:0;min-width:auto;padding:0 0 0 20px}.main-nav .dropdown-content a{padding:10px 4px;border-bottom:1px solid #1f1f1f;font-size:12px}.navbar.menu-open .main-nav{max-height:500px}}
</style>
<script>
    (() => {
        const navbar = document.querySelector('.navbar');
        const toggle = document.querySelector('.menu-toggle');

        if (!navbar || !toggle) return;

        toggle.addEventListener('click', () => {
            const isOpen = navbar.classList.toggle('menu-open');
            toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        });

        navbar.querySelectorAll('.main-nav > a').forEach((link) => {
            link.addEventListener('click', () => {
                navbar.classList.remove('menu-open');
                toggle.setAttribute('aria-expanded', 'false');
            });
        });

        navbar.querySelectorAll('.dropdown > .dropbtn').forEach((btn) => {
            btn.addEventListener('click', (e) => {
                if (window.innerWidth <= 900) {
                    e.preventDefault();
                    btn.parentElement.classList.toggle('active');
                }
            });
        });

        navbar.querySelectorAll('.dropdown-content a').forEach((link) => {
            link.addEventListener('click', () => {
                navbar.classList.remove('menu-open');
                toggle.setAttribute('aria-expanded', 'false');
            });
        });
    })();
</script>
