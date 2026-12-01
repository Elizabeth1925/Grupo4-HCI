<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTareasTable extends Migration
{
    public function up()
    {
        Schema::create('tareas', function (Blueprint $table) {
            $table->id();

            $table->foreignId('prueba_id')
                ->constrained('pruebas_usabilidad')
                ->onDelete('cascade')
                ->onUpdate('cascade');

            $table->string('codigo', 10)->comment('Ej: T1, T2, T3');
            $table->string('nombre');
            $table->text('escenario');
            $table->text('resultado_esperado')->nullable();
            $table->string('metrica_principal')->nullable();
            $table->string('criterio_exito')->nullable();
            $table->text('guion_texto')->nullable()->comment('Texto que lee el moderador al participante');
            $table->text('pregunta_seguimiento')->nullable();

            $table->timestamps();

            $table->unique(['prueba_id', 'codigo'], 'uq_tarea_codigo_prueba');
        });
    }

    public function down()
    {
        Schema::dropIfExists('tareas');
    }
}
