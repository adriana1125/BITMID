@props(['nosotros'])

<x-bloque-imagen-texto
    clase="nosotros"
    id="nosotros"
    :imagen="$nosotros['imagen']"
    :alt="$nosotros['titulo']"
>
    <h2 class="etiqueta">{{ $nosotros['titulo'] }}</h2>

    <p class="subtitulo-seccion">
        {{ $nosotros['subtitulo'] }}
    </p>

    <p class="descripcion">
        {{ $nosotros['descripcion'] }}
    </p>
</x-bloque-imagen-texto>