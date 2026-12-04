@props(['estadisticas'])

<section class="estadisticas">
    <div class="estadisticas-contenido">
        @foreach($estadisticas as $estadistica)
            <x-inicio.estadistica
                :titulo="$estadistica['titulo']"
                :descripcion="$estadistica['descripcion']"
            />
        @endforeach
    </div>
</section>