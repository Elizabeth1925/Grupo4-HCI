<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCriteriosIhcTable extends Migration
{
    public function up()
    {
        Schema::create('criterios_ihc', function (Blueprint $table) {
            $table->id();
            $table->foreignId('marco_ihc_id')
                ->constrained('marcos_ihc')
                ->onDelete('cascade')
                ->onUpdate('cascade');
            $table->string('codigo', 20)->unique();
            $table->string('nombre', 160);
            $table->text('descripcion');
            $table->text('guia_evaluacion')->nullable();
            $table->string('discapacidad_impactada', 120)->nullable();
            $table->unsignedSmallInteger('orden')->default(1);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('criterios_ihc');
    }
}
