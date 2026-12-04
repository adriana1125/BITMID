<x-layouts.sitio>
    <main>
        <x-hero-video
            id="inicio"
            video="images/animacion-bitmid.mp4"
            titulo="NOSOTROS"
            descripcion="Conoce mas de quienes conformamos BitMID"
            color-texto="#172033"
        />

        @foreach($integrantes as $integrante)

            <x-integrante
                :seccion="$loop->odd ? 'servicios' : 'nosotros'"
                :id="'integrante-' . $integrante->id"
                :imagen="$integrante->imagen"
                :nombre="$integrante->nombre"
                :etiqueta="$integrante->etiqueta"
                :clase-etiqueta="$loop->odd ? 'sub-servicios' : 'etiqueta'"
                :descripcion="$integrante->descripcion"
                :invertido="$loop->even"
            />

        @endforeach

    </main>

    <x-footer :footer="$footer" />
</x-layouts.sitio>
