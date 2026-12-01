<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCatMetodosTable extends Migration
{
    public function up()
    {
        Schema::create('cat_metodos', function (Blueprint $table) {
            $table->tinyIncrements('id');
            $table->string('nombre', 100)->unique();
        });
    }

    public function down()
    {
        Schema::dropIfExists('cat_metodos');
    }
}
