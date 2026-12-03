<?php

namespace Tests\Feature;

use DOMDocument;
use DOMXPath;
use Tests\TestCase;

class ComponentesVistasTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Las pruebas de vistas no necesitan una base de datos ni un CAPTCHA real.
        config(['app.key' => 'base64:'.base64_encode(str_repeat('a', 32))]);
    }

    public function test_las_vistas_tienen_un_solo_documento_html(): void
    {
        $rutas = [
            '/', '/contacto', '/nosotros', '/soluciones', '/login', '/registro',
            '/recuperar-password', '/dashboard-consultor', '/perfil', '/datos-empresa',
            '/servicios', '/servicios/desarrollo-software', '/servicios/soluciones-web',
            '/servicios/soporte-tecnologico', '/servicios/ciberseguridad',
        ];

        foreach ($rutas as $ruta) {
            $respuesta = $this->withSession([
                'usuario_demo' => true,
                'registro_captcha_validado' => true,
            ])->get($ruta)->assertOk();

            $html = $respuesta->getContent();
            foreach (['<!DOCTYPE html>', '<html lang="es">', '<head>', '<body>', '</html>'] as $etiqueta) {
                $this->assertSame(1, substr_count($html, $etiqueta), $ruta.' '.$etiqueta);
            }
            $this->assertStringNotContainsString('<x-', $html, $ruta);
        }
    }

    public function test_el_catalogo_conserva_botones_publicos_y_enlaces_de_usuarios(): void
    {
        $inicio = $this->get('/')->assertOk()->getContent();
        $xpath = $this->xpath($inicio);
        $this->assertSame(4, $xpath->query('//section[@id="servicios"]//button[@data-descripcion]')->length);
        $this->assertSame(1, $xpath->query('//*[@id="modal-servicio"]')->length);
        $this->assertSame(1, $xpath->query('//*[@id="modal-proceso"]')->length);
        $this->assertSame(4, $xpath->query('//button[contains(@class, "paso-boton")]')->length);

        $catalogo = $this->withSession(['usuario_demo' => true])->get('/servicios')->assertOk()->getContent();
        $xpath = $this->xpath($catalogo);
        $this->assertSame(4, $xpath->query('//section[@id="servicios"]//a[@class="servicio-boton"]')->length);
        $this->assertSame(0, $xpath->query('//section[@id="servicios"]//button[@class="servicio-boton"]')->length);
    }

    public function test_contacto_conserva_hero_y_formulario_con_captcha(): void
    {
        $html = $this->get('/contacto')->assertOk()->getContent();
        $xpath = $this->xpath($html);
        $this->assertSame(1, $xpath->query('//section[@id="inicio-contacto"]//iframe')->length);
        $this->assertSame(0, $xpath->query('//section[@id="inicio-contacto"]//video')->length);
        $this->assertSame(1, $xpath->query('//form//textarea[@name="mensaje" and @rows="5" and @required]')->length);
        $this->assertSame(1, $xpath->query('//form//button[@class="captcha-submit" and @disabled]')->length);
        $this->assertSame(0, $xpath->query('//form//div[contains(@class, "g-recaptcha")]')->length);
        $this->assertSame(1, $xpath->query('//form//input[@type="hidden" and @name="g-recaptcha-response" and @data-recaptcha-action="contacto" and @value=""]')->length);
        $this->assertSame(1, $xpath->query('//form//input[@name="_token"]')->length);
    }

    public function test_los_campos_conservan_identificadores_validacion_y_valores(): void
    {
        $html = $this->get('/servicios/soluciones-web')->assertOk()->getContent();
        $xpath = $this->xpath($html);
        $this->assertSame(1, $xpath->query('//select[@id="tipo-web" and @name="tipo_web" and @required]')->length);
        $this->assertSame(1, $xpath->query('//option[@value="tienda-online"]')->length);
        $this->assertSame(1, $xpath->query('//input[@name="archivo" and @type="file" and not(@required)]')->length);
        $this->assertSame(1, $xpath->query('//textarea[@name="caracteristicas" and @rows="5" and not(@required)]')->length);

        $html = $this->withSession([
            'usuario_demo' => true,
            'empresa_general' => ['nombre' => 'Empresa de prueba', 'giro' => 'Comercio'],
        ])->get('/perfil')->assertOk()->getContent();
        $xpath = $this->xpath($html);
        $this->assertSame(1, $xpath->query('//form[@id="form-general"]//input[@name="nombre" and @value="Empresa de prueba"]')->length);
        $this->assertSame(1, $xpath->query('//form[@id="form-general"]//option[@value="Comercio" and @selected]')->length);
        $this->assertSame(9, $xpath->query('//div[@class="info-card"]')->length);

        $html = $this->withSession(['registro_captcha_validado' => true])->get('/datos-empresa')->assertOk()->getContent();
        $xpath = $this->xpath($html);
        $this->assertSame(1, $xpath->query('//div[@id="campo-nombre"]//input[@id="empresa" and @maxlength="200"]')->length);
        $this->assertSame(1, $xpath->query('//div[@id="campo-estado"]//select[@id="estado"]')->length);
    }

    private function xpath(string $html): DOMXPath
    {
        $previo = libxml_use_internal_errors(true);
        try {
            $documento = new DOMDocument;
            $documento->loadHTML($html);

            return new DOMXPath($documento);
        } finally {
            libxml_clear_errors();
            libxml_use_internal_errors($previo);
        }
    }
}
