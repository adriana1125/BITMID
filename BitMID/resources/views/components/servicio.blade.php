@props(['clase', 'id', 'imagen', 'etiqueta', 'spanClass' => 'etiqueta', 'titulo', 'descripcion', 'invertido' => false])

<x-bloque-imagen-texto :clase="$clase" :id="$id" :imagen="$imagen" :alt="$titulo" :invertido="$invertido">
    <span class="{{ $spanClass }}">{{ $etiqueta }}</span>
    <h2>{{ $titulo }}</h2>
    <p>{{ $descripcion }}</p>
</x-bloque-imagen-texto>
