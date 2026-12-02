@props(['servicio', 'registrado' => false])

<div class="tarjeta">
    <div class="icono">{{ $servicio['icono'] }}</div>
    <h3>{{ $servicio['nombre'] }}</h3>

    @if($registrado)
        <a href="{{ $servicio['ruta'] }}" class="servicio-boton">
            Comenzar a trabajar <span>→</span>
        </a>
    @else
        <button type="button" class="servicio-boton" data-titulo="{{ $servicio['nombre'] }}" data-descripcion="{{ $servicio['detalle'] }}">
            Conocer más <span>→</span>
        </button>
    @endif
</div>
