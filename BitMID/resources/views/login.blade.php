<x-layouts.auth titulo="Iniciar Sesión | BitMID" :recaptcha="true">
    <x-auth-card>
        <x-auth.titulo>
            Bienvenido de nuevo
        </x-auth.titulo>

        <x-auth.descripcion>
            Ingresa tus credenciales para acceder al sistema.
        </x-auth.descripcion>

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

            <x-captcha accion="login">Iniciar sesión</x-captcha>

        </form>

        <div class="extra-links">
            <x-auth.enlace-extra href="{{ route('password.request') }}">
                ¿Olvidaste tu contraseña?
            </x-auth.enlace-extra>
        </div>

        <x-auth.volver href="/">
            ← Volver al sitio
        </x-auth.volver>

    </x-auth-card>
</x-layouts.auth>
