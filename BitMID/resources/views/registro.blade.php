
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear Cuenta | BitMID</title>

    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
     <script src="https://www.google.com/recaptcha/api.js" async defer></script>
</head>
<body>

<x-auth-card>

    <h2>Crear Cuenta</h2>

    <p>
        Crea tus credenciales para comenzar tu proceso de transformación digital.
    </p>

    <form action="/datos-empresa" method="GET">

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

        <div
                    class="g-recaptcha campo"
                    data-sitekey="{{ env('RECAPTCHA_SITE_KEY') }}"
                ></div>

                @error('captcha')
                    <span class="text-danger" style="color: red; font-size: 0.9em;">
                        {{ $message }}
                    </span>
                @enderror

        <button type="submit">
            Registrarme
        </button>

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

</body>
</html>
