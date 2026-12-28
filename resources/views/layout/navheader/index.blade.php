<nav class="navbar navbar-expand-md avelos-navbar sticky-top">
    <div class="container">

        <!-- Marca -->
        <a href="{{ url('/') }}" class="avelos-brand font-serif">
            AVELOS
        </a>

        <!-- Botón móvil -->
        <button class="navbar-toggler avelos-toggler border-0 shadow-none d-md-none" type="button"
            data-bs-toggle="collapse" data-bs-target="#navbarContenido" aria-controls="navbarContenido"
            aria-expanded="false" aria-label="Abrir menú de navegación">
            <i class="bi bi-list fs-2"></i>
        </button>

        <!-- Enlaces y acceso -->
        <div class="collapse navbar-collapse" id="navbarContenido">

            <div class="navbar-nav mx-auto align-items-start align-items-md-center gap-3 gap-md-4 my-3 my-md-0">
                <a href="{{ url('/#menu-pedidos') }}" class="avelos-nav-link {{ request()->is('/') ? 'active' : '' }}">
                    Menú
                </a>
                <a href="{{ url('/#galeria') }}" class="avelos-nav-link">
                    Comidas Especiales
                </a>
                <a href="{{ url('/#galeria') }}" class="avelos-nav-link">
                    Sobre Nosotros
                </a>
            </div>

            <div class="d-grid d-md-block pb-2 pb-md-0">
                <a href="/login"
                    class="btn btn-avelos-login d-inline-flex align-items-center justify-content-center gap-2">
                    <i class="bi bi-person" aria-hidden="true"></i>
                    <span>Iniciar sesión</span>
                </a>
            </div>

        </div>
    </div>
</nav>
