<x-layouts.auth titulo="Recuperar Contraseña">
    <x-auth-card :logo="false">
        <h2>Recuperar contraseña</h2>

        <p>
            Ingresa tu correo electrónico y te enviaremos instrucciones.
        </p>

        @if(session('success'))
            <div class="mensaje-exito">
                {{ session('success') }}
            </div>
        @endif

        <form method="POST" action="{{ route('password.email') }}">
            @csrf

            <x-campo-form
                label="Correo electrónico"
                type="email"
                name="email"
                placeholder="ejemplo@correo.com"
            />

            <button type="submit">
                Enviar enlace
            </button>
        </form>

        <a href="{{ route('login') }}" class="volver">
            ← Regresar al inicio de sesión
        </a>

    </x-auth-card>
</x-layouts.auth>
