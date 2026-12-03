@props(['titulo', 'icono', 'descripcion', 'tituloFormulario', 'descripcionFormulario', 'formularioGet' => false])

<x-layouts.sitio :titulo="$titulo . ' | BitMID'">
    <main class="solicitud-servicio">
        <section class="solicitud-encabezado">
            <a href="{{ url('/servicios') }}" class="volver-servicios">← Volver a servicios</a>
            <div class="solicitud-icono">{{ $icono }}</div>
            <h1>{{ $titulo }}</h1>
            <p>{{ $descripcion }}</p>
        </section>

        <section class="solicitud-formulario">
            <h2>{{ $tituloFormulario }}</h2>
            <p>{{ $descripcionFormulario }}</p>

            <form @if($formularioGet) action="#" method="GET" onsubmit="alert('¡Tu solicitud está lista! Próximamente podrás enviarla a nuestro equipo.'); return false;" @endif>
                {{ $slot }}

                <button type="button" class="boton-solicitud" onclick="alert('¡Tu solicitud está lista! Próximamente podrás enviarla a nuestro equipo.');">
                    Enviar solicitud →
                </button>
            </form>
        </section>
    </main>
</x-layouts.sitio>
