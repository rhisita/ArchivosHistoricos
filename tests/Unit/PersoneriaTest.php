<?php

namespace Tests\Unit;

use Tests\TestCase;
use SisArchivos\Personeria;
use Illuminate\Foundation\Testing\RefreshDatabase;

class PersoneriaTest extends TestCase
{
    use RefreshDatabase;

    public function testTableName()
    {
        $personeria = new Personeria;
        $this->assertEquals('personeria', $personeria->getTable());
    }

    public function testPrimaryKey()
    {
        $personeria = new Personeria;
        $this->assertEquals('idpersoneria', $personeria->getKeyName());
    }

    public function testTimestampsDisabled()
    {
        $personeria = new Personeria;
        $this->assertFalse($personeria->usesTimestamps());
    }

    public function testFillableAttributes()
    {
        $personeria = new Personeria;
        $expected = [
            'hoja_ruta',
            'nombre',
            'fecha_creacion',
            'representante_legal',
            'institucion_solicitante',
            'domicilio',
            'archivo',
            'estado',
        ];
        $this->assertEquals($expected, $personeria->getFillable());
    }

    public function testGuardedIsEmpty()
    {
        $personeria = new Personeria;
        $this->assertEmpty($personeria->getGuarded());
    }

    public function testCreatePersoneria()
    {
        $personeria = factory(Personeria::class)->create();

        $this->assertDatabaseHas('personeria', [
            'idpersoneria' => $personeria->idpersoneria,
            'hoja_ruta' => $personeria->hoja_ruta,
            'nombre' => $personeria->nombre,
        ]);
    }

    public function testMassAssignment()
    {
        $data = [
            'hoja_ruta' => 'HR-0001',
            'nombre' => 'Test Personeria',
            'fecha_creacion' => '2024-01-15',
            'representante_legal' => 'Juan Perez',
            'institucion_solicitante' => 'Municipio Test',
            'domicilio' => 'Calle Falsa 123',
            'archivo' => 'test.pdf',
            'estado' => '1',
        ];

        $personeria = Personeria::create($data);

        $this->assertInstanceOf(Personeria::class, $personeria);
        $this->assertEquals('HR-0001', $personeria->hoja_ruta);
        $this->assertEquals('Test Personeria', $personeria->nombre);
        $this->assertEquals('Juan Perez', $personeria->representante_legal);
        $this->assertEquals('Municipio Test', $personeria->institucion_solicitante);
        $this->assertEquals('Calle Falsa 123', $personeria->domicilio);
        $this->assertEquals('test.pdf', $personeria->archivo);
        $this->assertEquals('1', $personeria->estado);
    }

    public function testSoftDeleteViaEstado()
    {
        $personeria = factory(Personeria::class)->create(['estado' => '1']);
        $personeria->estado = '0';
        $personeria->save();

        $this->assertDatabaseHas('personeria', [
            'idpersoneria' => $personeria->idpersoneria,
            'estado' => '0',
        ]);
    }

    public function testUpdateAttributes()
    {
        $personeria = factory(Personeria::class)->create();
        $personeria->nombre = 'Updated Name';
        $personeria->save();

        $fresh = Personeria::find($personeria->idpersoneria);
        $this->assertEquals('Updated Name', $fresh->nombre);
    }

    public function testDeleteRecord()
    {
        $personeria = factory(Personeria::class)->create();
        $id = $personeria->idpersoneria;
        $personeria->delete();

        $this->assertDatabaseMissing('personeria', ['idpersoneria' => $id]);
    }
}
