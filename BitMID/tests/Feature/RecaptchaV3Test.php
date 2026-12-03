<?php

namespace Tests\Feature;

use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class RecaptchaV3Test extends TestCase
{
    private const URL = 'https://www.google.com/recaptcha/api/siteverify';

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'app.key' => 'base64:'.base64_encode(str_repeat('a', 32)),
            'services.recaptcha.site_key' => 'clave-publica-prueba',
            'services.recaptcha.secret_key' => 'clave-secreta-prueba',
            'services.recaptcha.min_score' => 0.5,
            'services.recaptcha.allowed_hosts' => ['127.0.0.1'],
        ]);
        Http::preventStrayRequests();
    }

    private function respuesta(string $accion = 'login', array $cambios = []): array
    {
        return array_replace([
            'success' => true,
            'score' => 0.5,
            'action' => $accion,
            'hostname' => '127.0.0.1',
        ], $cambios);
    }

    public function test_login_acepta_el_umbral_y_envia_el_token_a_google(): void
    {
        Http::fake([self::URL => Http::response($this->respuesta())]);

        $this->from('/login')->post('/sesion-demo', [
            'correo' => 'prueba@example.com',
            'password' => 'password',
            'g-recaptcha-response' => 'token-prueba',
        ])->assertRedirect(route('perfil'))->assertSessionHas('usuario_demo', true);

        Http::assertSent(fn (Request $request) => $request->url() === self::URL
            && $request->method() === 'POST'
            && $request['secret'] === 'clave-secreta-prueba'
            && $request['response'] === 'token-prueba');
        Http::assertSentCount(1);
    }

    public static function respuestasInvalidas(): array
    {
        return [
            'puntuacion baja' => [['score' => 0.49]],
            'puntuacion ausente' => [['score' => null]],
            'puntuacion textual' => [['score' => '0.9']],
            'puntuacion fuera de rango' => [['score' => 1.1]],
            'otra accion' => [['action' => 'contacto']],
            'accion ausente' => [['action' => null]],
            'otro dominio' => [['hostname' => 'otro.example.com']],
            'dominio ausente' => [['hostname' => null]],
            'token caducado o reutilizado' => [['success' => false, 'error-codes' => ['timeout-or-duplicate']]],
            'success no booleano' => [['success' => 'true']],
        ];
    }

    #[DataProvider('respuestasInvalidas')]
    public function test_login_rechaza_respuestas_invalidas_de_google(array $cambios): void
    {
        Http::fake([self::URL => Http::response($this->respuesta('login', $cambios))]);

        $this->from('/login')->post('/sesion-demo', [
            'g-recaptcha-response' => 'token-prueba',
        ])->assertRedirect('/login')->assertSessionHasErrors('captcha')->assertSessionMissing('usuario_demo');
    }

    public function test_login_rechaza_token_ausente_o_malformado_sin_consultar_google(): void
    {
        Http::fake();
        foreach ([null, '', ['token']] as $token) {
            $this->from('/login')->post('/sesion-demo', [
                'g-recaptcha-response' => $token,
            ])->assertRedirect('/login')->assertSessionHasErrors('captcha')->assertSessionMissing('usuario_demo');
        }
        Http::assertNothingSent();
    }

    public function test_login_rechaza_error_http(): void
    {
        Http::fake([self::URL => Http::response([], 503)]);
        $this->from('/login')->post('/sesion-demo', [
            'g-recaptcha-response' => 'token-prueba',
        ])->assertRedirect('/login')->assertSessionHasErrors('captcha')->assertSessionMissing('usuario_demo');
    }

    public function test_login_rechaza_configuracion_incompleta(): void
    {
        Http::fake();
        config(['services.recaptcha.secret_key' => null]);
        $this->from('/login')->post('/sesion-demo', [
            'g-recaptcha-response' => 'token-prueba',
        ])->assertRedirect('/login')->assertSessionHasErrors('captcha');
        Http::assertNothingSent();
    }

    public function test_registro_valida_su_accion_y_conserva_el_flujo_por_sesion(): void
    {
        Http::fake([self::URL => Http::response($this->respuesta('registro'))]);

        $this->post('/sesion-demo', ['flow' => 'registro'])
            ->assertRedirect(route('registro'))->assertSessionHasErrors('captcha');

        $this->from('/registro')->post('/registro/continuar', [
            'correo' => 'prueba@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
            'g-recaptcha-response' => 'token-registro',
        ])->assertRedirect('/datos-empresa')->assertSessionHas('registro_captcha_validado', true);

        $this->post('/sesion-demo', ['flow' => 'registro'])
            ->assertRedirect(route('perfil'))
            ->assertSessionHas('usuario_demo', true)
            ->assertSessionMissing('registro_captcha_validado');
        Http::assertSentCount(1);
    }

    public function test_contacto_solo_acepta_su_propia_accion(): void
    {
        Http::fake([self::URL => Http::sequence()
            ->push($this->respuesta('login'))
            ->push($this->respuesta('contacto'))]);

        $datos = [
            'nombre' => 'Prueba',
            'correo' => 'prueba@example.com',
            'mensaje' => 'Mensaje de prueba',
            'g-recaptcha-response' => 'token-contacto',
        ];
        $this->from('/contacto')->post('/contacto', $datos)
            ->assertRedirect('/contacto')->assertSessionHasErrors('captcha');
        $this->from('/contacto')->post('/contacto', $datos)
            ->assertRedirect('/contacto')->assertSessionHas('success');
        Http::assertSentCount(2);
    }

    public function test_vistas_usan_v3_y_no_exponen_la_clave_secreta(): void
    {
        foreach (['login', 'registro', 'contacto'] as $accion) {
            $this->get('/'.$accion)->assertOk()
                ->assertSee('data-recaptcha-action="'.$accion.'"', false)
                ->assertSee('data-sitekey="clave-publica-prueba"', false)
                ->assertSee('js/recaptcha.js')
                ->assertDontSee('clave-secreta-prueba')
                ->assertDontSee('render=explicit');
        }
        $this->get('/recuperar-password')->assertOk()
            ->assertDontSee('data-recaptcha-action')
            ->assertDontSee('js/recaptcha.js');
    }
}
