@props(['servicios', 'registrado' => false])

<section class="servicios" id="servicios">
    <div class="servicios-contenido">
        <h2 class="etiqueta">SERVICIOS</h2>
        <p class="sub-servicios">Nuestras soluciones</p>
        <p class="subtitulo">Tecnología pensada para las necesidades de tu empresa{{ $registrado ? '' : '.' }}</p>

        <div class="tarjetas">
            @foreach($servicios as $servicio)
                <x-tarjeta-servicio :servicio="$servicio" :registrado="$registrado" />
            @endforeach
        </div>
    </div>
</section>
