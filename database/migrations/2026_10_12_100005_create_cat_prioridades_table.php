<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCatPrioridadesTable extends Migration
{
    public function up()
    {
        Schema::create('cat_prioridades', function (Blueprint $table) {
            $table->tinyIncrements('id');
            $table->string('nombre', 20)->unique();
        });
    }

    public function down()
    {
        Schema::dropIfExists('cat_prioridades');
    }
}
