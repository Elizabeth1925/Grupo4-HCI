<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePruebasUsabilidadTable extends Migration
{
    public function up()
    {
        Schema::create('pruebas_usabilidad', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained('users')
                ->onDelete('restrict')
                ->onUpdate('cascade');

            $table->unsignedTinyInteger('metodo_id');
            $table->foreign('metodo_id')
                ->references('id')->on('cat_metodos')
                ->onDelete('restrict')
                ->onUpdate('cascade');

            $table->unsignedTinyInteger('estado_id');
            $table->foreign('estado_id')
                ->references('id')->on('cat_estados_prueba')
                ->onDelete('restrict')
                ->onUpdate('cascade');

            $table->string('nombre');
            $table->string('producto');
            $table->string('modulo')->nullable();
            $table->text('objetivo');
            $table->text('perfil_usuarios')->nullable();
            $table->date('fecha')->nullable();
            $table->string('lugar')->nullable();
            $table->string('duracion', 100)->nullable();

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('pruebas_usabilidad');
    }
}
