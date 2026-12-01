<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEvaluacionesInterfazTable extends Migration
{
    public function up()
    {
        Schema::create('evaluaciones_interfaz', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                ->constrained('users')
                ->onDelete('cascade')
                ->onUpdate('cascade');
            $table->foreignId('prueba_id')
                ->nullable()
                ->constrained('pruebas_usabilidad')
                ->onDelete('set null')
                ->onUpdate('cascade');
            $table->unsignedTinyInteger('aplicativo_id')->nullable();
            $table->foreign('aplicativo_id')
                ->references('id')->on('cat_aplicativos')
                ->onDelete('set null')
                ->onUpdate('cascade');

            $table->string('titulo', 180);
            $table->string('url_evaluada', 500);
            $table->text('contexto_usuario')->nullable();
            $table->json('resumen_tecnico')->nullable();
            $table->decimal('puntaje_global', 5, 2)->default(0);
            $table->decimal('puntaje_accesibilidad', 5, 2)->default(0);
            $table->json('evaluacion_discapacidades')->nullable();
            $table->json('matriz_resultados')->nullable();
            $table->text('resumen_ejecutivo')->nullable();
            $table->longText('plan_mejoras')->nullable();
            $table->longText('prototipo_html')->nullable();
            $table->json('prototipo_justificacion')->nullable();
            $table->string('fuente_ia', 30)->default('local');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('evaluaciones_interfaz');
    }
}
