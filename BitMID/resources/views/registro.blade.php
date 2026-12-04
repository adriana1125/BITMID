<x-layouts.auth titulo="Crear Cuenta | BitMID" :recaptcha="true">
    <x-auth-card>

       <x-auth.titulo>
            Crear Cuenta
       </x-auth.titulo>

        <x-auth.descripcion>
            Crea tus credenciales para comenzar tu proceso de transformación digital.
        </x-auth.descripcion>

        @if ($errors->any())
            <div class="errores-formulario">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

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

            <x-captcha accion="registro">Registrarme</x-captcha>

        </form>

        <x-auth.enlace
            href="/login"
            texto="¿Ya tienes una cuenta?"
        >
            Iniciar sesión
        </x-auth.enlace>
    </x-auth-card>
</x-layouts.auth>
