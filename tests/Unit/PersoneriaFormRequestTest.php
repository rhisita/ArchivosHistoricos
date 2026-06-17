<?php

namespace Tests\Unit;

use Tests\TestCase;
use SisArchivos\Http\Requests\PersoneriaFormRequest;

class PersoneriaFormRequestTest extends TestCase
{
    protected $formRequest;

    protected function setUp()
    {
        parent::setUp();
        $this->formRequest = new PersoneriaFormRequest;
    }

    public function testAuthorizeReturnsTrue()
    {
        $this->assertTrue($this->formRequest->authorize());
    }

    public function testRulesContainRequiredFields()
    {
        $rules = $this->formRequest->rules();

        $this->assertArrayHasKey('hoja_ruta', $rules);
        $this->assertArrayHasKey('nombre', $rules);
        $this->assertArrayHasKey('representante_legal', $rules);
        $this->assertArrayHasKey('institucion_solicitante', $rules);
        $this->assertArrayHasKey('domicilio', $rules);
    }

    public function testHojaRutaRules()
    {
        $rules = $this->formRequest->rules();
        $this->assertContains('required', $rules['hoja_ruta']);
        $this->assertContains('max:50', $rules['hoja_ruta']);
    }

    public function testNombreRules()
    {
        $rules = $this->formRequest->rules();
        $this->assertContains('required', $rules['nombre']);
        $this->assertContains('max:100', $rules['nombre']);
    }

    public function testRepresentanteLegalRules()
    {
        $rules = $this->formRequest->rules();
        $this->assertContains('required', $rules['representante_legal']);
        $this->assertContains('max:50', $rules['representante_legal']);
    }

    public function testInstitucionSolicitanteRules()
    {
        $rules = $this->formRequest->rules();
        $this->assertContains('required', $rules['institucion_solicitante']);
        $this->assertContains('max:100', $rules['institucion_solicitante']);
    }

    public function testDomicilioRules()
    {
        $rules = $this->formRequest->rules();
        $this->assertContains('required', $rules['domicilio']);
        $this->assertContains('max:50', $rules['domicilio']);
    }
}
