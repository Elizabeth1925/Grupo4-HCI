<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPantallasCapturadasToEvaluacionesInterfazTable extends Migration
{
    public function up()
    {
        Schema::table('evaluaciones_interfaz', function (Blueprint $table) {
            $table->string('alcance_evaluacion', 30)->default('principales')->after('url_evaluada');
            $table->json('pantallas_capturadas')->nullable()->after('resumen_tecnico');
        });
    }

    public function down()
    {
        Schema::table('evaluaciones_interfaz', function (Blueprint $table) {
            if (Schema::hasColumn('evaluaciones_interfaz', 'pantallas_capturadas')) {
                $table->dropColumn('pantallas_capturadas');
            }
            if (Schema::hasColumn('evaluaciones_interfaz', 'alcance_evaluacion')) {
                $table->dropColumn('alcance_evaluacion');
            }
        });
    }
}
