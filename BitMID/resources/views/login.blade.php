@if($inicioSesion)
    <x-layouts.auth
        :titulo="$inicioSesion['tituloPagina']"
        :recaptcha="true"
    >
        <x-auth-card>
            <x-auth.titulo>
                {{ $inicioSesion['titulo'] }}
            </x-auth.titulo>

            <x-auth.descripcion>
                {{ $inicioSesion['descripcion'] }}
            </x-auth.descripcion>

            @if ($errors->has('login'))
                <p class="captcha-status" data-state="error" role="alert">
                    {{ $errors->first('login') }}
                </p>
            @endif

            <form action="{{ route('sesion.demo') }}" method="POST">
                @csrf

                <x-campo-form
                    :label="$inicioSesion['correoLabel']"
                    type="email"
                    name="correo"
                    :placeholder="$inicioSesion['correoPlaceholder']"
                />

                <x-campo-form
                    :label="$inicioSesion['passwordLabel']"
                    type="password"
                    name="password"
                    :placeholder="$inicioSesion['passwordPlaceholder']"
                />

                <x-captcha accion="login">
                    {{ $inicioSesion['textoCaptcha'] }}
                </x-captcha>
            </form>

            <div class="extra-links">
                <x-auth.enlace-extra href="{{ route('password.request') }}">
                    {{ $inicioSesion['enlaceRecuperar'] }}
                </x-auth.enlace-extra>
            </div>

            <div class="extra-links">
    ¿No tienes una cuenta?
    <x-auth.enlace-extra href="{{ route('registro') }}">
        Regístrate aquí
    </x-auth.enlace-extra>
</div>
            <x-auth.volver href="/">
                {{ $inicioSesion['enlaceVolver'] }}
            </x-auth.volver>

        </x-auth-card>
    </x-layouts.auth>
@endif>
