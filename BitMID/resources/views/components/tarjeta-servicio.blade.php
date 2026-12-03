
@props(['servicio', 'registrado' => false])

<div class="tarjeta">

    <img
        src="{{ asset($servicio['imagen']) }}"
        alt="{{ $servicio['nombre'] }}"
        class="imagen-servicio"
    >

    <h3>{{ $servicio['titulo'] }}</h3>

    <p>{{ $servicio['descripcion'] }}</p>

    @if($registrado)
        <a
            href="{{ $servicio['ruta'] }}"
            class="servicio-boton"
        >
            Comenzar a trabajar <span>→</span>
        </a>
    @else
        <button
            type="button"
            class="servicio-boton"
            data-titulo="{{ $servicio['titulo'] }}"
            data-descripcion="{{ $servicio['detalle'] }}"
        >
            Conocer más <span>→</span>
        </button>
    @endif

</div>
