<x-layouts.sitio>
    <x-hero-video
        id="inicio"
        video="images/soluciones_bitmid.mp4"
        titulo='Soluciones que ofrecemos'
        descripcion="Gestion, infraestructura y desarrollo de software para tu empresa."
        color-texto="white"
    />

@foreach ($secciones as $index => $seccion)

    <x-servicio
        clase="{{ in_array($seccion->id, [1, 4]) ? 'nosotros' : 'servicios' }}"
        id="{{ match($seccion->id) {
            1 => 'software',
            2 => 'web',
            3 => 'soporte',
            4 => 'ciberseguridad',
            default => 'seccion-' . $seccion->id
        } }}"
        imagen="{{ $seccion->url }}"
        etiqueta="{{ $seccion->nombre_seccion }}"
        spanClass="{{ in_array($seccion->id, [1, 4]) ? 'etiqueta' : 'sub-servicios' }}"
        titulo="{{ $seccion->titulo }}"
        descripcion="{{ $seccion->descripcion }}"
        :invertido="$index % 2 !== 0"
    />

@endforeach

    <x-footer :footer="$footer" />
</x-layouts.sitio>
