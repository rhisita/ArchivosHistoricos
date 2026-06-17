<?php

use Faker\Generator as Faker;

$factory->define(SisArchivos\Personeria::class, function (Faker $faker) {
    return [
        'hoja_ruta' => $faker->bothify('HR-####'),
        'nombre' => $faker->sentence(3),
        'fecha_creacion' => $faker->date(),
        'representante_legal' => $faker->name,
        'institucion_solicitante' => $faker->company,
        'domicilio' => $faker->address,
        'archivo' => null,
        'estado' => '1',
    ];
});
