@if($solicitud)
    <x-solicitud-servicio
        :titulo="$solicitud['titulo']"
        :icono="$solicitud['icono']"
        :descripcion="$solicitud['descripcion']"
        :titulo-formulario="$solicitud['tituloFormulario']"
        :descripcion-formulario="$solicitud['descripcionFormulario']"
    >
        <x-campo-form label="¿Qué servicio de ciberseguridad necesitas?" type="select" name="tipo_seguridad" id="tipo-seguridad" clase-campo="campo-solicitud">
            <option value="">Selecciona una opción</option>
            <option value="proteccion-datos">Protección de datos e información</option>
            <option value="seguridad-redes">Seguridad de redes</option>
            <option value="auditoria">Evaluación de seguridad informática</option>
            <option value="antivirus">Protección contra virus y malware</option>
            <option value="copias">Copias de seguridad y recuperación de información</option>
            <option value="capacitacion">Capacitación en seguridad digital</option>
            <option value="otro">Otro</option>
        </x-campo-form>

        <x-campo-form
            label="¿Qué recursos tecnológicos utiliza tu empresa?"
            type="textarea"
            name="infraestructura"
            id="infraestructura"
            placeholder="Ej. Computadoras, servidores, redes, sistemas de gestión, almacenamiento en la nube..."
            clase-campo="campo-solicitud"
            rows="4"
        />

        <x-campo-form label="¿Has identificado algún problema o riesgo de seguridad?" type="select" name="situacion" id="situacion" clase-campo="campo-solicitud">
            <option value="">Selecciona una opción</option>
            <option value="incidente">Sí, hemos tenido un incidente de seguridad</option>
            <option value="sospecha">Tenemos sospechas de algún riesgo</option>
            <option value="prevencion">No, buscamos prevenir posibles amenazas</option>
            <option value="evaluacion">No estamos seguros y necesitamos una evaluación</option>
        </x-campo-form>

        <x-campo-form
            label="Describe tu situación o necesidad"
            type="textarea"
            name="descripcion"
            id="descripcion"
            placeholder="Cuéntanos qué deseas proteger, qué dificultades has identificado o qué te gustaría mejorar..."
            clase-campo="campo-solicitud"
            rows="5"
        />

        <x-campo-form
            label="¿Qué te gustaría conseguir con este servicio?"
            type="textarea"
            name="objetivo"
            id="objetivo"
            placeholder="Ej. Proteger información confidencial, evitar accesos no autorizados..."
            :required="false"
            clase-campo="campo-solicitud"
            rows="3"
        />

        <x-campo-form
            label="Adjuntar documento de referencia (Opcional)"
            type="file"
            name="archivo"
            id="archivo"
            :required="false"
            clase-campo="campo-solicitud"
        />
    </x-solicitud-servicio>
@endif
