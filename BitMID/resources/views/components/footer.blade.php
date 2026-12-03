@props(['simple' => false])

@if($simple)
    <footer class="footer">© 2026 BitMID. Todos los derechos reservados.</footer>
@else
    <footer class="footer">
        <div class="footer-contenido">
            <div class="footer-empresa">
                <h2>BITMID</h2>
                <p>Soluciones tecnológicas para tu empresa.</p>
            </div>
            <div class="footer-enlaces">
                <h3>Navegación</h3>
                <a href="{{ route('inicio') }}">Inicio</a>
                <a href="{{ route('servicios') }}">Servicios</a>
                <a href="{{ route('nosotros') }}">Nosotros</a>
                <a href="{{ route('contacto') }}">Contacto</a>
            </div>
            <div class="footer-contacto">
                <h3>Contacto</h3>
                <p>contacto@bitmid.com</p>
                <p>Mérida, Yucatán</p>
            </div>
        </div>

        <div class="redes-sociales">
    <a href="https://www.facebook.com" target="_blank" rel="noopener noreferrer" aria-label="Facebook">
        <i class="fa-brands fa-facebook"></i>
    </a>
    <a href="https://www.instagram.com" target="_blank" rel="noopener noreferrer" aria-label="Instagram">
        <i class="fa-brands fa-instagram"></i>
    </a>
    <a href="https://www.linkedin.com" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn">
        <i class="fa-brands fa-linkedin-in"></i>
    </a>
    <a href="https://twitter.com" target="_blank" rel="noopener noreferrer" aria-label="X (Twitter)">
        <i class="fa-brands fa-x-twitter"></i>
    </a>
</div>

        <p>© 2026 BITMID. Todos los derechos reservados.</p>
    </footer>
@endif
