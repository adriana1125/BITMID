    <section class="contacto" id="contacto">

        <div class="contacto-contenido">

            <h2>¿Tienes un proyecto en mente?</h2>

            <p class="subtitulo">
                Cuéntanos sobre tu proyecto y nos pondremos en contacto contigo.
            </p>

            <form class="formulario" action="{{ route('contacto.enviar') }}" method="POST">
                @csrf

                <div class="campo">
                    <label for="nombre">Nombre</label>
                    <input
                        type="text"
                        id="nombre"
                        name="nombre"
                        placeholder="Escribe tu nombre"
                        required
                    >
                </div>

                <div class="campo">
                    <label for="correo">Correo electrónico</label>
                    <input
                        type="email"
                        id="correo"
                        name="correo"
                        placeholder="ejemplo@correo.com"
                        required
                    >
                </div>

                <div class="campo">
                    <label for="mensaje">Mensaje</label>
                    <textarea
                        id="mensaje"
                        name="mensaje"
                        placeholder="Cuéntanos sobre tu proyecto"
                        rows="5"
                        required
                    ></textarea>
                </div>

                <div
                    class="g-recaptcha campo"
                    data-sitekey="{{ config('services.recaptcha.site_key') }}"
                ></div>

                @if (session('success'))
                    <p class="captcha-status" data-state="success" role="status">{{ session('success') }}</p>
                @endif

                @error('captcha')
                    <span class="text-danger" style="color: red; font-size: 0.9em;">
                        {{ $message }}
                    </span>
                @enderror

                <button type="submit" class="captcha-submit" disabled aria-disabled="true">
                    Enviar mensaje
                </button>

            </form>

        </div>

    </section>