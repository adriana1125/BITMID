@props(['titulo', 'detalle', 'imagen', 'numero', 'descripcion'])

<button type="button" class="paso paso-boton" data-titulo="{{ $titulo }}" data-descripcion="{{ $detalle }}">
    <img class="paso-img" src="{{ asset($imagen) }}" alt="{{ $titulo }}">
    <div class="numero">{{ $numero }}</div>
    <h3>{{ $titulo }}</h3>
    <p>{{ $descripcion }}</p>
</button>
