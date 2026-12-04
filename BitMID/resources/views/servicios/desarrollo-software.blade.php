@if($solicitud)
    <x-solicitud-servicio
        :titulo="$solicitud['titulo']"
        :icono="$solicitud['icono']"
        :descripcion="$solicitud['descripcion']"
        :titulo-formulario="$solicitud['tituloFormulario']"
        :descripcion-formulario="$solicitud['descripcionFormulario']"
        :formulario-get="true"
    >
        <x-campo-form
            label="¿Qué tipo de sistema necesitas?"
            type="text"
            name="proyecto"
            id="proyecto"
            placeholder="Ej. Sistema de inventarios, ventas, administración..."
            clase-campo="campo-solicitud"
        />

        <x-campo-form
            label="¿Qué problema o necesidad deseas resolver?"
            type="textarea"
            name="necesidad"
            id="necesidad"
            placeholder="Describe cómo trabaja actualmente tu empresa y qué te gustaría mejorar..."
            clase-campo="campo-solicitud"
            rows="5"
        />

        <x-campo-form
            label="¿Qué funciones te gustaría que tuviera el sistema?"
            type="textarea"
            name="funciones"
            id="funciones"
            placeholder="Menciona las herramientas o características que necesitas..."
            :required="false"
            clase-campo="campo-solicitud"
            rows="4"
        />

        <x-campo-form
            label="¿Tienes algún documento de referencia? (Opcional)"
            type="file"
            name="archivo"
            id="archivo"
            :required="false"
            clase-campo="campo-solicitud"
        />
    </x-solicitud-servicio>
@endif