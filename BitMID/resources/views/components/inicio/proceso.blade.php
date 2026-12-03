<section class="proceso">

    <div class="proceso-contenido">

        <h2 class="etiqueta">PROCESO DE TRABAJO</h2>

        <p class="subtitulo-seccion">¿Cómo trabajamos?</p>

        <p class="subtitulo">
            Acompañamos a nuestros clientes en cada etapa del proyecto
            para garantizar resultados efectivos.
        </p>

        <div class="pasos">

            <!-- DIAGNÓSTICO -->
            <x-inicio.paso
                titulo="Diagnóstico"
                detalle="Analizamos las necesidades, objetivos y procesos actuales de tu empresa. Identificamos problemas, oportunidades de mejora y áreas donde la tecnología puede ayudarte a trabajar de manera más eficiente."
                imagen="images/diagnostico1.jpg"
                numero="1"
                descripcion="Analizamos las necesidades y objetivos de la empresa para identificar oportunidades de mejora."
            />

            <!-- DISEÑO -->
            <x-inicio.paso
                titulo="Diseño"
                detalle="A partir de los resultados del diagnóstico, definimos una propuesta tecnológica adaptada a las necesidades de tu empresa. Organizamos los requerimientos y planeamos cómo funcionará la solución."
                imagen="images/diseñoweb.jpg"
                numero="2"
                descripcion="Diseñamos una solución tecnológica adaptada a los requerimientos específicos del cliente."
            />

            <!-- IMPLEMENTACIÓN -->
            <x-inicio.paso
                titulo="Implementación"
                detalle="Desarrollamos e integramos la solución tecnológica propuesta. Realizamos las configuraciones y pruebas necesarias para comprobar que funcione correctamente y responda a los objetivos establecidos."
                imagen="images/implementacion5.jpg"
                numero="3"
                descripcion="Desarrollamos e integramos la solución asegurando un funcionamiento eficiente."
            />

            <!-- SOPORTE -->
            <x-inicio.paso
                titulo="Soporte"
                detalle="Brindamos acompañamiento después de implementar la solución. Atendemos dudas, identificamos posibles incidencias y ayudamos a mantener el funcionamiento adecuado del sistema."
                imagen="images/soporte5.jpg"
                numero="4"
                descripcion="Brindamos acompañamiento continuo para garantizar el correcto desempeño del sistema."
            />

        </div>
    </div>

    <x-modal-informacion
        id="modal-proceso"
        titulo-id="modal-titulo"
        descripcion-id="modal-descripcion"
        selector=".paso-boton"
        mensaje="Para comenzar a trabajar en esta etapa, inicia sesión en BitMID."
    />
</section>
