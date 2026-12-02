@props(['clase', 'titulo'])

<div class="{{ $clase }}">
    <h3>{{ $titulo }}</h3>
    {{ $slot }}
</div>
