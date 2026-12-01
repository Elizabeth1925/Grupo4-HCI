<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCatEstadosHallazgoTable extends Migration
{
    public function up()
    {
        Schema::create('cat_estados_hallazgo', function (Blueprint $table) {
            $table->tinyIncrements('id');
            $table->string('nombre', 50)->unique();
        });
    }

    public function down()
    {
        Schema::dropIfExists('cat_estados_hallazgo');
    }
}
