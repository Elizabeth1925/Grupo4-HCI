<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSesionesTable extends Migration
{
    public function up()
    {
        Schema::create('sesiones', function (Blueprint $table) {
            $table->id();

            $table->foreignId('prueba_id')
                ->constrained('pruebas_usabilidad')
                ->onDelete('cascade')
                ->onUpdate('cascade');

            $table->foreignId('participante_id')
                ->constrained('participantes')
                ->onDelete('cascade')
                ->onUpdate('cascade');

            $table->foreignId('tarea_id')
                ->constrained('tareas')
                ->onDelete('cascade')
                ->onUpdate('cascade');

            $table->unsignedTinyInteger('aplicativo_id');
            $table->foreign('aplicativo_id')
                ->references('id')->on('cat_aplicativos')
                ->onDelete('restrict')
                ->onUpdate('cascade');

            $table->dateTime('fecha_sesion')->nullable();
            $table->string('moderador')->nullable();

            $table->timestamps();

            $table->unique(['participante_id', 'tarea_id', 'aplicativo_id'], 'uq_sesion_unica');
        });
    }

    public function down()
    {
        Schema::dropIfExists('sesiones');
    }
}
