<x-solicitud-servicio
    titulo="Desarrollo de software"
    icono="💻"
    descripcion="Cuéntanos qué necesita tu empresa. Nuestro equipo analizará tu solicitud para desarrollar una solución tecnológica adaptada a tus procesos."
    titulo-formulario="Describe tu proyecto"
    descripcion-formulario="Completa la siguiente información para que podamos conocer tus necesidades."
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
