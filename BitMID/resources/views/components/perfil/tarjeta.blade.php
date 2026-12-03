@props(['icono', 'titulo', 'valor'])

<div class="info-card">
    <div class="info-icon">{{ $icono }}</div>
    <small>{{ $titulo }}</small>
    <h3>{{ $valor }}</h3>
</div>
