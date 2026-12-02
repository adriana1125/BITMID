<x-layouts.auth titulo="Iniciar Sesión | BitMID" :recaptcha="true">
    <x-auth-card>
        <h2>Bienvenido de nuevo</h2>

        <p>Ingresa tus credenciales para acceder al sistema.</p>

        <form action="{{ route('sesion.demo') }}" method="POST">
            @csrf

            <x-campo-form
                label="Correo electrónico"
                type="email"
                name="correo"
                placeholder="ejemplo@bitmid.com"
            />

            <x-campo-form
                label="Contraseña"
                type="password"
                name="password"
                placeholder="••••••••"
            />

            <x-captcha>Iniciar sesión</x-captcha>

        </form>

        <div class="extra-links">
            <a href="{{ route('password.request') }}">
             ¿Olvidaste tu contraseña?
            </a>
        </div>

        <a href="/" class="volver">
            ← Volver al sitio
        </a>

    </x-auth-card>
</x-layouts.auth>
