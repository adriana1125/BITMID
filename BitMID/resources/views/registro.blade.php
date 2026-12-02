<x-layouts.auth titulo="Crear Cuenta | BitMID" :recaptcha="true">
    <x-auth-card>

        <h2>Crear Cuenta</h2>

        <p>
            Crea tus credenciales para comenzar tu proceso de transformación digital.
        </p>

        <form action="{{ route('registro.continuar') }}" method="POST">
            @csrf

            <x-campo-form
                label="Correo electrónico"
                type="email"
                name="correo"
                placeholder="ejemplo@empresa.com"
            />

            <x-campo-form
                label="Contraseña"
                type="password"
                name="password"
                placeholder="••••••••"
            />

            <x-campo-form
                label="Confirmar contraseña"
                type="password"
                name="password_confirmation"
                placeholder="••••••••"
            />

            <x-captcha>Registrarme</x-captcha>

        </form>

        <div style="margin-top:20px; text-align:center;">

            <p style="margin-bottom:10px;">
                ¿Ya tienes una cuenta?
            </p>

            <a href="/login" class="volver">
                Iniciar sesión
            </a>

        </div>

    </x-auth-card>
</x-layouts.auth>
