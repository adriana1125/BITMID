@props([
    'seccion' => 'nosotros',
    'id',
    'imagen',
    'nombre',
    'descripcion',
    'etiqueta' => 'LATI',
    'claseEtiqueta' => 'etiqueta',
    'invertido' => false,
])

<x-bloque-imagen-texto :clase="$seccion" :id="$id" :imagen="$imagen" :alt="$nombre" :invertido="$invertido" :lazy="true">
    <span class="{{ $claseEtiqueta }}">{{ $etiqueta }}</span>
    <h2>{{ $nombre }}</h2>
    <p>{{ $descripcion }}</p>
</x-bloque-imagen-texto>
