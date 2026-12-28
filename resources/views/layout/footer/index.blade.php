<footer class="avelos-footer mt-auto">
    <div class="container py-4 py-lg-5">
        <div class="row g-4 align-items-start">

            <div class="col-md-5">
                <a href="{{ url('/') }}" class="avelos-brand font-serif d-inline-block mb-2">
                    AVELOS
                </a>
                <p class="footer-text mb-0">
                    Cocina a la parrilla y platillos preparados al momento. Haz tu pedido en línea para recoger en
                    sucursal o recibir a domicilio.
                </p>
            </div>

            <div class="col-6 col-md-4">
                <h3 class="footer-heading mb-2">Horarios y ubicación</h3>
                <p class="footer-text mb-1">Lunes a domingo · 12:00 PM – 10:00 PM</p>
                <p class="footer-text mb-0">Mérida, Yucatán</p>
            </div>

            <div class="col-6 col-md-3">
                <h3 class="footer-heading mb-2">Accesos</h3>
                <ul class="list-unstyled d-flex flex-column gap-1 mb-0">
                    <li><a href="{{ url('/#menu-pedidos') }}" class="footer-link">Menú en línea</a></li>
                    <li><a href="{{ url('/#galeria') }}" class="footer-link">Comidas Especiales</a></li>
                    <li><a href="/login" class="footer-link">Iniciar sesión</a></li>
                </ul>
            </div>

        </div>

        <div
            class="footer-bottom d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2 pt-4 mt-4">
            <span class="footer-copy">
                &copy; {{ date('Y') }} Avelos. Sistema de pedidos en línea.
            </span>
        </div>
    </div>
</footer>
