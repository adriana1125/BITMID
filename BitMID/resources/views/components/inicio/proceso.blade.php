@props(['procesoInicio', 'pasosProceso'])

<section class="proceso">
    <div class="proceso-contenido">

        <h2 class="etiqueta">
            {{ $procesoInicio['titulo'] }}
        </h2>

        <p class="subtitulo-seccion">
            {{ $procesoInicio['subtitulo'] }}
        </p>

        <p class="subtitulo">
            {{ $procesoInicio['descripcion'] }}
        </p>

        <div class="pasos">
            @foreach($pasosProceso as $paso)
                <x-inicio.paso
                    :titulo="$paso['titulo']"
                    :detalle="$paso['detalle']"
                    :imagen="$paso['imagen']"
                    :numero="$paso['numero']"
                    :descripcion="$paso['descripcion']"
                />
            @endforeach
        </div>
    </div>

    <x-modal-informacion
        id="modal-proceso"
        titulo-id="modal-titulo"
        descripcion-id="modal-descripcion"
        selector=".paso-boton"
        mensaje="Para comenzar a trabajar en esta etapa, inicia sesión en BitMID."
    />
</section>