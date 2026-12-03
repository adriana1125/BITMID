<?php

namespace App\Support;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class Recaptcha
{
    /**
     * Verifica un token de reCAPTCHA v3 para la acción esperada por el servidor.
     */
    public static function verificar(mixed $token, string $accion, ?string $ip = null): bool
    {
        $secret = config('services.recaptcha.secret_key');
        $minimo = config('services.recaptcha.min_score');
        $hosts = config('services.recaptcha.allowed_hosts', []);

        // Fallar de forma segura si faltan datos o la configuración es inválida.
        if (!is_string($token) || trim($token) === '' ||
            !is_string($secret) || trim($secret) === '' ||
            !is_numeric($minimo) || !is_finite((float) $minimo) || (float) $minimo < 0 || (float) $minimo > 1 ||
            !is_array($hosts) || $hosts === []) {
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
                ->connectTimeout(5)
                ->timeout(10)
                ->post('https://www.google.com/recaptcha/api/siteverify', $datos);

            if (!$respuesta->successful() || $respuesta->json('success') !== true) {
                return false;
            }

            $score = $respuesta->json('score');
            $hostname = $respuesta->json('hostname');

            // Google comprueba la caducidad y el uso único del token.
            // Además, v3 exige comprobar puntuación, acción y dominio.
            return (is_int($score) || is_float($score))
                && is_finite((float) $score)
                && $score >= (float) $minimo && $score <= 1
                && $respuesta->json('action') === $accion
                && is_string($hostname)
                && in_array(strtolower($hostname), $hosts, true);
        } catch (Throwable $error) {
            // No registrar tokens, claves ni datos de la solicitud a Google.
            Log::warning('No se pudo verificar reCAPTCHA v3.');

            return false;
        }
    }
}
