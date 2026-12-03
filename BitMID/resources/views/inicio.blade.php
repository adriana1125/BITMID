<x-layouts.sitio>
    <x-hero-video
        id="inicio"
        video="images/bitmid.mp4"
        titulo='Soluciones tecnológicas
            que conectan tu empresa'
        descripcion="Gestiona ventas, clientes, inventario y proyectos
            desde un solo panel inteligente."
        color-texto="white"
    />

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
