<section
    class="hero"
    id="{{ $id }}"
>

    <div class="nosotros-info ubicacion-info">

        <h1 class="sub-servicios">
            {{ $titulo }}
        </h1>

        <iframe
            src="{{ $mapa }}"
            title="{{ $titulo }}"
            allowfullscreen
            loading="lazy"
            referrerpolicy="strict-origin-when-cross-origin">
        </iframe>

        <br>

        <p>
            <strong>Dirección:</strong>
            {{ $direccion }}
        </p>

    </div>

</section>