<x-layouts.sitio>

    @if($ubicacion)
        <x-contacto.ubicacion
            id="inicio-contacto"
            :titulo="$ubicacion['titulo']"
            :mapa="$ubicacion['mapa']"
            :direccion="$ubicacion['direccion']"
        />
    @endif

    <x-contacto-form :contacto-inicio="$contactoInicio" />

    <x-footer :footer="$footer" />

</x-layouts.sitio>