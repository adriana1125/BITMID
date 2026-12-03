<?php

namespace App\Support;

use Illuminate\Support\Facades\Http;
use Throwable;

class Recaptcha
{
    /**
     * Verifica en los servidores de Google el token generado por reCAPTCHA v2.
     */
    public static function verificar(?string $token, ?string $ip = null): bool
    {
        $secret = config('services.recaptcha.secret_key');

        // Fallar de forma segura si faltan las credenciales o el token.
        if (blank($secret) || blank($token)) {
            return false;
        }

        try {
            $datos = [
                'secret' => $secret,
                'response' => $token,
            ];

            if ($ip) {
                $datos['remoteip'] = $ip;
            }

            $respuesta = Http::asForm()
                ->timeout(10)
                ->post('https://www.google.com/recaptcha/api/siteverify', $datos);

            return $respuesta->successful() && $respuesta->json('success') === true;
        } catch (Throwable $error) {
            report($error);
            return false;
        }
    }
}
