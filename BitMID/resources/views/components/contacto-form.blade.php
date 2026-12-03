<section class="contacto" id="contacto">

    <div class="contacto-contenido">

        <h2>¿Tienes un proyecto en mente?</h2>

        <p class="subtitulo">
            Cuéntanos sobre tu proyecto y nos pondremos en contacto contigo.
        </p>

        <form class="formulario" action="{{ route('contacto.enviar') }}" method="POST">
            @csrf

            <x-campo-form
                label="Nombre"
                type="text"
                name="nombre"
                id="nombre"
                placeholder="Escribe tu nombre"
            />

            <x-campo-form
                label="Correo electrónico"
                type="email"
                name="correo"
                id="correo"
                placeholder="ejemplo@correo.com"
            />

            <x-campo-form
                label="Mensaje"
                type="textarea"
                name="mensaje"
                id="mensaje"
                placeholder="Cuéntanos sobre tu proyecto"
                rows="5"
            />

            <x-captcha accion="contacto" :mostrar-exito="true">Enviar mensaje</x-captcha>

        </form>

    </div>

</section>
