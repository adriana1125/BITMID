@props([
    'simple' => false,
    'footer' => null
])

@if($footer)

    @if($simple)

        <footer class="footer">
            © 2026 {{ $footer['empresa'] }}.
            {{ $footer['derechos'] }}
        </footer>

    @else

        <footer class="footer">

            <div class="footer-contenido">

                <div class="footer-empresa">
                    <h2>{{ $footer['empresa'] }}</h2>
                    <p>{{ $footer['descripcion'] }}</p>
                </div>

                <div class="footer-enlaces">
                    <h3>Navegación</h3>

                    @foreach($footer['navegacion'] as $enlace)
                        <a href="{{ route($enlace['ruta']) }}">
                            {{ $enlace['nombre'] }}
                        </a>
                    @endforeach
                </div>

                <div class="footer-contacto">
                    <h3>Contacto</h3>

                    <p>{{ $footer['contacto']['correo'] }}</p>
                    <p>{{ $footer['contacto']['ubicacion'] }}</p>
                </div>

            </div>

            <div class="redes-sociales">

                @foreach($footer['redes'] as $red)
                    <a
                        href="{{ $red['url'] }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        aria-label="{{ $red['nombre'] }}"
                    >
                        <i class="fa-brands {{ $red['icono'] }}"></i>
                    </a>
                @endforeach

            </div>

            <p>
                © 2026 {{ $footer['empresa'] }}.
                {{ $footer['derechos'] }}
            </p>

        </footer>

    @endif

@endif
