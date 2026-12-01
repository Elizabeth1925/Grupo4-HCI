<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMarcosIhcTable extends Migration
{
    public function up()
    {
        Schema::create('marcos_ihc', function (Blueprint $table) {
            $table->id();
            $table->string('codigo', 30)->unique();
            $table->string('nombre', 120);
            $table->text('descripcion')->nullable();
            $table->string('icono', 60)->default('bi-check2-square');
            $table->string('color', 20)->default('#2B5A96');
            $table->unsignedTinyInteger('orden')->default(1);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('marcos_ihc');
    }
}
