<x-layouts.sitio>
@if($hero)
    <x-hero-video
        id="inicio"
        :video="$hero['video']"
        :titulo="$hero['titulo']"
        :descripcion="$hero['descripcion']"
        :color-texto="$hero['colorTexto']"
    />
@endif

@if($nosotrosInicio)
    <x-inicio.nosotros :nosotros="$nosotrosInicio" />
@endif

    <x-inicio.estadisticas :estadisticas="$estadisticas" />

    <x-inicio.ventajas :ventajas-inicio="$ventajasInicio" />

    <x-inicio.proceso
        :proceso-inicio="$procesoInicio"
        :pasos-proceso="$pasosProceso"
    />

    <x-catalogo-servicios
        :servicios="$servicios"
        :registrado="session()->has('usuario_demo')"
    />

    <x-modal-informacion
        id="modal-servicio"
        titulo-id="modal-servicio-titulo"
        descripcion-id="modal-servicio-descripcion"
        selector=".servicio-boton[data-titulo]"
        mensaje="¿Te interesa implementar esta solución en tu empresa? Inicia sesión en BitMID para comenzar."
    />

    <x-contacto-form :contacto-inicio="$contactoInicio" />

    <x-footer :footer="$footer" />
</x-layouts.sitio>
