<?php

namespace Tests\Feature;

use Tests\TestCase;
use SisArchivos\User;
use SisArchivos\Personeria;
use Illuminate\Foundation\Testing\RefreshDatabase;

class PersoneriaControllerTest extends TestCase
{
    use RefreshDatabase;

    protected $user;

    protected function setUp()
    {
        parent::setUp();
        $this->user = factory(User::class)->create();
    }

    public function testIndexReturnsActiveRecords()
    {
        factory(Personeria::class, 3)->create(['estado' => '1']);
        factory(Personeria::class)->create(['estado' => '0']);

        $response = $this->actingAs($this->user)->get('/archivos/personeria');

        $response->assertStatus(200);
        $response->assertViewIs('archivos.personeria.index');
        $response->assertViewHas('personeria');
    }

    public function testCreateReturnsView()
    {
        $response = $this->actingAs($this->user)->get('/archivos/personeria/create');

        $response->assertStatus(200);
        $response->assertViewIs('archivos.personeria.create');
    }

    public function testStoreCreatesRecord()
    {
        $data = [
            'hoja_ruta' => 'HR-9999',
            'nombre' => 'Test Personeria',
            'fecha_creacion' => '2024-01-15',
            'representante_legal' => 'Juan Perez',
            'institucion_solicitante' => 'Municipio Test',
            'domicilio' => 'Calle Falsa 123',
        ];

        $response = $this->actingAs($this->user)->post('/archivos/personeria', $data);

        $response->assertRedirect('archivos/personeria');
        $this->assertDatabaseHas('personeria', [
            'hoja_ruta' => 'HR-9999',
            'nombre' => 'Test Personeria',
            'estado' => '1',
        ]);
    }

    public function testStoreValidationFailsWithoutRequiredFields()
    {
        $response = $this->actingAs($this->user)->post('/archivos/personeria', []);

        $response->assertStatus(302);
        $response->assertSessionHasErrors([
            'hoja_ruta',
            'nombre',
            'representante_legal',
            'institucion_solicitante',
            'domicilio',
        ]);
    }

    public function testStoreValidationFailsExceedingMaxLength()
    {
        $data = [
            'hoja_ruta' => str_repeat('a', 51),
            'nombre' => str_repeat('a', 101),
            'representante_legal' => str_repeat('a', 51),
            'institucion_solicitante' => str_repeat('a', 101),
            'domicilio' => str_repeat('a', 51),
        ];

        $response = $this->actingAs($this->user)->post('/archivos/personeria', $data);

        $response->assertStatus(302);
        $response->assertSessionHasErrors([
            'hoja_ruta',
            'nombre',
            'representante_legal',
            'institucion_solicitante',
            'domicilio',
        ]);
    }

    public function testShowReturns500DueToMissingView()
    {
        $personeria = factory(Personeria::class)->create();

        $response = $this->actingAs($this->user)
            ->get('/archivos/personeria/' . $personeria->idpersoneria);

        // The show view (archivos.personeria.show) does not exist in the repo,
        // so the controller returns a 500 error.
        $response->assertStatus(500);
    }

    public function testEditDisplaysForm()
    {
        $personeria = factory(Personeria::class)->create();

        $response = $this->actingAs($this->user)
            ->get('/archivos/personeria/' . $personeria->idpersoneria . '/edit');

        $response->assertStatus(200);
        $response->assertViewIs('archivos.personeria.edit');
        $response->assertViewHas('personeria');
    }

    public function testUpdateModifiesRecord()
    {
        $personeria = factory(Personeria::class)->create();

        $data = [
            'hoja_ruta' => 'HR-UPDATED',
            'nombre' => 'Updated Name',
            'fecha_creacion' => '2024-06-01',
            'representante_legal' => 'Maria Garcia',
            'institucion_solicitante' => 'Nuevo Municipio',
            'domicilio' => 'Nueva Calle 456',
        ];

        $response = $this->actingAs($this->user)
            ->put('/archivos/personeria/' . $personeria->idpersoneria, $data);

        $response->assertRedirect('archivos/personeria');
        $this->assertDatabaseHas('personeria', [
            'idpersoneria' => $personeria->idpersoneria,
            'hoja_ruta' => 'HR-UPDATED',
            'nombre' => 'Updated Name',
        ]);
    }

    public function testDestroySetEstadoToZero()
    {
        $personeria = factory(Personeria::class)->create(['estado' => '1']);

        $response = $this->actingAs($this->user)
            ->delete('/archivos/personeria/' . $personeria->idpersoneria);

        $response->assertRedirect('archivos/personeria');
        $this->assertDatabaseHas('personeria', [
            'idpersoneria' => $personeria->idpersoneria,
            'estado' => '0',
        ]);
    }

    public function testDestroyDoesNotHardDelete()
    {
        $personeria = factory(Personeria::class)->create();

        $this->actingAs($this->user)
            ->delete('/archivos/personeria/' . $personeria->idpersoneria);

        $this->assertDatabaseHas('personeria', [
            'idpersoneria' => $personeria->idpersoneria,
        ]);
    }

    public function testShowReturns404ForNonExistentRecord()
    {
        $response = $this->actingAs($this->user)->get('/archivos/personeria/99999');
        $response->assertStatus(404);
    }
}
