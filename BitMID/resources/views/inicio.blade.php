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

    <x-inicio.nosotros />
    <x-inicio.estadisticas />
    <x-inicio.ventajas />
    <x-inicio.proceso />
    <x-catalogo-servicios :servicios="$servicios" />

    <x-modal-informacion
        id="modal-servicio"
        titulo-id="modal-servicio-titulo"
        descripcion-id="modal-servicio-descripcion"
        selector=".servicio-boton"
        mensaje="¿Te interesa implementar esta solución en tu empresa? Inicia sesión en BitMID para comenzar."
    />

    <x-contacto-form />
    <x-footer />
</x-layouts.sitio>
