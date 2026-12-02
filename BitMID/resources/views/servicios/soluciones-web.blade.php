<x-solicitud-servicio
    titulo="Soluciones web"
    icono="🌐"
    descripcion="Cuéntanos qué tipo de presencia digital necesita tu empresa. Queremos ayudarte a crear una solución web que se adapte a tus objetivos y necesidades."
    titulo-formulario="Describe tu proyecto web"
    descripcion-formulario="Comparte con nosotros los detalles de la página o aplicación que deseas desarrollar."
>
    <x-campo-form label="¿Qué tipo de solución web necesitas?" type="select" name="tipo_web" id="tipo-web" clase-campo="campo-solicitud">
        <option value="">Selecciona una opción</option>
        <option value="pagina-informativa">Página web informativa</option>
        <option value="tienda-online">Tienda en línea</option>
        <option value="aplicacion-web">Aplicación web</option>
        <option value="actualizacion">Actualizar una página existente</option>
        <option value="otro">Otro</option>
    </x-campo-form>

    <x-campo-form label="¿Tu empresa ya cuenta con una página web?" type="select" name="pagina_existente" id="nombre-web" clase-campo="campo-solicitud">
        <option value="">Selecciona una opción</option>
        <option value="si">Sí</option>
        <option value="no">No</option>
    </x-campo-form>

    <x-campo-form
        label="¿Cuál es el objetivo principal de tu proyecto?"
        type="textarea"
        name="objetivo"
        id="objetivo"
        placeholder="Ej. Dar a conocer mi empresa, vender productos, ofrecer servicios..."
        clase-campo="campo-solicitud"
        rows="4"
    />

    <x-campo-form
        label="¿Qué características o funciones te gustaría incluir?"
        type="textarea"
        name="caracteristicas"
        id="caracteristicas"
        placeholder="Ej. Catálogo de productos, formularios de contacto, pagos en línea, registro de usuarios..."
        :required="false"
        clase-campo="campo-solicitud"
        rows="5"
    />

    <x-campo-form
        label="¿Tienes alguna página de referencia? (Opcional)"
        type="url"
        name="referencia"
        id="referencia"
        placeholder="https://ejemplo.com"
        :required="false"
        clase-campo="campo-solicitud"
    />

    <x-campo-form
        label="Adjuntar documentos o referencias (Opcional)"
        type="file"
        name="archivo"
        id="archivo"
        :required="false"
        clase-campo="campo-solicitud"
    />
</x-solicitud-servicio>
