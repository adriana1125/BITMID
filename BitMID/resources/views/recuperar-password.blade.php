@if($recuperarPassword)
    <x-layouts.auth :titulo="$recuperarPassword['tituloPagina']">
        <x-auth-card :logo="false">

            <x-auth.titulo>
                {{ $recuperarPassword['titulo'] }}
            </x-auth.titulo>

            <x-auth.descripcion>
                {{ $recuperarPassword['descripcion'] }}
            </x-auth.descripcion>

            @if(session('success'))
                <x-auth.mensaje>
                    {{ session('success') }}
                </x-auth.mensaje>
            @endif

            <form method="POST" action="{{ route('password.email') }}">
                @csrf

                <x-campo-form
                    :label="$recuperarPassword['mensajeCorreo']"
                    type="email"
                    name="email"
                    :placeholder="$recuperarPassword['placeholderCorreo']"
                />

                <x-auth.boton type="submit">
                    {{ $recuperarPassword['textoBoton'] }}
                </x-auth.boton>
            </form>

            <a href="{{ route('login') }}" class="volver">
                {{ $recuperarPassword['textoRegresar'] }}
            </a>

        </x-auth-card>
    </x-layouts.auth>
@endif
