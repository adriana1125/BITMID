@props(['ventajasInicio'])

<section class="ventajas">
    <div class="ventajas-contenido">

        <p class="sub-servicios">
            {{ $ventajasInicio['encabezado'] }}
        </p>

        <h2>{{ $ventajasInicio['titulo'] }}</h2>

        <div class="ventajas-grid">
            @foreach($ventajasInicio['ventajas'] as $ventaja)
                <x-inicio.ventaja
                    :titulo="$ventaja['titulo']"
                    :descripcion="$ventaja['descripcion']"
                />
            @endforeach
        </div>

    </div>
</section>