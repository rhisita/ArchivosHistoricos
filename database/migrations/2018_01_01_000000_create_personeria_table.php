<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePersoneriaTable extends Migration
{
    public function up()
    {
        Schema::create('personeria', function (Blueprint $table) {
            $table->increments('idpersoneria');
            $table->string('hoja_ruta', 50);
            $table->string('nombre', 100);
            $table->date('fecha_creacion')->nullable();
            $table->string('representante_legal', 50);
            $table->string('institucion_solicitante', 100);
            $table->string('domicilio', 50);
            $table->string('archivo')->nullable();
            $table->string('estado')->default('1');
        });
    }

    public function down()
    {
        Schema::dropIfExists('personeria');
    }
}
