@props(['clase', 'id', 'imagen', 'alt', 'invertido' => false, 'lazy' => false])

<section class="{{ $clase }}" id="{{ $id }}">
    <div class="nosotros-contenido">
        @unless($invertido)
            <div class="nosotros-imagen">
                <img src="{{ asset($imagen) }}" alt="{{ $alt }}" @if($lazy) loading="lazy" @endif>
            </div>
        @endunless

        <div class="nosotros-info">
            {{ $slot }}
        </div>

        @if($invertido)
            <div class="nosotros-imagen">
                <img src="{{ asset($imagen) }}" alt="{{ $alt }}" @if($lazy) loading="lazy" @endif>
            </div>
        @endif
    </div>
</section>
