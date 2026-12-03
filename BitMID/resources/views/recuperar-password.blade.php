<x-layouts.auth titulo="Recuperar Contraseña">
    <x-auth-card :logo="false">
        <x-auth.titulo>
            Recuperar contraseña
        </x-auth.titulo>

        <x-auth.descripcion>
            Ingresa tu correo electrónico y te enviaremos instrucciones
        </x-auth.descripcion>

        @if(session('success'))
            <x-auth.mensaje>
                {{ session('success') }}
            </x-auth.mensaje>
        @endif

        <form method="POST" action="{{ route('password.email') }}">
            @csrf

            <x-campo-form
                label="Correo electrónico"
                type="email"
                name="email"
                placeholder="ejemplo@correo.com"
            />

            <x-auth.boton type="submit">
                Enviar enlace
            </x-auth.boton>
        </form>

        <a href="{{ route('login') }}" class="volver">
            ← Regresar al inicio de sesión
        </a>

    </x-auth-card>
</x-layouts.auth>
