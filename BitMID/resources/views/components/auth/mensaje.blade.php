@props(['tipo' => 'success'])

<div class="mensaje-{{ $tipo }}">
    {{ $slot }}
</div>