<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEvaluacionCriteriosTable extends Migration
{
    public function up()
    {
        Schema::create('evaluacion_criterios', function (Blueprint $table) {
            $table->id();
            $table->foreignId('evaluacion_id')
                ->constrained('evaluaciones_interfaz')
                ->onDelete('cascade')
                ->onUpdate('cascade');
            $table->foreignId('criterio_ihc_id')
                ->constrained('criterios_ihc')
                ->onDelete('cascade')
                ->onUpdate('cascade');
            $table->foreignId('tarea_id')
                ->nullable()
                ->constrained('tareas')
                ->onDelete('set null')
                ->onUpdate('cascade');

            $table->unsignedTinyInteger('puntaje')->default(2); // 0..4
            $table->string('cumplimiento', 30)->default('Parcial'); // Cumple, Parcial, No cumple, No aplica
            $table->text('evidencia')->nullable();
            $table->text('mejora_propuesta')->nullable();
            $table->boolean('aplica_discapacidad')->default(false);
            $table->timestamps();

            $table->unique(['evaluacion_id', 'criterio_ihc_id'], 'uk_eval_criterio');
        });
    }

    public function down()
    {
        Schema::dropIfExists('evaluacion_criterios');
    }
}
