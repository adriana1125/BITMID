
@if($solicitud)
    <x-solicitud-servicio
        :titulo="$solicitud['titulo']"
        :icono="$solicitud['icono']"
        :descripcion="$solicitud['descripcion']"
        :titulo-formulario="$solicitud['tituloFormulario']"
        :descripcion-formulario="$solicitud['descripcionFormulario']"
    >
        <x-campo-form
            label="¿Qué tipo de soporte necesitas?"
            type="select"
            name="tipo_soporte"
            id="tipo-soporte"
            clase-campo="campo-solicitud"
        >
            <option value="">Selecciona una opción</option>
            <option value="equipos">Mantenimiento de equipos</option>
            <option value="software">Problemas con programas o aplicaciones</option>
            <option value="redes">Problemas de conexión o redes</option>
            <option value="instalacion">Instalación o configuración de software</option>
            <option value="mantenimiento">Mantenimiento preventivo</option>
            <option value="otro">Otro</option>
        </x-campo-form>

        <x-campo-form
            label="¿Qué equipo o sistema presenta el problema?"
            type="text"
            name="equipo"
            id="equipo"
            placeholder="Ej. Computadora, impresora, servidor, sistema..."
            clase-campo="campo-solicitud"
        />

        <x-campo-form
            label="Describe el problema que estás experimentando"
            type="textarea"
            name="problema"
            id="problema"
            placeholder="Explica qué sucede, desde cuándo ocurre y cómo afecta las actividades de tu empresa..."
            clase-campo="campo-solicitud"
            rows="5"
        />

        <x-campo-form
            label="¿Con qué frecuencia ocurre el problema?"
            type="select"
            name="frecuencia"
            id="frecuencia"
            clase-campo="campo-solicitud"
        >
            <option value="">Selecciona una opción</option>
            <option value="constante">Constantemente</option>
            <option value="diario">Todos los días</option>
            <option value="ocasional">Ocasionalmente</option>
            <option value="una-vez">Solo ocurrió una vez</option>
        </x-campo-form>

        <x-campo-form
            label="¿Cómo afecta este problema a tu empresa?"
            type="textarea"
            name="impacto"
            id="impacto"
            placeholder="Ej. Retrasa el trabajo, impide utilizar un sistema, afecta la atención a clientes..."
            :required="false"
            clase-campo="campo-solicitud"
            rows="4"
        />

        <x-campo-form
            label="Adjuntar imagen o documento del problema (Opcional)"
            type="file"
            name="archivo"
            id="archivo"
            :required="false"
            clase-campo="campo-solicitud"
        />
    </x-solicitud-servicio>
@endif

