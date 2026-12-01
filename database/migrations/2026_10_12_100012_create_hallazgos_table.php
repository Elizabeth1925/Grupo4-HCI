<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHallazgosTable extends Migration
{
    public function up()
    {
        Schema::create('hallazgos', function (Blueprint $table) {
            $table->id();

            $table->foreignId('prueba_id')
                ->constrained('pruebas_usabilidad')
                ->onDelete('cascade')
                ->onUpdate('cascade');

            $table->unsignedTinyInteger('severidad_id');
            $table->foreign('severidad_id')
                ->references('id')->on('cat_severidades')
                ->onDelete('restrict')
                ->onUpdate('cascade');

            $table->unsignedTinyInteger('prioridad_id');
            $table->foreign('prioridad_id')
                ->references('id')->on('cat_prioridades')
                ->onDelete('restrict')
                ->onUpdate('cascade');

            $table->unsignedTinyInteger('estado_id');
            $table->foreign('estado_id')
                ->references('id')->on('cat_estados_hallazgo')
                ->onDelete('restrict')
                ->onUpdate('cascade');

            $table->text('problema');
            $table->text('evidencia')->nullable();
            $table->string('frecuencia', 20)->nullable()->comment('Ej: 5/6 usuarios');
            $table->text('recomendacion');

            $table->timestamps();

            $table->index('severidad_id', 'idx_hallazgo_severidad');
            $table->index('estado_id', 'idx_hallazgo_estado');
        });
    }

    public function down()
    {
        Schema::dropIfExists('hallazgos');
    }
}
